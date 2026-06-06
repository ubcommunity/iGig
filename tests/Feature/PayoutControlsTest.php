<?php

namespace Tests\Feature;

use App\Models\Withdraw;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Withdrawal anti-fraud velocity controls: a seller may have only one pending
 * payout at a time and is capped on requests per rolling 24h.
 */
class PayoutControlsTest extends TestCase
{
    use DatabaseTransactions;

    private function makeWithdraw(int $sellerId, int $status): Withdraw
    {
        return Withdraw::create([
            'seller_id'      => $sellerId,
            'withdraw_id'    => Str::random(10),
            'method_id'      => 1,
            'amount'         => '100',
            'payable_amount' => 100,
            'total_charge'   => 0,
            'status'         => $status,
        ]);
    }

    public function test_seller_with_no_withdrawals_may_request(): void
    {
        $this->assertNull(Withdraw::blockReasonForSeller(random_int(900000, 999999)));
    }

    public function test_a_pending_withdrawal_blocks_a_new_request(): void
    {
        $sellerId = random_int(900000, 999999);
        $this->makeWithdraw($sellerId, 0); // pending

        $this->assertStringContainsString('pending', strtolower((string) Withdraw::blockReasonForSeller($sellerId)));
    }

    public function test_daily_request_cap_blocks_further_requests(): void
    {
        $sellerId = random_int(900000, 999999);
        for ($i = 0; $i < Withdraw::DAILY_REQUEST_LIMIT; $i++) {
            $this->makeWithdraw($sellerId, 1); // resolved, so the pending rule doesn't trigger first
        }

        $this->assertStringContainsString('daily', strtolower((string) Withdraw::blockReasonForSeller($sellerId)));
    }
}
