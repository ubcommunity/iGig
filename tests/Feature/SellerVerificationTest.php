<?php

namespace Tests\Feature;

use App\Models\Seller;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Seller identity verification: documents are PII (stored privately), submission
 * sets a review state, and the verified flag drives the public trust badge.
 */
class SellerVerificationTest extends TestCase
{
    use DatabaseTransactions;

    private function makeSeller(): Seller
    {
        $token = Str::random(8);

        return Seller::create([
            'username'          => 'slr_' . $token,
            'email'             => 'slr_' . $token . '@example.com',
            'password'          => Hash::make('secret-password'),
            'status'            => 1,
            'email_verified_at' => now(),
        ]);
    }

    public function test_seller_verification_document_is_stored_privately_and_marked_pending(): void
    {
        Storage::fake('local');
        $seller = $this->makeSeller();

        $this->actingAs($seller, 'seller')
            ->post(route('seller.verification.submit'), [
                'verification_id_type'  => 'national_id',
                'verification_document' => UploadedFile::fake()->create('id.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $seller->refresh();
        $this->assertSame('pending', $seller->verification_status);
        $this->assertNotEmpty($seller->verification_document);
        Storage::disk('local')->assertExists('seller-verifications/' . $seller->verification_document);
    }

    public function test_is_verified_reflects_status(): void
    {
        $seller = new Seller();

        $seller->verification_status = 'verified';
        $this->assertTrue($seller->isVerified());

        $seller->verification_status = 'pending';
        $this->assertFalse($seller->isVerified());
    }

    public function test_guests_cannot_reach_verification_surfaces(): void
    {
        $this->get(route('seller.verification'))->assertRedirect();
        $this->get(route('admin.seller_verifications.index'))->assertRedirect();
        $this->get(route('admin.seller_verifications.document', ['id' => 1]))->assertRedirect();
    }
}
