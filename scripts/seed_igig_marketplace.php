#!/usr/bin/env php
<?php

declare(strict_types=1);

use App\Http\Controllers\BackEnd\ClientService\OrderController as AdminOrderController;
use App\Models\Admin;
use App\Models\BasicSettings\Basic;
use App\Models\Blog\BlogCategory;
use App\Models\Blog\Post;
use App\Models\Blog\PostInformation;
use App\Models\ClientService\Service;
use App\Models\ClientService\ServiceAddon;
use App\Models\ClientService\ServiceCategory;
use App\Models\ClientService\ServiceContent;
use App\Models\ClientService\ServiceFaq;
use App\Models\ClientService\ServiceOrder;
use App\Models\ClientService\ServiceOrderMessage;
use App\Models\ClientService\ServicePackage;
use App\Models\ClientService\ServiceReview;
use App\Models\Follower;
use App\Models\Language;
use App\Models\Membership;
use App\Models\Package;
use App\Models\FAQ;
use App\Models\Seller;
use App\Models\SellerInfo;
use App\Models\Skill;
use App\Models\SupportTicket;
use App\Models\TicketConversation;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Withdraw;
use App\Models\WithdrawPaymentMethod;
use Carbon\Carbon;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

date_default_timezone_set('Africa/Nairobi');

const SEED_PREFIX = 'seed-igig-';
const TALENT_PASSWORD = 'TalentPass123!';
const CLIENT_PASSWORD = 'ClientPass123!';

function console_note(string $message): void
{
    fwrite(STDOUT, $message . PHP_EOL);
}

function ensure_directory(string $path): void
{
    if (!is_dir($path)) {
        mkdir($path, 0775, true);
    }
}

function copy_seed_asset(string $source, string $destinationDir, string $targetName): string
{
    ensure_directory($destinationDir);
    $destination = rtrim($destinationDir, '/') . '/' . $targetName;

    if (!file_exists($source)) {
        throw new RuntimeException("Missing seed asset: {$source}");
    }

    copy($source, $destination);

    return $targetName;
}

function seed_glob_delete(array $patterns): void
{
    foreach ($patterns as $pattern) {
        foreach (glob($pattern) ?: [] as $file) {
            @unlink($file);
        }
    }
}

function talent_definitions(): array
{
    return [
        ['first' => 'Brian', 'last' => 'Kiptoo', 'username' => 'brian.kiptoo', 'email' => 'brian.kiptoo@igig.local', 'focus' => 'Brand Identity', 'city' => 'Eldoret', 'category' => 'Graphics & Design'],
        ['first' => 'Esther', 'last' => 'Wanjiku', 'username' => 'esther.wanjiku', 'email' => 'esther.wanjiku@igig.local', 'focus' => 'SEO Strategy', 'city' => 'Nakuru', 'category' => 'Digital Marketing'],
        ['first' => 'Kevin', 'last' => 'Mutua', 'username' => 'kevin.mutua', 'email' => 'kevin.mutua@igig.local', 'focus' => 'Technical Content', 'city' => 'Nairobi', 'category' => 'Writing & Translation'],
        ['first' => 'Lydia', 'last' => 'Njeri', 'username' => 'lydia.njeri', 'email' => 'lydia.njeri@igig.local', 'focus' => 'Video Editing', 'city' => 'Eldoret', 'category' => 'Video & Animation'],
        ['first' => 'Stephen', 'last' => 'Kenya', 'username' => 'stephen.kenya', 'email' => 'stephen.kenya@igig.local', 'focus' => 'Web Applications', 'city' => 'Kisumu', 'category' => 'Programming &Tech'],
        ['first' => 'Mercy', 'last' => 'Achieng', 'username' => 'mercy.achieng', 'email' => 'mercy.achieng@igig.local', 'focus' => 'Voice Production', 'city' => 'Kisii', 'category' => 'Music & Audio'],
        ['first' => 'Janet', 'last' => 'Ngetich', 'username' => 'janet.ngetich', 'email' => 'janet.ngetich@igig.local', 'focus' => 'Business Ops', 'city' => 'Eldoret', 'category' => 'Business'],
        ['first' => 'Faith', 'last' => 'Kemunto', 'username' => 'faith.kemunto', 'email' => 'faith.kemunto@igig.local', 'focus' => 'Lifestyle Coaching', 'city' => 'Nairobi', 'category' => 'Lifestyle'],
        ['first' => 'Daniel', 'last' => 'Cheruiyot', 'username' => 'daniel.cheruiyot', 'email' => 'daniel.cheruiyot@igig.local', 'focus' => 'Data Analytics', 'city' => 'Eldoret', 'category' => 'Data & Analytics'],
        ['first' => 'Sheila', 'last' => 'Jepkosgei', 'username' => 'sheila.jepkosgei', 'email' => 'sheila.jepkosgei@igig.local', 'focus' => 'Architectural Design', 'city' => 'Nakuru', 'category' => 'Engineering & Architecture'],
        ['first' => 'Allan', 'last' => 'Rotich', 'username' => 'allan.rotich', 'email' => 'allan.rotich@igig.local', 'focus' => 'AI Automation', 'city' => 'Nairobi', 'category' => 'AI Services'],
        ['first' => 'Sharon', 'last' => 'Chebet', 'username' => 'sharon.chebet', 'email' => 'sharon.chebet@igig.local', 'focus' => 'Commercial Photography', 'city' => 'Eldoret', 'category' => 'Photography'],
        ['first' => 'Victor', 'last' => 'Kiplangat', 'username' => 'victor.kiplangat', 'email' => 'victor.kiplangat@igig.local', 'focus' => 'Illustration', 'city' => 'Eldoret', 'category' => 'Graphics & Design'],
        ['first' => 'Tracy', 'last' => 'Jelagat', 'username' => 'tracy.jelagat', 'email' => 'tracy.jelagat@igig.local', 'focus' => 'Paid Social', 'city' => 'Nairobi', 'category' => 'Digital Marketing'],
        ['first' => 'Peter', 'last' => 'Kigen', 'username' => 'peter.kigen', 'email' => 'peter.kigen@igig.local', 'focus' => 'Copywriting', 'city' => 'Eldoret', 'category' => 'Writing & Translation'],
        ['first' => 'Irene', 'last' => 'Chepkirui', 'username' => 'irene.chepkirui', 'email' => 'irene.chepkirui@igig.local', 'focus' => 'Motion Graphics', 'city' => 'Nairobi', 'category' => 'Video & Animation'],
        ['first' => 'Mark', 'last' => 'Bundotich', 'username' => 'mark.bundotich', 'email' => 'mark.bundotich@igig.local', 'focus' => 'App Development', 'city' => 'Kisumu', 'category' => 'Programming &Tech'],
        ['first' => 'Ruth', 'last' => 'Jerono', 'username' => 'ruth.jerono', 'email' => 'ruth.jerono@igig.local', 'focus' => 'Market Research', 'city' => 'Nakuru', 'category' => 'Business'],
        ['first' => 'Collins', 'last' => 'Barasa', 'username' => 'collins.barasa', 'email' => 'collins.barasa@igig.local', 'focus' => 'Reporting Dashboards', 'city' => 'Bungoma', 'category' => 'Data & Analytics'],
        ['first' => 'Naomi', 'last' => 'Too', 'username' => 'naomi.too', 'email' => 'naomi.too@igig.local', 'focus' => 'Event Photography', 'city' => 'Eldoret', 'category' => 'Photography'],
    ];
}

function client_definitions(): array
{
    return [
        ['name' => 'Unique Brand Creatives', 'username' => 'ubc.client', 'email' => 'hello@ubcagency.local', 'phone' => '+254700000101', 'city' => 'Eldoret'],
        ['name' => 'Rotary Club of Eldoret', 'username' => 'rotary.eldoret', 'email' => 'projects@rotaryeldoret.local', 'phone' => '+254700000102', 'city' => 'Eldoret'],
        ['name' => 'Rift Valley Organics', 'username' => 'riftvalley.organics', 'email' => 'growth@riftvalleyorganics.local', 'phone' => '+254700000103', 'city' => 'Nakuru'],
        ['name' => 'Eldoret Tech Hub', 'username' => 'eldoret.techhub', 'email' => 'team@eldorettechhub.local', 'phone' => '+254700000104', 'city' => 'Eldoret'],
        ['name' => 'North Rift Wellness', 'username' => 'northrift.wellness', 'email' => 'marketing@northriftwellness.local', 'phone' => '+254700000105', 'city' => 'Nairobi'],
    ];
}

function skill_catalog(): array
{
    return [
        'Logo Design', 'Brand Strategy', 'SEO Audit', 'Content Calendar', 'Copywriting', 'Proofreading',
        'Video Editing', 'Motion Graphics', 'Web Development', 'WordPress', 'Mobile Apps', 'Cyber Security',
        'Voice Over', 'Music Production', 'Virtual Assistance', 'Business Consulting', 'Market Research',
        'Data Analysis', 'Data Visualization', 'Statistical Reporting', 'CAD Design', 'Architectural Concepts',
        'Prompt Engineering', 'AI Chatbots', 'Photography', 'Photo Editing', 'Email Marketing', 'Social Ads',
        'Packaging Design', 'Illustration',
    ];
}

function service_blueprints(): array
{
    return [
        ['seller' => 'brian.kiptoo@igig.local', 'category' => 'Graphics & Design', 'subcategory' => 'Branding Services', 'title' => 'Create a modern brand identity system for your business', 'price' => 9500],
        ['seller' => 'esther.wanjiku@igig.local', 'category' => 'Digital Marketing', 'subcategory' => 'Search Engine Optimization (SEO)', 'title' => 'Build an SEO growth plan that lifts your search visibility', 'price' => 12000],
        ['seller' => 'kevin.mutua@igig.local', 'category' => 'Writing & Translation', 'subcategory' => 'Technical Writing', 'title' => 'Write clear technical documentation for your product or service', 'price' => 7000],
        ['seller' => 'lydia.njeri@igig.local', 'category' => 'Video & Animation', 'subcategory' => 'Video Editing', 'title' => 'Edit polished marketing and campaign videos for your brand', 'price' => 14000],
        ['seller' => 'stephen.kenya@igig.local', 'category' => 'Programming &Tech', 'subcategory' => 'Web Development', 'title' => 'Design and build a responsive business website that converts', 'price' => 26000],
        ['seller' => 'mercy.achieng@igig.local', 'category' => 'Music & Audio', 'subcategory' => 'Voice Over', 'title' => 'Record a clean professional voice over for ads and explainers', 'price' => 9000],
        ['seller' => 'janet.ngetich@igig.local', 'category' => 'Business', 'subcategory' => 'Business Consulting', 'title' => 'Set up streamlined operations and growth workflows for your team', 'price' => 11000],
        ['seller' => 'faith.kemunto@igig.local', 'category' => 'Lifestyle', 'subcategory' => 'Fashion Consultation', 'title' => 'Curate a modern fashion and styling direction for campaigns', 'price' => 8000],
        ['seller' => 'daniel.cheruiyot@igig.local', 'category' => 'Data & Analytics', 'subcategory' => 'Data Analysis', 'title' => 'Turn raw business data into an actionable reporting pack', 'price' => 17000],
        ['seller' => 'sheila.jepkosgei@igig.local', 'category' => 'Engineering & Architecture', 'subcategory' => 'Architectural Design', 'title' => 'Create concept drawings and presentation layouts for your project', 'price' => 22000],
        ['seller' => 'allan.rotich@igig.local', 'category' => 'AI Services', 'subcategory' => null, 'title' => 'Design practical AI automations for support, sales, and operations', 'price' => 21000],
        ['seller' => 'sharon.chebet@igig.local', 'category' => 'Photography', 'subcategory' => null, 'title' => 'Deliver polished commercial photos for products, people, and events', 'price' => 13000],
        ['seller' => 'victor.kiplangat@igig.local', 'category' => 'Graphics & Design', 'subcategory' => 'Illustration', 'title' => 'Create custom illustrations for campaigns, websites, and reports', 'price' => 10000],
        ['seller' => 'tracy.jelagat@igig.local', 'category' => 'Digital Marketing', 'subcategory' => 'Social Media Marketing', 'title' => 'Plan and manage social campaigns that drive reach and leads', 'price' => 11500],
        ['seller' => 'peter.kigen@igig.local', 'category' => 'Writing & Translation', 'subcategory' => 'Copywriting', 'title' => 'Write persuasive copy for websites, email funnels, and brochures', 'price' => 7500],
        ['seller' => 'irene.chepkirui@igig.local', 'category' => 'Video & Animation', 'subcategory' => 'Explainer Videos', 'title' => 'Produce concise explainer videos for launches and onboarding', 'price' => 15500],
        ['seller' => 'mark.bundotich@igig.local', 'category' => 'Programming &Tech', 'subcategory' => 'Mobile App Development', 'title' => 'Prototype and build a mobile app experience for your service', 'price' => 28000],
        ['seller' => 'ruth.jerono@igig.local', 'category' => 'Business', 'subcategory' => 'Market Research', 'title' => 'Run targeted market research and turn it into strategic insights', 'price' => 9800],
        ['seller' => 'collins.barasa@igig.local', 'category' => 'Data & Analytics', 'subcategory' => 'Data Visualization', 'title' => 'Build dashboards and visual reports your team can act on fast', 'price' => 16500],
        ['seller' => 'naomi.too@igig.local', 'category' => 'Photography', 'subcategory' => null, 'title' => 'Cover corporate events and deliver an edited story-driven gallery', 'price' => 12500],
    ];
}

function order_blueprints(): array
{
    return [
        ['client' => 'hello@ubcagency.local', 'service' => 'Create a modern brand identity system for your business', 'tier' => 'Growth', 'addons' => [0, 1], 'payment_status' => 'completed', 'order_status' => 'completed', 'payment_method' => 'Manual Review', 'gateway_type' => 'offline', 'days_ago' => 28, 'raise_status' => 0],
        ['client' => 'projects@rotaryeldoret.local', 'service' => 'Cover corporate events and deliver an edited story-driven gallery', 'tier' => 'Premium', 'addons' => [0], 'payment_status' => 'completed', 'order_status' => 'processing', 'payment_method' => 'Bank Transfer', 'gateway_type' => 'offline', 'days_ago' => 24, 'raise_status' => 0],
        ['client' => 'growth@riftvalleyorganics.local', 'service' => 'Create custom illustrations for campaigns, websites, and reports', 'tier' => 'Starter', 'addons' => [1], 'payment_status' => 'completed', 'order_status' => 'completed', 'payment_method' => 'Manual Review', 'gateway_type' => 'offline', 'days_ago' => 20, 'raise_status' => 2],
        ['client' => 'team@eldorettechhub.local', 'service' => 'Design and build a responsive business website that converts', 'tier' => 'Growth', 'addons' => [0, 1], 'payment_status' => 'completed', 'order_status' => 'processing', 'payment_method' => 'PayPal', 'gateway_type' => 'online', 'days_ago' => 18, 'raise_status' => 0],
        ['client' => 'marketing@northriftwellness.local', 'service' => 'Build an SEO growth plan that lifts your search visibility', 'tier' => 'Growth', 'addons' => [0], 'payment_status' => 'pending', 'order_status' => 'pending', 'payment_method' => 'Bank Transfer', 'gateway_type' => 'offline', 'days_ago' => 16, 'raise_status' => 0],
        ['client' => 'hello@ubcagency.local', 'service' => 'Plan and manage social campaigns that drive reach and leads', 'tier' => 'Starter', 'addons' => [1], 'payment_status' => 'completed', 'order_status' => 'completed', 'payment_method' => 'Flutterwave', 'gateway_type' => 'online', 'days_ago' => 14, 'raise_status' => 1],
        ['client' => 'projects@rotaryeldoret.local', 'service' => 'Produce concise explainer videos for launches and onboarding', 'tier' => 'Growth', 'addons' => [0], 'payment_status' => 'pending', 'order_status' => 'processing', 'payment_method' => 'Manual Review', 'gateway_type' => 'offline', 'days_ago' => 12, 'raise_status' => 0],
        ['client' => 'growth@riftvalleyorganics.local', 'service' => 'Write persuasive copy for websites, email funnels, and brochures', 'tier' => 'Starter', 'addons' => [], 'payment_status' => 'completed', 'order_status' => 'completed', 'payment_method' => 'Manual Review', 'gateway_type' => 'offline', 'days_ago' => 11, 'raise_status' => 0],
        ['client' => 'team@eldorettechhub.local', 'service' => 'Design practical AI automations for support, sales, and operations', 'tier' => 'Growth', 'addons' => [0, 1], 'payment_status' => 'completed', 'order_status' => 'processing', 'payment_method' => 'PayPal', 'gateway_type' => 'online', 'days_ago' => 10, 'raise_status' => 0],
        ['client' => 'marketing@northriftwellness.local', 'service' => 'Curate a modern fashion and styling direction for campaigns', 'tier' => 'Starter', 'addons' => [], 'payment_status' => 'rejected', 'order_status' => 'rejected', 'payment_method' => 'Manual Review', 'gateway_type' => 'offline', 'days_ago' => 9, 'raise_status' => 0],
        ['client' => 'hello@ubcagency.local', 'service' => 'Build dashboards and visual reports your team can act on fast', 'tier' => 'Premium', 'addons' => [0], 'payment_status' => 'completed', 'order_status' => 'completed', 'payment_method' => 'Bank Transfer', 'gateway_type' => 'offline', 'days_ago' => 8, 'raise_status' => 0],
        ['client' => 'projects@rotaryeldoret.local', 'service' => 'Deliver polished commercial photos for products, people, and events', 'tier' => 'Starter', 'addons' => [1], 'payment_status' => 'completed', 'order_status' => 'completed', 'payment_method' => 'Manual Review', 'gateway_type' => 'offline', 'days_ago' => 7, 'raise_status' => 3],
        ['client' => 'growth@riftvalleyorganics.local', 'service' => 'Run targeted market research and turn it into strategic insights', 'tier' => 'Growth', 'addons' => [0], 'payment_status' => 'pending', 'order_status' => 'processing', 'payment_method' => 'Bank Transfer', 'gateway_type' => 'offline', 'days_ago' => 6, 'raise_status' => 0],
        ['client' => 'team@eldorettechhub.local', 'service' => 'Prototype and build a mobile app experience for your service', 'tier' => 'Growth', 'addons' => [0, 1], 'payment_status' => 'completed', 'order_status' => 'processing', 'payment_method' => 'Flutterwave', 'gateway_type' => 'online', 'days_ago' => 5, 'raise_status' => 0],
        ['client' => 'marketing@northriftwellness.local', 'service' => 'Record a clean professional voice over for ads and explainers', 'tier' => 'Starter', 'addons' => [], 'payment_status' => 'completed', 'order_status' => 'completed', 'payment_method' => 'Manual Review', 'gateway_type' => 'offline', 'days_ago' => 4, 'raise_status' => 0],
        ['client' => 'hello@ubcagency.local', 'service' => 'Create concept drawings and presentation layouts for your project', 'tier' => 'Premium', 'addons' => [1], 'payment_status' => 'pending', 'order_status' => 'pending', 'payment_method' => 'Bank Transfer', 'gateway_type' => 'offline', 'days_ago' => 3, 'raise_status' => 0],
        ['client' => 'projects@rotaryeldoret.local', 'service' => 'Turn raw business data into an actionable reporting pack', 'tier' => 'Starter', 'addons' => [0], 'payment_status' => 'completed', 'order_status' => 'completed', 'payment_method' => 'PayPal', 'gateway_type' => 'online', 'days_ago' => 2, 'raise_status' => 0],
        ['client' => 'growth@riftvalleyorganics.local', 'service' => 'Set up streamlined operations and growth workflows for your team', 'tier' => 'Growth', 'addons' => [0, 1], 'payment_status' => 'rejected', 'order_status' => 'rejected', 'payment_method' => 'Manual Review', 'gateway_type' => 'offline', 'days_ago' => 1, 'raise_status' => 0],
    ];
}

function support_ticket_blueprints(): array
{
    return [
        ['type' => 'user', 'email' => 'hello@ubcagency.local', 'subject' => 'Need invoice copy for completed brand identity order', 'status' => 'closed'],
        ['type' => 'user', 'email' => 'projects@rotaryeldoret.local', 'subject' => 'Clarify delivery timeline for event photography package', 'status' => 'pending'],
        ['type' => 'user', 'email' => 'team@eldorettechhub.local', 'subject' => 'Need login help for multiple team stakeholders', 'status' => 'closed'],
        ['type' => 'user', 'email' => 'growth@riftvalleyorganics.local', 'subject' => 'Question about pending bank transfer verification', 'status' => 'pending'],
        ['type' => 'user', 'email' => 'marketing@northriftwellness.local', 'subject' => 'Need to update the brief after order placement', 'status' => 'pending'],
        ['type' => 'seller', 'email' => 'stephen.kenya@igig.local', 'subject' => 'Need approval on revised payout details', 'status' => 'pending'],
        ['type' => 'seller', 'email' => 'allan.rotich@igig.local', 'subject' => 'Question about AI services package visibility', 'status' => 'closed'],
        ['type' => 'seller', 'email' => 'naomi.too@igig.local', 'subject' => 'Need support with uploading large gallery files', 'status' => 'pending'],
    ];
}

function blog_category_definitions(): array
{
    return [
        'Marketplace Growth',
        'Talent Operations',
        'Client Playbooks',
        'Support & Trust',
    ];
}

function blog_post_definitions(): array
{
    return [
        ['category' => 'Marketplace Growth', 'title' => 'How fast-moving teams brief talent without slowing delivery', 'author' => 'iGig Editorial'],
        ['category' => 'Marketplace Growth', 'title' => 'What strong service packages look like in a regional talent marketplace', 'author' => 'Marketplace Desk'],
        ['category' => 'Talent Operations', 'title' => 'How top talents structure revisions, timelines, and handovers', 'author' => 'Talent Success'],
        ['category' => 'Talent Operations', 'title' => 'Using memberships, payouts, and response time to grow seller performance', 'author' => 'Operations Team'],
        ['category' => 'Client Playbooks', 'title' => 'How organisations compare offers, manage scope, and keep orders on track', 'author' => 'Client Success'],
        ['category' => 'Client Playbooks', 'title' => 'What to include in a high-quality brief before you place an order', 'author' => 'Client Success'],
        ['category' => 'Support & Trust', 'title' => 'How disputes, payment review, and support tickets protect both sides', 'author' => 'Trust & Safety'],
        ['category' => 'Support & Trust', 'title' => 'When to use support tickets versus order messages in iGig', 'author' => 'Support Team'],
    ];
}

function faq_definitions(): array
{
    return [
        ['question' => 'How do clients place an order on iGig?', 'answer' => 'Clients choose a package, add any relevant addons, complete the brief, and submit payment through the available gateway or manual review flow.'],
        ['question' => 'How do talents get paid after a completed order?', 'answer' => 'Completed payments move into the talent wallet balance after tax, and eligible funds can then be requested through the configured withdrawal methods.'],
        ['question' => 'What happens when a bank transfer payment is still pending?', 'answer' => 'The order remains visible with pending payment status until an admin reviews the receipt and marks the payment as approved or rejected.'],
        ['question' => 'How should clients submit files and revisions?', 'answer' => 'Clients should keep briefs, files, and revision requests inside the order message thread so the delivery history stays complete and easy to audit.'],
        ['question' => 'Can talents offer faster delivery or extra support?', 'answer' => 'Yes. Talents can structure service addons such as rush delivery, strategy calls, or other extra support options alongside their main packages.'],
        ['question' => 'How do disputes work on service orders?', 'answer' => 'If a delivery or expectation issue arises, the client can raise a dispute flag on the order and the admin team can review the full conversation and attachments before resolving it.'],
        ['question' => 'What is the difference between a support ticket and an order message?', 'answer' => 'Order messages are for project-specific communication. Support tickets are for account, payment, policy, or platform issues that need admin assistance.'],
        ['question' => 'Can organisations use one account for multiple stakeholders?', 'answer' => 'Yes. Many teams use a shared client account and keep all approvals, delivery files, and invoices in one place for easier coordination.'],
        ['question' => 'What makes a talent profile more likely to convert?', 'answer' => 'Clear positioning, category-fit services, practical packages, quick response times, and visible reviews all improve conversion on marketplace listings.'],
        ['question' => 'How can admins QA the marketplace with seeded data?', 'answer' => 'Use the seeded clients, talents, orders, tickets, disputes, invoices, and transactions to validate dashboards, filters, support flows, and payout reporting end to end.'],
    ];
}

function media_source_pool(Basic $basic, array $categoryRows, string $publicPath): array
{
    $sources = [];

    foreach ([
        $basic->hero_bg_img,
        $basic->hero_static_img,
        $basic->about_section_image,
        $basic->feature_bg_img,
        $basic->testimonial_bg_img,
        $basic->newsletter_bg_img,
        $basic->cta_bg_img,
    ] as $image) {
        if (!empty($image)) {
            $full = $publicPath . '/assets/img/' . $image;
            if (file_exists($full)) {
                $sources[] = $full;
            }
        }
    }

    foreach ($categoryRows as $category) {
        if (!empty($category->image)) {
            $full = $publicPath . '/assets/img/service-categories/' . $category->image;
            if (file_exists($full)) {
                $sources[] = $full;
            }
        }
    }

    $sources[] = $publicPath . '/assets/img/users/profile.jpeg';
    $sources[] = $publicPath . '/assets/img/seller-blank-user.jpg';

    return array_values(array_unique(array_filter($sources, 'file_exists')));
}

function cycle_pick(array $items, int $index): string
{
    return $items[$index % count($items)];
}

function cleanup_seeded_dataset(array $talentEmails, array $clientEmails, string $projectRoot): void
{
    $sellerIds = Seller::query()->whereIn('email', $talentEmails)->pluck('id')->all();
    $userIds = User::query()->whereIn('email_address', $clientEmails)->pluck('id')->all();

    $serviceIds = empty($sellerIds) ? [] : Service::query()->whereIn('seller_id', $sellerIds)->pluck('id')->all();
    $orderIds = ServiceOrder::query()
        ->when(!empty($userIds), fn($q) => $q->orWhereIn('user_id', $userIds))
        ->when(!empty($sellerIds), fn($q) => $q->orWhereIn('seller_id', $sellerIds))
        ->pluck('id')
        ->all();
    $ticketIds = SupportTicket::query()
        ->when(!empty($userIds), fn($q) => $q->orWhere(function ($sub) use ($userIds) {
            $sub->where('user_type', 'user')->whereIn('user_id', $userIds);
        }))
        ->when(!empty($sellerIds), fn($q) => $q->orWhere(function ($sub) use ($sellerIds) {
            $sub->where('user_type', 'seller')->whereIn('user_id', $sellerIds);
        }))
        ->pluck('id')
        ->all();

    if (!empty($orderIds)) {
        ServiceOrderMessage::query()->whereIn('order_id', $orderIds)->delete();
    }

    if (!empty($ticketIds)) {
        TicketConversation::query()->whereIn('ticket_id', $ticketIds)->delete();
        SupportTicket::query()->whereIn('id', $ticketIds)->delete();
    }

    if (!empty($serviceIds)) {
        ServiceReview::query()->whereIn('service_id', $serviceIds)->delete();
        ServiceFaq::query()->whereIn('service_id', $serviceIds)->delete();
        ServiceAddon::query()->whereIn('service_id', $serviceIds)->delete();
        ServicePackage::query()->whereIn('service_id', $serviceIds)->delete();
        ServiceContent::query()->whereIn('service_id', $serviceIds)->delete();
        Service::query()->whereIn('id', $serviceIds)->delete();
    }

    if (!empty($userIds)) {
        ServiceReview::query()->whereIn('user_id', $userIds)->delete();
    }

    if (!empty($sellerIds)) {
        SellerInfo::query()->whereIn('seller_id', $sellerIds)->delete();
        Membership::query()->whereIn('seller_id', $sellerIds)->delete();
        Withdraw::query()->whereIn('seller_id', $sellerIds)->delete();
        Follower::query()->whereIn('follower_id', $sellerIds)->orWhereIn('following_id', $sellerIds)->delete();
    }

    if (!empty($orderIds) || !empty($sellerIds) || !empty($userIds)) {
        Transaction::query()
            ->when(!empty($orderIds), fn($q) => $q->orWhereIn('order_id', $orderIds))
            ->when(!empty($sellerIds), fn($q) => $q->orWhereIn('seller_id', $sellerIds))
            ->when(!empty($userIds), fn($q) => $q->orWhereIn('user_id', $userIds))
            ->delete();
        ServiceOrder::query()->whereIn('id', $orderIds)->delete();
    }

    if (!empty($sellerIds)) {
        Seller::query()->whereIn('id', $sellerIds)->delete();
    }

    if (!empty($userIds)) {
        User::query()->whereIn('id', $userIds)->delete();
    }

    $seededPostIds = PostInformation::query()
        ->where('slug', 'like', SEED_PREFIX . '%')
        ->pluck('post_id')
        ->unique()
        ->filter()
        ->all();

    if (!empty($seededPostIds)) {
        PostInformation::query()->whereIn('post_id', $seededPostIds)->delete();
        Post::query()->whereIn('id', $seededPostIds)->delete();
    }

    BlogCategory::query()->where('slug', 'like', SEED_PREFIX . '%')->delete();
    FAQ::query()->where('serial_number', '>=', 900)->delete();

    seed_glob_delete([
        $projectRoot . '/public/assets/admin/img/seller-photo/' . SEED_PREFIX . '*',
        $projectRoot . '/public/assets/img/users/' . SEED_PREFIX . '*',
        $projectRoot . '/public/assets/img/posts/' . SEED_PREFIX . '*',
        $projectRoot . '/public/assets/img/services/thumbnail-images/' . SEED_PREFIX . '*',
        $projectRoot . '/public/assets/img/services/slider-images/' . SEED_PREFIX . '*',
        $projectRoot . '/public/assets/img/attachments/service/' . SEED_PREFIX . '*',
        $projectRoot . '/public/assets/file/ticket-files/' . SEED_PREFIX . '*',
        $projectRoot . '/public/assets/file/message-files/' . SEED_PREFIX . '*',
        $projectRoot . '/public/assets/front/img/membership/receipt/' . SEED_PREFIX . '*',
        $projectRoot . '/public/assets/file/invoices/service/SEED-IG-*',
    ]);
}

$projectRoot = realpath(__DIR__ . '/..');
$publicPath = $projectRoot . '/public';

$language = Language::query()->where('is_default', 1)->firstOrFail();
$basic = Basic::query()->firstOrFail();
View::share('currentLanguageInfo', $language);
View::share('websiteInfo', $basic);
$admin = Admin::query()->firstOrFail();
$categoryRows = ServiceCategory::query()
    ->with('subcategory')
    ->where('language_id', $language->id)
    ->where('status', 1)
    ->orderBy('id')
    ->get()
    ->keyBy('name');

$talentSeed = talent_definitions();
$clientSeed = client_definitions();

cleanup_seeded_dataset(
    array_column($talentSeed, 'email'),
    array_column($clientSeed, 'email'),
    $projectRoot
);

$skillMap = [];
foreach (skill_catalog() as $skillName) {
    $skill = Skill::query()->updateOrCreate(
        ['language_id' => $language->id, 'slug' => Str::slug($skillName)],
        ['name' => $skillName, 'status' => 1]
    );
    $skillMap[$skillName] = $skill->id;
}

$withdrawMethods = [];
foreach ([
    ['name' => 'M-Pesa', 'min_limit' => 500, 'max_limit' => 150000, 'fixed_charge' => 20, 'percentage_charge' => 1.5],
    ['name' => 'Bank Transfer', 'min_limit' => 1000, 'max_limit' => 250000, 'fixed_charge' => 60, 'percentage_charge' => 1.0],
    ['name' => 'Airtel Money', 'min_limit' => 500, 'max_limit' => 100000, 'fixed_charge' => 15, 'percentage_charge' => 1.25],
] as $method) {
    $withdrawMethods[$method['name']] = WithdrawPaymentMethod::query()->updateOrCreate(
        ['name' => $method['name']],
        $method + ['status' => 1]
    );
}

$mediaPool = media_source_pool($basic, $categoryRows->all(), $publicPath);

foreach (Seller::query()->where(function ($query) {
    $query->whereNull('photo')->orWhere('photo', '');
})->orderBy('id')->get() as $index => $seller) {
    $photoSource = cycle_pick($mediaPool, $index + 2);
    $photoExt = pathinfo($photoSource, PATHINFO_EXTENSION) ?: 'jpg';
    $seller->update([
        'photo' => copy_seed_asset(
            $photoSource,
            $publicPath . '/assets/admin/img/seller-photo',
            SEED_PREFIX . 'backfill-seller-' . $seller->id . '.' . $photoExt
        ),
    ]);
}

foreach (User::query()->where(function ($query) {
    $query->whereNull('image')->orWhere('image', '');
})->orderBy('id')->get() as $index => $user) {
    $imageSource = cycle_pick($mediaPool, $index + 7);
    $imageExt = pathinfo($imageSource, PATHINFO_EXTENSION) ?: 'jpg';
    $user->update([
        'image' => copy_seed_asset(
            $imageSource,
            $publicPath . '/assets/img/users',
            SEED_PREFIX . 'backfill-user-' . $user->id . '.' . $imageExt
        ),
    ]);
}

foreach (Service::query()->where(function ($query) {
    $query->whereNull('thumbnail_image')->orWhere('thumbnail_image', '');
})->orderBy('id')->get() as $index => $service) {
    $thumbSource = cycle_pick($mediaPool, $index + 11);
    $thumbExt = pathinfo($thumbSource, PATHINFO_EXTENSION) ?: 'jpg';
    $service->update([
        'thumbnail_image' => copy_seed_asset(
            $thumbSource,
            $publicPath . '/assets/img/services/thumbnail-images',
            SEED_PREFIX . 'backfill-service-thumb-' . $service->id . '.' . $thumbExt
        ),
    ]);
}

foreach ([
    $publicPath . '/assets/admin/img/seller-photo',
    $publicPath . '/assets/img/users',
    $publicPath . '/assets/img/posts',
    $publicPath . '/assets/img/services/thumbnail-images',
    $publicPath . '/assets/img/services/slider-images',
    $publicPath . '/assets/img/attachments/service',
    $publicPath . '/assets/file/ticket-files',
    $publicPath . '/assets/file/message-files',
    $publicPath . '/assets/front/img/membership/receipt',
    $publicPath . '/assets/file/invoices/service',
    $publicPath . '/assets/file/zip-files',
] as $dir) {
    ensure_directory($dir);
}

$talents = [];
$packageMap = Package::query()->where('status', 1)->get()->keyBy('title');
$packageCycle = ['Growth', 'Pro', 'Growth', 'Pro', 'Growth', 'Pro', 'Growth', 'Pro', 'Growth', 'Pro', 'Growth', 'FREE', 'Growth', 'Pro', 'Growth', 'Pro', 'Growth', 'Pro', 'Growth', 'FREE'];

$categorySkillMap = [
    'Graphics & Design' => ['Logo Design', 'Brand Strategy', 'Illustration'],
    'Digital Marketing' => ['SEO Audit', 'Email Marketing', 'Social Ads'],
    'Writing & Translation' => ['Copywriting', 'Proofreading', 'Content Calendar'],
    'Video & Animation' => ['Video Editing', 'Motion Graphics', 'Storyboarding'],
    'Programming &Tech' => ['Web Development', 'WordPress', 'Mobile Apps'],
    'Music & Audio' => ['Voice Over', 'Music Production', 'Audio Cleanup'],
    'Business' => ['Business Consulting', 'Market Research', 'Virtual Assistance'],
    'Lifestyle' => ['Fashion Consultation', 'Content Calendar', 'Brand Strategy'],
    'Data & Analytics' => ['Data Analysis', 'Data Visualization', 'Statistical Reporting'],
    'Engineering & Architecture' => ['CAD Design', 'Architectural Concepts', 'Product Design'],
    'AI Services' => ['Prompt Engineering', 'AI Chatbots', 'Automation Audits'],
    'Photography' => ['Photography', 'Photo Editing', 'Brand Strategy'],
];

foreach ($talentSeed as $index => $talent) {
    $photoSource = cycle_pick($mediaPool, $index);
    $photoExt = pathinfo($photoSource, PATHINFO_EXTENSION) ?: 'jpg';
    $photoFile = copy_seed_asset(
        $photoSource,
        $publicPath . '/assets/admin/img/seller-photo',
        SEED_PREFIX . 'seller-' . Str::slug($talent['username']) . '.' . $photoExt
    );

    $seller = Seller::query()->create([
        'photo' => $photoFile,
        'email' => $talent['email'],
        'recipient_mail' => $talent['email'],
        'phone' => '+2547' . str_pad((string) (10100000 + $index), 8, '0', STR_PAD_LEFT),
        'username' => $talent['username'],
        'password' => Hash::make(TALENT_PASSWORD),
        'status' => 1,
        'amount' => 0,
        'email_verified_at' => now(),
        'avg_rating' => 0,
        'show_email_addresss' => 1,
        'show_phone_number' => 1,
        'show_contact_form' => 1,
    ]);

    $skillIds = array_values(array_filter(array_map(
        fn($name) => $skillMap[$name] ?? null,
        $categorySkillMap[$talent['category']] ?? ['Brand Strategy', 'Copywriting', 'Web Development']
    )));

    SellerInfo::query()->create([
        'language_id' => $language->id,
        'seller_id' => $seller->id,
        'name' => $talent['first'] . ' ' . $talent['last'],
        'skills' => json_encode($skillIds),
        'country' => 'Kenya',
        'city' => $talent['city'],
        'state' => 'Uasin Gishu',
        'zip_code' => '30100',
        'address' => $talent['city'] . ', Kenya',
        'details' => $talent['first'] . ' leads ' . strtolower($talent['focus']) . ' work for brands, organisations, and teams that need sharp execution with dependable communication.',
    ]);

    $package = $packageMap[$packageCycle[$index]] ?? $packageMap['Growth'];
    $startDate = Carbon::now()->subDays(30 - $index);
    $expireDate = match ($package->term) {
        'monthly' => $startDate->copy()->addMonth(),
        'yearly' => $startDate->copy()->addYear(),
        default => $startDate->copy()->addYears(5),
    };

    $receiptSource = cycle_pick($mediaPool, $index + 3);
    $receiptExt = pathinfo($receiptSource, PATHINFO_EXTENSION) ?: 'png';
    $receiptFile = copy_seed_asset(
        $receiptSource,
        $publicPath . '/assets/front/img/membership/receipt',
        SEED_PREFIX . 'membership-' . Str::slug($talent['username']) . '.' . $receiptExt
    );

    $membership = Membership::query()->create([
        'price' => $package->price,
        'currency' => $basic->base_currency_text,
        'currency_symbol' => $basic->base_currency_symbol,
        'payment_method' => 'Manual Review',
        'transaction_id' => 'SEED-PKG-' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
        'status' => 1,
        'is_trial' => 0,
        'trial_days' => 0,
        'receipt' => $receiptFile,
        'transaction_details' => json_encode(['seeded' => true, 'package' => $package->title]),
        'settings' => json_encode(['membership_invoice' => null, 'seeded' => true, 'package_title' => $package->title]),
        'package_id' => $package->id,
        'seller_id' => $seller->id,
        'start_date' => $startDate->toDateString(),
        'expire_date' => $expireDate->toDateString(),
        'modified' => 0,
        'created_at' => $startDate,
        'updated_at' => $startDate,
    ]);

    Transaction::query()->create([
        'transcation_id' => 'SEED-TXN-PKG-' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
        'order_id' => $membership->id,
        'transcation_type' => 5,
        'user_id' => null,
        'seller_id' => $seller->id,
        'payment_status' => 'completed',
        'payment_method' => 'Manual Review',
        'grand_total' => $package->price,
        'tax' => 0,
        'pre_balance' => null,
        'after_balance' => null,
        'gateway_type' => 'offline',
        'currency_symbol' => $basic->base_currency_symbol,
        'currency_symbol_position' => $basic->base_currency_symbol_position,
        'created_at' => $startDate,
        'updated_at' => $startDate,
    ]);

    $talents[$talent['email']] = [
        'model' => $seller,
        'membership' => $membership,
        'skill_ids' => $skillIds,
        'definition' => $talent,
    ];
}

$clients = [];
foreach ($clientSeed as $index => $client) {
    $imageSource = cycle_pick($mediaPool, $index + 7);
    $imageExt = pathinfo($imageSource, PATHINFO_EXTENSION) ?: 'jpg';
    $imageFile = copy_seed_asset(
        $imageSource,
        $publicPath . '/assets/img/users',
        SEED_PREFIX . 'client-' . Str::slug($client['username']) . '.' . $imageExt
    );

    $clients[$client['email']] = User::query()->create([
        'first_name' => $client['name'],
        'last_name' => 'Team',
        'image' => $imageFile,
        'username' => $client['username'],
        'email_address' => $client['email'],
        'email_verified_at' => now(),
        'password' => Hash::make(CLIENT_PASSWORD),
        'phone_number' => $client['phone'],
        'address' => $client['city'] . ', Kenya',
        'city' => $client['city'],
        'state' => 'Uasin Gishu',
        'country' => 'Kenya',
        'status' => 1,
    ]);
}

$services = [];
$servicePackageMap = [];
$blueprints = service_blueprints();

foreach ($blueprints as $index => $blueprint) {
    $sellerInfo = $talents[$blueprint['seller']];
    $seller = $sellerInfo['model'];
    $category = $categoryRows[$blueprint['category']] ?? null;

    if (!$category) {
        throw new RuntimeException('Missing category: ' . $blueprint['category']);
    }

    $subcategory = null;
    if (!empty($blueprint['subcategory'])) {
        $subcategory = $category->subcategory->firstWhere('name', $blueprint['subcategory']);
    }

    $thumbnailSource = cycle_pick($mediaPool, $index + 5);
    $thumbExt = pathinfo($thumbnailSource, PATHINFO_EXTENSION) ?: 'jpg';
    $thumbnailFile = copy_seed_asset(
        $thumbnailSource,
        $publicPath . '/assets/img/services/thumbnail-images',
        SEED_PREFIX . 'service-thumb-' . Str::slug($blueprint['title']) . '.' . $thumbExt
    );

    $sliderFiles = [];
    for ($i = 0; $i < 3; $i++) {
        $sliderSource = cycle_pick($mediaPool, $index + $i + 11);
        $sliderExt = pathinfo($sliderSource, PATHINFO_EXTENSION) ?: 'jpg';
        $sliderFiles[] = copy_seed_asset(
            $sliderSource,
            $publicPath . '/assets/img/services/slider-images',
            SEED_PREFIX . 'service-slider-' . Str::slug($blueprint['title']) . '-' . ($i + 1) . '.' . $sliderExt
        );
    }

    $service = Service::query()->create([
        'seller_id' => $seller->id,
        'thumbnail_image' => $thumbnailFile,
        'slider_images' => json_encode($sliderFiles),
        'video_preview_link' => null,
        'live_demo_link' => null,
        'quote_btn_status' => $index % 3 === 0 ? 1 : 0,
        'service_status' => 1,
        'is_featured' => $index % 4 === 0 ? 'yes' : 'no',
        'average_rating' => 0,
        'package_lowest_price' => $blueprint['price'],
        'skills' => json_encode($sellerInfo['skill_ids']),
    ]);

    ServiceContent::query()->create([
        'language_id' => $language->id,
        'service_category_id' => $category->id,
        'service_subcategory_id' => $subcategory?->id,
        'service_id' => $service->id,
        'form_id' => null,
        'title' => $blueprint['title'],
        'slug' => createSlug($blueprint['title']),
        'description' => '<p>' . e($blueprint['title']) . ' with a strong emphasis on clarity, responsiveness, and outcomes that fit East African and global-facing brands.</p><p>This service is structured for organisations that need dependable delivery, polished outputs, and practical collaboration from brief to handover.</p>',
        'tags' => implode(',', [Str::lower($blueprint['category']), Str::lower($sellerInfo['definition']['focus']), 'kenya', 'freelance']),
        'skills' => json_encode($sellerInfo['skill_ids']),
        'meta_keywords' => $blueprint['title'] . ', ' . $blueprint['category'] . ', Kenya talent',
        'meta_description' => $blueprint['title'] . ' on iGig by ' . $sellerInfo['definition']['first'] . ' ' . $sellerInfo['definition']['last'] . '.',
    ]);

    $tierNames = ['Starter' => 1.0, 'Growth' => 1.55, 'Premium' => 2.25];
    $packageRecords = [];
    $serial = 1;
    foreach ($tierNames as $tierName => $multiplier) {
        $price = round($blueprint['price'] * $multiplier, 2);
        $packageRecord = ServicePackage::query()->create([
            'language_id' => $language->id,
            'service_id' => $service->id,
            'name' => $tierName,
            'current_price' => $price,
            'previous_price' => round($price * 1.15, 2),
            'delivery_time' => match ($tierName) {
                'Starter' => 5,
                'Growth' => 3,
                default => 2,
            },
            'number_of_revision' => match ($tierName) {
                'Starter' => 1,
                'Growth' => 3,
                default => 5,
            },
            'features' => implode(PHP_EOL, [
                'Discovery and planning',
                'Execution aligned to the brief',
                'Delivery files ready for use',
                $tierName === 'Premium' ? 'Priority turnaround and deeper support' : 'Structured revision support',
            ]),
        ]);
        $packageRecords[$tierName] = $packageRecord;
        $serial++;
    }

    $addonRecords = [
        ServiceAddon::query()->create([
            'language_id' => $language->id,
            'service_id' => $service->id,
            'name' => 'Rush delivery',
            'price' => round($blueprint['price'] * 0.25, 2),
        ]),
        ServiceAddon::query()->create([
            'language_id' => $language->id,
            'service_id' => $service->id,
            'name' => 'Strategy handover call',
            'price' => round($blueprint['price'] * 0.18, 2),
        ]),
    ];

    foreach ([
        ['question' => 'What do you need to get started?', 'answer' => 'A clear brief, business context, preferred direction, and any reference material you already have.'],
        ['question' => 'How do revisions work?', 'answer' => 'Each package includes a fixed revision count. Feedback is consolidated and implemented in one working cycle per revision.'],
    ] as $faqIndex => $faq) {
        ServiceFaq::query()->create([
            'language_id' => $language->id,
            'service_id' => $service->id,
            'question' => $faq['question'],
            'answer' => $faq['answer'],
            'serial_number' => $faqIndex + 1,
        ]);
    }

    $services[$blueprint['title']] = $service;
    $servicePackageMap[$service->id] = [
        'tiers' => $packageRecords,
        'addons' => $addonRecords,
    ];
}

$sellerBalances = [];
$completedOrderTotal = 0.0;
$completedOrderTax = 0.0;
$completedOrdersForReview = [];
$orderController = app(AdminOrderController::class);

foreach (order_blueprints() as $index => $orderBlueprint) {
    $client = $clients[$orderBlueprint['client']];
    $service = $services[$orderBlueprint['service']];
    $packageInfo = $servicePackageMap[$service->id];
    $package = $packageInfo['tiers'][$orderBlueprint['tier']];
    $seller = $service->seller;
    $membership = $talents[$seller->email]['membership'];

    $selectedAddons = [];
    $addonTotal = 0.0;
    foreach ($orderBlueprint['addons'] as $addonIndex) {
        $addon = $packageInfo['addons'][$addonIndex] ?? null;
        if ($addon) {
            $selectedAddons[] = [
                'id' => $addon->id,
                'price' => (float) $addon->price,
            ];
            $addonTotal += (float) $addon->price;
        }
    }

    $subtotal = (float) $package->current_price + $addonTotal;
    $taxPercentage = (float) $basic->tax;
    $tax = round(($subtotal * $taxPercentage) / 100, 2);
    $grandTotal = round($subtotal + $tax, 2);
    $createdAt = Carbon::now()->subDays($orderBlueprint['days_ago'])->setTime(10 + ($index % 6), 15, 0);

    $receipt = null;
    if ($orderBlueprint['payment_status'] !== 'completed') {
        $receiptSource = cycle_pick($mediaPool, $index + 19);
        $receiptExt = pathinfo($receiptSource, PATHINFO_EXTENSION) ?: 'png';
        $receipt = copy_seed_asset(
            $receiptSource,
            $publicPath . '/assets/img/attachments/service',
            SEED_PREFIX . 'order-receipt-' . ($index + 1) . '.' . $receiptExt
        );
    }

    $order = ServiceOrder::query()->create([
        'user_id' => $client->id,
        'seller_id' => $seller->id,
        'order_number' => 'SEED-IG-' . str_pad((string) ($index + 1001), 4, '0', STR_PAD_LEFT),
        'name' => $client->first_name,
        'email_address' => $client->email_address,
        'informations' => json_encode([
            'project_brief' => (object) ['type' => 5, 'value' => 'We need a delivery that reflects our brand, reaches the right audience, and can be used confidently across digital channels.'],
            'brand_name' => (object) ['type' => 1, 'value' => $client->first_name],
            'deadline' => (object) ['type' => 1, 'value' => $createdAt->copy()->addDays(7)->toDateString()],
            'contact_phone' => (object) ['type' => 1, 'value' => $client->phone_number],
        ]),
        'service_id' => $service->id,
        'package_id' => $package->id,
        'seller_membership_id' => $membership->id,
        'package_price' => $package->current_price,
        'addons' => empty($selectedAddons) ? null : json_encode($selectedAddons),
        'addon_price' => $addonTotal,
        'grand_total' => $grandTotal,
        'tax_percentage' => $taxPercentage,
        'tax' => $tax,
        'currency_text' => $basic->base_currency_text,
        'currency_text_position' => $basic->base_currency_text_position,
        'currency_symbol' => $basic->base_currency_symbol,
        'currency_symbol_position' => $basic->base_currency_symbol_position,
        'payment_method' => $orderBlueprint['payment_method'],
        'gateway_type' => $orderBlueprint['gateway_type'],
        'payment_status' => $orderBlueprint['payment_status'],
        'order_status' => $orderBlueprint['order_status'],
        'receipt' => $receipt,
        'invoice' => null,
        'raise_status' => $orderBlueprint['raise_status'],
        'created_at' => $createdAt,
        'updated_at' => $createdAt,
    ]);

    $conversationTimeline = [
        ['person_id' => $client->id, 'person_type' => 'user', 'message' => 'We have shared the brief and would like a clear timeline for first delivery.'],
        ['person_id' => $seller->id, 'person_type' => 'seller', 'message' => 'Received. I have reviewed the scope and will share the first working draft within the agreed turnaround.'],
        ['person_id' => $admin->id, 'person_type' => 'admin', 'message' => 'Platform note: keep all revisions and files inside this order thread so the history remains complete.'],
    ];

    foreach ($conversationTimeline as $msgIndex => $msg) {
        $fileName = null;
        $fileOriginalName = null;

        if ($msgIndex === 0 || ($order->raise_status !== 0 && $msgIndex === 1)) {
            $messageSource = cycle_pick($mediaPool, $index + $msgIndex + 23);
            $messageExt = pathinfo($messageSource, PATHINFO_EXTENSION) ?: 'jpg';
            $fileName = copy_seed_asset(
                $messageSource,
                $publicPath . '/assets/file/message-files',
                SEED_PREFIX . 'order-message-' . $order->order_number . '-' . ($msgIndex + 1) . '.' . $messageExt
            );
            $fileOriginalName = 'project-reference-' . ($msgIndex + 1) . '.' . $messageExt;
        }

        ServiceOrderMessage::query()->create([
            'person_id' => $msg['person_id'],
            'person_type' => $msg['person_type'],
            'order_id' => $order->id,
            'message' => $msg['message'],
            'file_name' => $fileName,
            'file_original_name' => $fileOriginalName,
            'created_at' => $createdAt->copy()->addHours($msgIndex + 1),
            'updated_at' => $createdAt->copy()->addHours($msgIndex + 1),
        ]);
    }

    if ($order->raise_status !== 0 || $order->order_status === 'processing') {
        $extraMessages = [
            ['person_id' => $client->id, 'person_type' => 'user', 'message' => 'Sharing an extra reference so the delivery direction is aligned with what our team approved internally.'],
            ['person_id' => $seller->id, 'person_type' => 'seller', 'message' => 'Received. I have adjusted the working files and noted the specific concern in the delivery checklist.'],
            ['person_id' => $admin->id, 'person_type' => 'admin', 'message' => 'Admin review note: the conversation, attachment trail, and current order status are now complete enough for QA and dispute handling.'],
        ];

        foreach ($extraMessages as $extraIndex => $msg) {
            $messageSource = cycle_pick($mediaPool, $index + $extraIndex + 31);
            $messageExt = pathinfo($messageSource, PATHINFO_EXTENSION) ?: 'jpg';
            $fileName = copy_seed_asset(
                $messageSource,
                $publicPath . '/assets/file/message-files',
                SEED_PREFIX . 'order-extra-' . $order->order_number . '-' . ($extraIndex + 1) . '.' . $messageExt
            );

            ServiceOrderMessage::query()->create([
                'person_id' => $msg['person_id'],
                'person_type' => $msg['person_type'],
                'order_id' => $order->id,
                'message' => $msg['message'],
                'file_name' => $fileName,
                'file_original_name' => 'supporting-file-' . ($extraIndex + 1) . '.' . $messageExt,
                'created_at' => $createdAt->copy()->addHours(5 + $extraIndex),
                'updated_at' => $createdAt->copy()->addHours(5 + $extraIndex),
            ]);
        }
    }

    if ($order->payment_status === 'completed') {
        $invoiceName = $orderController->generateInvoice($order->fresh());
        $order->update(['invoice' => $invoiceName]);

        $preBalance = $sellerBalances[$seller->id] ?? 0.0;
        $afterBalance = round($preBalance + ($grandTotal - $tax), 2);
        $sellerBalances[$seller->id] = $afterBalance;

        Transaction::query()->create([
            'transcation_id' => 'SEED-TXN-ORD-' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
            'order_id' => $order->id,
            'transcation_type' => 1,
            'user_id' => $client->id,
            'seller_id' => $seller->id,
            'payment_status' => 'completed',
            'payment_method' => $orderBlueprint['payment_method'],
            'grand_total' => $grandTotal,
            'tax' => $tax,
            'pre_balance' => $preBalance,
            'after_balance' => $afterBalance,
            'gateway_type' => $orderBlueprint['gateway_type'],
            'currency_symbol' => $basic->base_currency_symbol,
            'currency_symbol_position' => $basic->base_currency_symbol_position,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        $completedOrderTotal += $grandTotal;
        $completedOrderTax += $tax;

        if ($order->order_status === 'completed') {
            $completedOrdersForReview[] = $order;
        }
    }
}

$reviewComments = [
    'Clear communication, strong quality, and delivery exactly on the brief.',
    'Very dependable talent. The process was smooth and the output was ready to use.',
    'Great collaboration from kickoff to handover. I would hire again.',
    'Fast turnaround, practical updates, and well-structured final files.',
    'Professional quality and a good understanding of the business context.',
    'Excellent execution with helpful revision handling and steady updates.',
];

foreach ($completedOrdersForReview as $index => $order) {
    ServiceReview::query()->create([
        'user_id' => $order->user_id,
        'service_id' => $order->service_id,
        'rating' => 4 + ($index % 2),
        'comment' => $reviewComments[$index % count($reviewComments)],
        'created_at' => $order->created_at->copy()->addDays(3),
        'updated_at' => $order->created_at->copy()->addDays(3),
    ]);
}

$manualAdjustments = [
    ['seller' => 'brian.kiptoo@igig.local', 'type' => 3, 'amount' => 2500, 'status' => 'completed', 'method' => 'Admin Adjustment'],
    ['seller' => 'stephen.kenya@igig.local', 'type' => 3, 'amount' => 3000, 'status' => 'completed', 'method' => 'Admin Adjustment'],
    ['seller' => 'allan.rotich@igig.local', 'type' => 4, 'amount' => 800, 'status' => 'completed', 'method' => 'Chargeback Adjustment'],
    ['seller' => 'janet.ngetich@igig.local', 'type' => 3, 'amount' => 1500, 'status' => 'completed', 'method' => 'Admin Adjustment'],
];

foreach ($manualAdjustments as $index => $adjustment) {
    $seller = $talents[$adjustment['seller']]['model'];
    $preBalance = $sellerBalances[$seller->id] ?? 0.0;
    $sign = in_array($adjustment['type'], [2, 4], true) ? -1 : 1;
    $afterBalance = round($preBalance + ($sign * $adjustment['amount']), 2);
    $sellerBalances[$seller->id] = $afterBalance;

    Transaction::query()->create([
        'transcation_id' => 'SEED-TXN-ADJ-' . ($index + 1),
        'order_id' => null,
        'transcation_type' => $adjustment['type'],
        'user_id' => null,
        'seller_id' => $seller->id,
        'payment_status' => $adjustment['status'],
        'payment_method' => $adjustment['method'],
        'grand_total' => $adjustment['amount'],
        'tax' => 0,
        'pre_balance' => $preBalance,
        'after_balance' => $afterBalance,
        'gateway_type' => null,
        'currency_symbol' => $basic->base_currency_symbol,
        'currency_symbol_position' => $basic->base_currency_symbol_position,
        'created_at' => Carbon::now()->subDays(6 - $index),
        'updated_at' => Carbon::now()->subDays(6 - $index),
    ]);
}

$withdrawBlueprints = [
    ['seller' => 'tracy.jelagat@igig.local', 'amount' => 3200, 'method' => 'M-Pesa'],
    ['seller' => 'mark.bundotich@igig.local', 'amount' => 5500, 'method' => 'Bank Transfer'],
    ['seller' => 'naomi.too@igig.local', 'amount' => 2800, 'method' => 'Airtel Money'],
    ['seller' => 'daniel.cheruiyot@igig.local', 'amount' => 4100, 'method' => 'M-Pesa'],
];

foreach ($withdrawBlueprints as $index => $withdrawBlueprint) {
    $seller = $talents[$withdrawBlueprint['seller']]['model'];
    $method = $withdrawMethods[$withdrawBlueprint['method']];
    $preBalance = $sellerBalances[$seller->id] ?? 0.0;
    $amount = min($withdrawBlueprint['amount'], max(0, $preBalance - 500));
    if ($amount <= 0) {
        continue;
    }

    $fixedCharge = (float) $method->fixed_charge;
    $percentageCharge = (($amount - $fixedCharge) * (float) $method->percentage_charge) / 100;
    $totalCharge = round($fixedCharge + $percentageCharge, 2);
    $payableAmount = round($amount - $totalCharge, 2);
    $afterBalance = round($preBalance - $amount, 2);
    $sellerBalances[$seller->id] = $afterBalance;

    $withdraw = Withdraw::query()->create([
        'seller_id' => $seller->id,
        'withdraw_id' => 'SEED-WD-' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
        'method_id' => $method->id,
        'amount' => $amount,
        'payable_amount' => $payableAmount,
        'total_charge' => $totalCharge,
        'additional_reference' => 'Seeded wallet payout',
        'feilds' => json_encode(['account_name' => $seller->username, 'account_ref' => 'SEED-' . strtoupper(Str::random(6))]),
        'status' => 0,
        'created_at' => Carbon::now()->subDays(2 - $index),
        'updated_at' => Carbon::now()->subDays(2 - $index),
    ]);

    Transaction::query()->create([
        'transcation_id' => 'SEED-TXN-WD-' . ($index + 1),
        'order_id' => $withdraw->id,
        'transcation_type' => 2,
        'user_id' => null,
        'seller_id' => $seller->id,
        'payment_status' => 'pending',
        'payment_method' => (string) $method->id,
        'grand_total' => $amount,
        'tax' => 0,
        'pre_balance' => $preBalance,
        'after_balance' => $afterBalance,
        'gateway_type' => null,
        'currency_symbol' => $basic->base_currency_symbol,
        'currency_symbol_position' => $basic->base_currency_symbol_position,
        'created_at' => Carbon::now()->subDays(2 - $index),
        'updated_at' => Carbon::now()->subDays(2 - $index),
    ]);
}

foreach ($talents as $email => $talent) {
    $seller = $talent['model'];
    $sellerServices = Service::query()->where('seller_id', $seller->id)->pluck('id')->all();
    $avgRating = empty($sellerServices)
        ? 0
        : round((float) ServiceReview::query()->whereIn('service_id', $sellerServices)->avg('rating'), 2);

    $seller->update([
        'amount' => round($sellerBalances[$seller->id] ?? 0, 2),
        'avg_rating' => $avgRating ?: 0,
    ]);
}

$serviceIds = Service::query()->pluck('id')->all();
foreach ($serviceIds as $serviceId) {
    $avg = ServiceReview::query()->where('service_id', $serviceId)->avg('rating');
    Service::query()->where('id', $serviceId)->update([
        'average_rating' => $avg ? round((float) $avg, 2) : 0,
    ]);
}

$talentModels = array_values(array_map(fn($row) => $row['model'], $talents));
for ($i = 0; $i < count($talentModels); $i++) {
    $current = $talentModels[$i];
    $next = $talentModels[($i + 1) % count($talentModels)];
    $after = $talentModels[($i + 2) % count($talentModels)];

    Follower::query()->create([
        'follower_id' => $current->id,
        'following_id' => $next->id,
        'type' => 'seller',
        'created_at' => Carbon::now()->subDays(20 - ($i % 10)),
        'updated_at' => Carbon::now()->subDays(20 - ($i % 10)),
    ]);

    Follower::query()->create([
        'follower_id' => $current->id,
        'following_id' => $after->id,
        'type' => 'seller',
        'created_at' => Carbon::now()->subDays(10 - ($i % 5)),
        'updated_at' => Carbon::now()->subDays(10 - ($i % 5)),
    ]);
}

foreach (support_ticket_blueprints() as $index => $ticketBlueprint) {
    $isSeller = $ticketBlueprint['type'] === 'seller';
    $owner = $isSeller ? $talents[$ticketBlueprint['email']]['model'] : $clients[$ticketBlueprint['email']];
    $attachmentSource = cycle_pick($mediaPool, $index + 27);
    $attachmentExt = pathinfo($attachmentSource, PATHINFO_EXTENSION) ?: 'png';
    $attachment = copy_seed_asset(
        $attachmentSource,
        $publicPath . '/assets/file/ticket-files',
        SEED_PREFIX . 'ticket-' . ($index + 1) . '.' . $attachmentExt
    );

    $ticketCreatedAt = Carbon::now()->subDays(8 - $index)->setTime(9 + $index, 0);
    $ticket = SupportTicket::query()->create([
        'user_id' => $owner->id,
        'user_type' => $ticketBlueprint['type'],
        'admin_id' => $admin->id,
        'ticket_number' => 'SEED-TKT-' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
        'subject' => $ticketBlueprint['subject'],
        'message' => 'This seeded support ticket exists to exercise the conversation, status, and attachment flows in the local marketplace setup.',
        'attachment' => $attachment,
        'status' => $ticketBlueprint['status'],
        'created_at' => $ticketCreatedAt,
        'updated_at' => $ticketCreatedAt,
    ]);

    TicketConversation::query()->create([
        'ticket_id' => $ticket->id,
        'person_id' => $admin->id,
        'person_type' => 'admin',
        'reply' => 'Support has reviewed the request and shared the next action inside the thread.',
        'attachment' => null,
        'created_at' => $ticketCreatedAt->copy()->addHours(2),
        'updated_at' => $ticketCreatedAt->copy()->addHours(2),
    ]);

    TicketConversation::query()->create([
        'ticket_id' => $ticket->id,
        'person_id' => $owner->id,
        'person_type' => $ticketBlueprint['type'],
        'reply' => 'Confirmed. We can proceed with the requested follow-up and keep everything in this ticket history.',
        'attachment' => null,
        'created_at' => $ticketCreatedAt->copy()->addHours(5),
        'updated_at' => $ticketCreatedAt->copy()->addHours(5),
    ]);

    if ($ticketBlueprint['status'] === 'pending' || $index % 2 === 0) {
        $conversationAttachmentSource = cycle_pick($mediaPool, $index + 36);
        $conversationAttachmentExt = pathinfo($conversationAttachmentSource, PATHINFO_EXTENSION) ?: 'png';
        $conversationAttachment = copy_seed_asset(
            $conversationAttachmentSource,
            $publicPath . '/assets/file/ticket-files',
            SEED_PREFIX . 'ticket-conversation-' . ($index + 1) . '.' . $conversationAttachmentExt
        );

        TicketConversation::query()->create([
            'ticket_id' => $ticket->id,
            'person_id' => $admin->id,
            'person_type' => 'admin',
            'reply' => 'Attached an internal review reference so the support thread has a realistic follow-up with context and file history.',
            'attachment' => $conversationAttachment,
            'created_at' => $ticketCreatedAt->copy()->addHours(8),
            'updated_at' => $ticketCreatedAt->copy()->addHours(8),
        ]);
    }
}

$blogCategories = [];
foreach (blog_category_definitions() as $index => $name) {
    $slug = SEED_PREFIX . Str::slug($name);
    $blogCategories[$name] = BlogCategory::query()->create([
        'language_id' => $language->id,
        'name' => $name,
        'slug' => $slug,
        'status' => 1,
        'serial_number' => 900 + $index,
        'created_at' => Carbon::now()->subDays(40 - $index),
        'updated_at' => Carbon::now()->subDays(40 - $index),
    ]);
}

foreach (blog_post_definitions() as $index => $postDef) {
    $imageSource = cycle_pick($mediaPool, $index + 12);
    $imageExt = pathinfo($imageSource, PATHINFO_EXTENSION) ?: 'jpg';
    $imageFile = copy_seed_asset(
        $imageSource,
        $publicPath . '/assets/img/posts',
        SEED_PREFIX . 'post-' . Str::slug($postDef['title']) . '.' . $imageExt
    );

    $createdAt = Carbon::now()->subDays(35 - $index)->setTime(8 + ($index % 5), 45, 0);
    $post = Post::query()->create([
        'image' => $imageFile,
        'serial_number' => 900 + $index,
        'created_at' => $createdAt,
        'updated_at' => $createdAt,
    ]);

    PostInformation::query()->create([
        'language_id' => $language->id,
        'blog_category_id' => $blogCategories[$postDef['category']]->id,
        'post_id' => $post->id,
        'title' => $postDef['title'],
        'slug' => SEED_PREFIX . Str::slug($postDef['title']),
        'author' => $postDef['author'],
        'content' => '<p>' . e($postDef['title']) . ' with practical guidance for teams using iGig to scope work, manage talent, and keep delivery accountable.</p><p>This seeded article exists so admin and public blog workflows have realistic content to list, filter, and moderate. It also acts as support-oriented knowledge content where no dedicated KB module exists in this install.</p><p>Use the seeded orders, tickets, memberships, and wallet activity together with these posts to test the marketplace from discovery through delivery and support.</p>',
        'meta_keywords' => 'igig, marketplace, talent, clients, support, operations',
        'meta_description' => $postDef['title'] . ' on iGig.',
        'created_at' => $createdAt,
        'updated_at' => $createdAt,
    ]);
}

foreach (faq_definitions() as $index => $faq) {
    FAQ::query()->create([
        'language_id' => $language->id,
        'question' => $faq['question'],
        'answer' => $faq['answer'],
        'serial_number' => 900 + $index,
        'created_at' => Carbon::now()->subDays(20 - $index),
        'updated_at' => Carbon::now()->subDays(20 - $index),
    ]);
}

$basic->update([
    'life_time_earning' => round($completedOrderTotal, 2),
    'total_profit' => round($completedOrderTax, 2),
]);

console_note('Seeded igig marketplace dataset successfully.');
console_note('Talents: ' . Seller::query()->whereIn('email', array_column($talentSeed, 'email'))->count());
console_note('Clients: ' . User::query()->whereIn('email_address', array_column($clientSeed, 'email'))->count());
console_note('Services: ' . Service::query()->whereIn('seller_id', array_map(fn($row) => $row['model']->id, $talents))->count());
console_note('Orders: ' . ServiceOrder::query()->count());
console_note('Tickets: ' . SupportTicket::query()->count());
console_note('Transactions: ' . Transaction::query()->count());
console_note('Blog categories: ' . BlogCategory::query()->where('slug', 'like', SEED_PREFIX . '%')->count());
console_note('Blog posts: ' . PostInformation::query()->where('slug', 'like', SEED_PREFIX . '%')->count());
console_note('FAQs: ' . FAQ::query()->where('serial_number', '>=', 900)->count());
console_note('Talent password: ' . TALENT_PASSWORD);
console_note('Client password: ' . CLIENT_PASSWORD);
