<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Minimal seed data required for the application to boot and for the
 * feature/smoke test suite to run against a freshly-migrated database
 * (the global view composer in AppServiceProvider reads a default language
 * and the basic_settings row on every request).
 *
 * This is intentionally lean — it is NOT the full marketplace content seed
 * (that still lives in the data dump / scripts). Run with:
 *   php artisan db:seed --class=Database\\Seeders\\TestSeeder
 */
class TestSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('languages')->updateOrInsert(
            ['code' => 'en'],
            ['name' => 'English', 'direction' => 0, 'is_default' => 1]
        );

        DB::table('basic_settings')->updateOrInsert(
            ['id' => 1],
            [
                'website_title'                 => 'iGig (Test)',
                'theme_version'                 => 1,
                'admin_theme_version'           => 'dark',
                'feature_bg_img'                => '',
                'testimonial_bg_img'            => '',
                'is_language'                   => 1,
                'is_service'                    => 1,
                'support_ticket_status'         => 1,
                'life_time_earning'             => 0,
                'total_profit'                  => 0,
                'base_currency_symbol'          => 'KSh',
                'base_currency_symbol_position' => 'left',
                'base_currency_text'            => 'KES',
                'base_currency_text_position'   => 'left',
                'base_currency_rate'            => 1,
                'primary_color'                 => 'F4813C',
                'google_recaptcha_status'       => 0,
            ]
        );

        DB::table('sections')->updateOrInsert(
            ['id' => 1],
            ['footer_section_status' => 1]
        );

        DB::table('mail_templates')->updateOrInsert(
            ['mail_type' => 'verify_email'],
            [
                'mail_subject' => 'Verify your email address',
                'mail_body'    => 'Hello {username}, please verify: {verification_link} - {website_title}',
            ]
        );
    }
}
