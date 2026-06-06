<?php

namespace Tests\Feature;

use App\Models\PaymentGateway\CoopStkPayment;
use App\Services\Coop\CoopStkService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Co-op provides no signature on the STK callback, so the callback body is not
 * trusted: settlement is confirmed server-to-server via the authenticated status
 * enquiry. A forged "paid" callback must therefore never settle a payment.
 */
class CoopCallbackTest extends TestCase
{
    use DatabaseTransactions;

    private function makePayment(string $secret): CoopStkPayment
    {
        return CoopStkPayment::create([
            'reference'       => 'REF' . Str::random(10),
            'phone'           => '+254700000000',
            'payment_for'     => 'invoice',
            'status'          => 'pending',
            'amount'          => 100,
            'callback_secret' => $secret,
        ]);
    }

    public function test_forged_callback_does_not_settle_without_bank_confirmation(): void
    {
        // Bank status enquiry says NOT paid, regardless of the posted body.
        $this->mock(CoopStkService::class, function ($m) {
            $m->shouldReceive('queryStatus')->andReturn(['Status' => 'pending']);
            $m->shouldReceive('interpretStatus')->andReturn(['paid' => false]);
        });

        $payment = $this->makePayment('sekret123');

        $this->postJson(route('payments.coop.callback', ['secret' => 'sekret123']), [
            'MessageReference' => $payment->reference,
            'Status'           => 'completed', // forged "paid" body
            'Amount'           => 100,
        ])->assertOk();

        $this->assertFalse($payment->fresh()->isSettled(), 'A forged callback must not settle the payment');
    }

    public function test_callback_with_wrong_secret_is_ignored(): void
    {
        $payment = $this->makePayment('real-secret');

        $this->postJson(route('payments.coop.callback', ['secret' => 'WRONG']), [
            'MessageReference' => $payment->reference,
            'Status'           => 'completed',
        ])->assertOk();

        $this->assertFalse($payment->fresh()->isSettled());
    }
}
