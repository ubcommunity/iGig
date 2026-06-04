#!/usr/bin/env php
<?php

declare(strict_types=1);

use App\Models\BasicSettings\BasicExtends;
use App\Models\BasicSettings\SEO;
use App\Models\Footer\FooterContent;
use App\Models\HomePage\AboutSection;
use App\Models\HomePage\CtaSectionInfo;
use App\Models\HomePage\HeroStatic;
use App\Models\HomePage\SectionTitle;
use App\Models\HomePage\Testimonial;
use App\Models\Language;
use Illuminate\Contracts\Console\Kernel;

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

date_default_timezone_set('Africa/Nairobi');

function note(string $message): void
{
    fwrite(STDOUT, $message . PHP_EOL);
}

function update_json_copy(string $path, array $updates): void
{
    $data = json_decode((string) file_get_contents($path), true);

    if (!is_array($data)) {
        throw new RuntimeException('Invalid JSON file: ' . $path);
    }

    foreach ($updates as $key => $value) {
        $data[$key] = $value;
    }

    file_put_contents(
        $path,
        json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    );
}

$language = Language::query()->where('is_default', 1)->firstOrFail();

$hero = HeroStatic::query()->firstOrNew(['language_id' => $language->id]);
$hero->title = 'Build faster with trusted African talent';
$hero->text = 'Find vetted specialists across brand, web, marketing, content, data, and operations. Brief once, compare clearly, and move from need to delivery without the usual hiring drag.';
$hero->save();

$about = AboutSection::query()->firstOrNew(['language_id' => $language->id]);
$about->title = 'A practical marketplace for teams that need work done well';
$about->text = "iGig connects ambitious organisations with trusted African talent across design, web, content, marketing, data, and delivery support.\n\nWhether you need a quick specialist engagement or ongoing project help, the platform makes it easier to discover the right fit, compare service offers, and manage delivery in one place.";
$about->button_name = 'Explore Talent';
$about->button_url = url('/talents');
$about->save();

$sectionTitle = SectionTitle::query()->firstOrNew(['language_id' => $language->id]);
$sectionTitle->category_section_title = 'Explore work by category';
$sectionTitle->featured_services_section_title = 'Featured services ready to book';
$sectionTitle->testimonials_section_title = 'What clients are saying';
$sectionTitle->blog_section_title = 'Insights for teams and talent';
$sectionTitle->newsletter_section_title = 'Stay in the loop';
$sectionTitle->save();

$cta = CtaSectionInfo::query()->firstOrNew(['language_id' => $language->id]);
$cta->title = 'Need the right talent without the hiring drag?';
$cta->button_text = 'Create a Client Account';
$cta->button_url = url('/user/signup');
$cta->save();

$footer = FooterContent::query()->firstOrNew(['language_id' => $language->id]);
$footer->about_company = 'iGig helps growing brands, agencies, and internal teams hire trusted African talent for design, web, marketing, content, data, and delivery work that needs to move.';
$footer->copyright_text = 'Copyright © 2026 iGig Africa. Built by UBC.';
$footer->save();

$basicExtend = BasicExtends::query()->firstOrNew(['language_id' => $language->id]);
$basicExtend->popular_tags = 'Brand Identity,Web Design,SEO Strategy,Content Writing,Data Dashboards';
$basicExtend->news_letter_section_text = 'Get practical marketplace updates, fresh talent highlights, and occasional offers without the inbox clutter.';
$basicExtend->save();

$seo = SEO::query()->firstOrNew(['language_id' => $language->id]);
$seo->meta_keyword_home = 'iGig Africa,African talent marketplace,hire freelancers in Africa,creative services Kenya,remote specialists Africa';
$seo->meta_description_home = 'Hire trusted African talent for design, web, content, marketing, data, and operations work. iGig helps teams move from brief to delivery faster.';
$seo->meta_keyword_services = 'services,African freelance services,design and digital services marketplace,book talent online,iGig services';
$seo->meta_description_services = 'Browse ready-to-book services from trusted African talent across brand, web, marketing, writing, data, and delivery support.';
$seo->meta_keyword_blog = 'iGig insights,freelance marketplace insights,African talent blog,client hiring guides,delivery operations';
$seo->meta_description_blog = 'Read practical insights for teams and talent on hiring well, structuring briefs, managing delivery, and growing through better project execution.';
$seo->meta_keyword_faq = 'iGig FAQ,marketplace help,client support,talent support,payments and orders';
$seo->meta_description_faq = 'Find answers about hiring talent, placing orders, payments, delivery workflows, support tickets, and using iGig effectively.';
$seo->meta_keyword_contact = 'contact iGig,support iGig Africa,marketplace support,client help,talent help';
$seo->meta_description_contact = 'Contact iGig for support, partnership enquiries, account help, or guidance on hiring and delivering work through the platform.';
$seo->meta_keyword_customer_login = 'client login,iGig client account,project dashboard,hire talent account';
$seo->meta_description_customer_login = 'Log in to your iGig client account to manage briefs, orders, invoices, messages, and saved talent.';
$seo->meta_keyword_customer_signup = 'client signup,create client account,hiring platform signup,iGig client onboarding';
$seo->meta_description_customer_signup = 'Create a client account on iGig to brief trusted talent, compare service offers, and manage delivery in one place.';
$seo->meta_keyword_customer_forget_password = 'client password reset,iGig account recovery,forgot password client';
$seo->meta_description_customer_forget_password = 'Reset your iGig client password and regain access to your account securely.';
$seo->meta_keyword_checkout = 'checkout,service checkout iGig Africa,secure payment,client payment';
$seo->meta_description_checkout = 'Review your order details, confirm your brief, and complete payment securely on iGig.';
$seo->meta_keyword_aboutus = 'about iGig Africa,African talent marketplace,hire trusted talent online,UBC iGig';
$seo->meta_description_aboutus = 'Learn how iGig helps organisations discover trusted African talent and manage service delivery with more clarity and less friction.';
$seo->meta_keyword_service_order = 'service orders,client dashboard,talent orders,project delivery';
$seo->meta_description_service_order = 'Track active and completed service orders, files, delivery updates, and messages from one dashboard.';
$seo->meta_keyword_invoice_payment = 'invoice payment,iGig invoices,pay service invoice,client billing';
$seo->meta_description_invoice_payment = 'View invoice details and complete outstanding service payments securely through iGig.';
$seo->seller_page_meta_keywords = 'talent marketplace,African talent profiles,hire specialists,book services online';
$seo->seller_page_meta_description = 'Explore trusted talent on iGig and find specialists across design, marketing, web, content, data, and more.';
$seo->meta_keyword_seller_login = 'talent login,iGig talent account,freelancer dashboard Africa';
$seo->meta_description_seller_login = 'Log in to your iGig talent account to manage services, orders, payouts, and client communication.';
$seo->meta_keyword_seller_signup = 'talent signup,join iGig,start selling services online,African freelancer signup';
$seo->meta_description_seller_signup = 'Join iGig as talent, publish your services, and work with clients who need high-quality delivery across Africa and beyond.';
$seo->meta_keyword_seller_forget_password = 'talent password reset,iGig talent recovery,forgot talent password';
$seo->meta_description_seller_forget_password = 'Reset your iGig talent password and get back into your dashboard securely.';
$seo->pricing_page_meta_keywords = 'pricing,iGig plans,talent memberships,service marketplace pricing';
$seo->pricing_page_meta_description = 'Compare iGig pricing and membership options for teams and talent, with flexible plans built for practical service delivery.';
$seo->save();

$testimonial = Testimonial::query()->where('language_id', $language->id)->orderBy('id')->first();
if ($testimonial) {
    $testimonial->name = 'Unique Brand Creatives';
    $testimonial->occupation = 'Agency Operations Team';
    $testimonial->comment = 'iGig makes it easier to source specialist support without slowing delivery. We can brief talent quickly, compare offers with confidence, and keep project communication in one place.';
    $testimonial->save();
}

$jsonUpdates = [
    'Show Service Gigs' => 'Browse Services',
    'Read All Post' => 'Read All Insights',
    'Search Now' => 'Explore Services',
    'e. g. Mobile application' => 'e.g. brand strategy, web design, SEO audit',
    'Useful Links' => 'Explore',
    'Subscribe Us' => 'Stay in the Loop',
    'Search Service' => 'Search Services',
    'Search for services' => 'Search services',
    'Seller Name/Username' => 'Talent Name/Username',
    'READ MORE' => 'Read More',
];

update_json_copy(__DIR__ . '/../resources/lang/en.json', $jsonUpdates);
update_json_copy(__DIR__ . '/../resources/lang/default.json', $jsonUpdates);

note('iGig website copy updated.');
