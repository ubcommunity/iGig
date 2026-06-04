#!/usr/bin/env php
<?php

declare(strict_types=1);

use App\Models\BasicSettings\PageHeading;
use App\Models\CustomPage\Page;
use App\Models\CustomPage\PageContent;
use App\Models\Footer\QuickLink;
use App\Models\HomePage\AboutSection;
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

function upsert_custom_page(
    Language $language,
    string $title,
    string $slug,
    string $html,
    string $metaKeywords,
    string $metaDescription
): void {
    $content = PageContent::query()
        ->where('language_id', $language->id)
        ->where('slug', $slug)
        ->first();

    if (!$content) {
        $page = new Page();
        $page->status = 1;
        $page->save();

        $content = new PageContent();
        $content->language_id = $language->id;
        $content->page_id = $page->id;
    } else {
        $page = Page::query()->findOrFail($content->page_id);
        $page->status = 1;
        $page->save();
    }

    $content->title = $title;
    $content->slug = $slug;
    $content->content = $html;
    $content->meta_keywords = $metaKeywords;
    $content->meta_description = $metaDescription;
    $content->save();
}

$language = Language::query()->where('is_default', 1)->firstOrFail();

$pageHeading = PageHeading::query()->firstOrNew(['language_id' => $language->id]);
$pageHeading->about_us_page_title = 'About iGig';
$pageHeading->save();

$about = AboutSection::query()->firstOrNew(['language_id' => $language->id]);
$about->title = 'A practical marketplace for teams that need work done well';
$about->text = "iGig helps growing teams hire trusted African talent across design, web, marketing, content, data, and delivery support.\n\nThe platform is built for organisations that need clarity, speed, and dependable execution. Instead of chasing referrals across scattered channels, clients can compare service offers, review talent profiles, and manage briefs, files, messages, and invoices in one place.\n\nFor talent, iGig creates a sharper way to position services, win better-fit work, and build a repeatable pipeline around high-quality delivery.";
$about->button_name = 'Explore Talent';
$about->button_url = url('/talents');
$about->save();

$privacyHtml = <<<HTML
<h2>Privacy Policy</h2>
<p>iGig respects your privacy and handles personal information with care. This page explains what we collect, why we collect it, and how we use it when you browse the site, create an account, book services, or contact support.</p>

<h3>1. Information We Collect</h3>
<p>We may collect information you provide directly, including your name, email address, phone number, company details, profile details, billing information, uploaded files, messages, and support requests. We may also collect basic technical information such as IP address, browser type, device information, and pages visited.</p>

<h3>2. How We Use Information</h3>
<p>We use information to operate the marketplace, create and manage accounts, process orders, share project details between clients and talent, issue invoices, respond to support requests, improve performance, and protect the platform against abuse or fraud.</p>

<h3>3. Marketplace Communication</h3>
<p>When you place an order, request a quote, or message through the platform, the relevant details may be shared with the other party involved in that workflow so the work can be delivered properly. Administrators may also access this information when resolving disputes, support requests, payment reviews, or policy issues.</p>

<h3>4. Payments and Billing</h3>
<p>Payment details may be processed through third-party payment providers where applicable. iGig may store transaction records, invoice data, and payment status information needed for accounting, support, reconciliation, and reporting.</p>

<h3>5. Cookies and Analytics</h3>
<p>We may use cookies or similar technologies to keep you signed in, remember preferences, improve usability, and understand how visitors use the site. You can manage cookies through your browser settings, but some features may not work correctly if they are disabled.</p>

<h3>6. Data Retention</h3>
<p>We keep information for as long as it is reasonably needed to operate the platform, maintain records, resolve disputes, comply with legal obligations, and support security or fraud review processes.</p>

<h3>7. Security</h3>
<p>We take practical steps to protect user information, but no online platform can guarantee absolute security. Users should also protect their passwords, devices, and account access carefully.</p>

<h3>8. Your Choices</h3>
<p>You may update account details through the platform where available. If you need help with account data, support requests, or profile changes, contact the iGig team directly.</p>

<h3>9. Contact</h3>
<p>If you have questions about privacy or data handling on iGig, contact <a href="mailto:hello@igig.co.ke">hello@igig.co.ke</a>.</p>
HTML;

$termsHtml = <<<HTML
<h2>Terms of Use</h2>
<p>These terms govern how clients, talent, and visitors use iGig. By accessing or using the platform, you agree to follow these terms and any related policies that support marketplace operations.</p>

<h3>1. Marketplace Role</h3>
<p>iGig provides the platform infrastructure that allows clients and talent to discover each other, communicate, manage service briefs, and track delivery. The platform does not automatically guarantee results, fit, or outcomes for every project.</p>

<h3>2. Accounts and Accuracy</h3>
<p>Users are responsible for keeping account details accurate and for safeguarding login credentials. You must not impersonate another person, misrepresent your services, or provide false billing, identity, or project information.</p>

<h3>3. Services and Deliverables</h3>
<p>Talent are responsible for describing services clearly and delivering work according to the agreed scope. Clients are responsible for providing complete briefs, timely feedback, and the materials or approvals needed to complete work properly.</p>

<h3>4. Orders, Quotes, and Payments</h3>
<p>Orders, quotes, invoices, and payment workflows on iGig may involve platform fees, manual review, or third-party payment processing. A service is not fully confirmed until the relevant payment or approval step is complete.</p>

<h3>5. Messages, Files, and Conduct</h3>
<p>Project communication should stay inside the platform where possible so work history, files, delivery notes, and revisions remain clear. Users must not use iGig for abuse, fraud, unlawful activity, spam, harassment, or harmful content.</p>

<h3>6. Disputes and Support</h3>
<p>If a problem arises, users should first try to resolve it through the relevant order thread. iGig administrators may review messages, files, timestamps, and payment status when handling disputes, support requests, or policy violations.</p>

<h3>7. Intellectual Property</h3>
<p>Each party remains responsible for ensuring they have the right to upload, share, or use the materials involved in a project. Ownership of final deliverables should be governed by the agreed service scope, project communication, and any specific written terms between the parties.</p>

<h3>8. Suspension and Removal</h3>
<p>iGig may suspend, restrict, or remove accounts, listings, content, or transactions where necessary to protect the platform, enforce policy, resolve abuse, or comply with legal or operational requirements.</p>

<h3>9. Changes</h3>
<p>These terms may be updated from time to time as the platform evolves. Continued use of iGig after updates means you accept the current version of the terms.</p>

<h3>10. Contact</h3>
<p>If you need clarification on these terms, contact <a href="mailto:hello@igig.co.ke">hello@igig.co.ke</a>.</p>
HTML;

upsert_custom_page(
    $language,
    'Privacy Policy',
    'privacy-policy',
    $privacyHtml,
    'privacy policy,iGig privacy,data handling,marketplace privacy',
    'Read how iGig handles account, project, payment, and support data across the marketplace.'
);

upsert_custom_page(
    $language,
    'Terms of Use',
    'terms-of-use',
    $termsHtml,
    'terms of use,iGig terms,marketplace terms,service platform rules',
    'Review the terms that govern how clients and talent use iGig.'
);

QuickLink::query()->where('language_id', $language->id)->where('title', 'About Us')->update([
    'url' => url('/about'),
]);

QuickLink::query()->where('language_id', $language->id)->where('title', 'Privacy Policy')->update([
    'url' => url('/privacy-policy'),
]);

QuickLink::query()->where('language_id', $language->id)->where('title', 'Terms of use')->update([
    'url' => url('/terms-of-use'),
]);

note('iGig about/privacy/terms pages updated.');
