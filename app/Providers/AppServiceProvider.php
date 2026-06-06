<?php

namespace App\Providers;

use App\Models\BasicSettings\SEO;
use App\Models\BasicSettings\SocialMedia;
use App\Models\Footer\FooterContent;
use App\Models\HomePage\Section;
use App\Models\Language;
use App\Models\Membership;
use App\Models\Package;
use App\Models\Seller;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
  /**
   * Register any application services.
   *
   * @return void
   */
  public function register()
  {
    // Baseline password strength applied wherever Password::defaults() is used
    // (signup, password reset, change-password, seller/admin account creation).
    \Illuminate\Validation\Rules\Password::defaults(function () {
      return \Illuminate\Validation\Rules\Password::min(8)->mixedCase()->numbers();
    });
  }

  /**
   * Bootstrap any application services.
   *
   * @return void
   */
  public function boot()
  {
    Paginator::useBootstrap();

    if (!app()->runningInConsole() || app()->runningUnitTests()) {
      $data = DB::table('basic_settings')->select('favicon', 'website_title', 'logo', 'base_currency_text', 'base_currency_text_position')->first();


      // send this information to only back-end view files
      View::composer('backend.*', function ($view) {
        if (Auth::guard('admin')->check() == true) {
          $authAdmin = Auth::guard('admin')->user();
          $role = null;

          if (!is_null($authAdmin->role_id)) {
            $role = $authAdmin->role()->first();
          }
        }

        $language = Language::query()->where('is_default', '=', 1)->first();

        $websiteSettings = DB::table('basic_settings')->select('website_title', 'email_address', 'address', 'contact_number', 'admin_theme_version', 'theme_version', 'base_currency_symbol', 'base_currency_symbol_position', 'base_currency_text', 'base_currency_text_position', 'base_currency_rate', 'tax', 'life_time_earning', 'total_profit')->first();

        $footerText = $language->footerContent()->first();

        if (Auth::guard('admin')->check() == true) {
          $view->with('roleInfo', $role);
        }

        $view->with('defaultLang', $language);
        $view->with('settings', $websiteSettings);
        $view->with('footerTextInfo', $footerText);
      });

      // send this information to only vendors view files
      View::composer('seller.*', function ($view) {
        $language = Language::where('is_default', 1)->first();
        $seo = SEO::where('language_id', $language->id)->first();

        $footerText = FooterContent::where('language_id', $language->id)->first();

        $websiteSettings = DB::table('basic_settings')->select('base_currency_symbol', 'base_currency_symbol_position', 'base_currency_text', 'base_currency_text_position', 'base_currency_rate')->first();

        $view->with('defaultLang', $language);
        $view->with('settings', $websiteSettings);
        $view->with('seo', $seo);
        $view->with('footerTextInfo', $footerText);
      });


      // Front-end shared data. Previously this resolved ~12 settings/content
      // queries on EVERY request; it is now cached per-locale (10 min TTL) and
      // flushed on any admin write (FlushPublicCache middleware).
      View::composer('frontend.*', function ($view) {
        $locale = Session::has('currentLocaleCode') ? Session::get('currentLocaleCode') : null;

        $shared = Cache::remember('frontend_shared:' . ($locale ?: 'default'), now()->addMinutes(10), function () use ($locale) {
          $basicData = DB::table('basic_settings')
            ->select('theme_version', 'footer_logo', 'email_address', 'contact_number', 'address', 'primary_color', 'secondary_color', 'breadcrumb_overlay_color', 'whatsapp_status', 'whatsapp_number', 'whatsapp_header_title', 'whatsapp_popup_status', 'whatsapp_popup_message', 'support_ticket_status', 'is_language', 'is_service', 'breadcrumb_overlay_opacity', 'base_currency_symbol', 'base_currency_symbol_position', 'tax')
            ->first();

          $allLanguages = Language::all();

          if (empty($locale)) {
            $language = Language::query()->where('is_default', '=', 1)->first();
          } else {
            $language = Language::query()->where('code', '=', $locale)->first()
              ?: Language::query()->where('is_default', '=', 1)->first();
          }

          $siteMenuInfo = $language->menuInfo;
          $menus = is_null($siteMenuInfo) ? json_encode([]) : $siteMenuInfo->menus;

          return [
            'basicInfo' => $basicData,
            'allLanguageInfos' => $allLanguages,
            'currentLanguageInfo' => $language,
            'socialMediaInfos' => SocialMedia::query()->orderBy('serial_number', 'asc')->get(),
            'menuInfos' => $menus,
            'menu_categories' => $language->serviceCategory()->where('add_to_menu', 1)->orderBy('serial_number', 'asc')->get(),
            'popupInfos' => $language->announcementPopup()->where('status', 1)->orderBy('serial_number', 'asc')->get(),
            'cookieAlertInfo' => $language->cookieAlertInfo()->first(),
            'footerInfo' => $language->footerContent()->first(),
            'quickLinkInfos' => $language->footerQuickLink()->orderBy('serial_number', 'asc')->get(),
            'footerSectionStatus' => Section::query()->pluck('footer_section_status')->first(),
            'basicExtend' => $language->basicExtend()->first(),
          ];
        });

        $view->with($shared);
      });


      // send this information to both front-end & back-end view files
      View::share(['websiteInfo' => $data]);
    }
  }
}
