<?php

namespace Tests\Feature;

use App\Models\PaymentGateway\CoopStkPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Co-op STK payments are addressed by a {reference}. The wait/status routes are
 * public (guest checkout + polling), so access must be bound to the initiating
 * session or the owning user — never pollable by an arbitrary reference.
 */
class CoopPaymentAccessTest extends TestCase
{
    use DatabaseTransactions;

    private function makeUser(): User
    {
        $token = Str::random(8);

        return User::create([
            'first_name'    => 'Test',
            'last_name'     => 'User',
            'username'      => 'coop_' . $token,
            'email_address' => 'coop_' . $token . '@example.com',
            'phone_number'  => '+254700000000',
            'password'      => Hash::make('secret-password'),
            'status'        => 1,
        ]);
    }

    /** payment_for=invoice + status=failed → status() returns early (no network). */
    private function makePayment(?int $userId): CoopStkPayment
    {
        return CoopStkPayment::create([
            'reference'   => 'TEST' . Str::random(12),
            'phone'       => '+254700000000',
            'user_id'     => $userId,
            'payment_for' => 'invoice',
            'status'      => 'failed',
            'amount'      => 100,
        ]);
    }

    public function test_other_user_cannot_poll_someone_elses_payment(): void
    {
        $owner = $this->makeUser();
        $other = $this->makeUser();
        $payment = $this->makePayment($owner->id);

        $this->actingAs($other, 'web')
            ->get(route('payments.coop.status', ['reference' => $payment->reference]))
            ->assertNotFound();
    }

    public function test_guest_cannot_view_or_poll_a_payment(): void
    {
        $payment = $this->makePayment(null);

        $this->get(route('payments.coop.status', ['reference' => $payment->reference]))->assertNotFound();
        $this->get(route('payments.coop.wait', ['reference' => $payment->reference]))->assertNotFound();
    }

    public function test_owner_can_poll_their_own_payment(): void
    {
        $owner = $this->makeUser();
        $payment = $this->makePayment($owner->id);

        $this->actingAs($owner, 'web')
            ->get(route('payments.coop.status', ['reference' => $payment->reference]))
            ->assertOk();
    }
}
