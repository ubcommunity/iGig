<?php

namespace Tests\Feature;

use App\Models\ClientService\ServiceOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Buyers can raise a dispute on their own order with a reason (so admins can
 * resolve it fairly). Disputes are scoped to the order's buyer.
 */
class DisputeFlowTest extends TestCase
{
    use DatabaseTransactions;

    private function makeUser(): User
    {
        $token = Str::random(8);

        return User::create([
            'first_name'    => 'Test',
            'last_name'     => 'User',
            'username'      => 'dsp_' . $token,
            'email_address' => 'dsp_' . $token . '@example.com',
            'phone_number'  => '+254700000000',
            'password'      => Hash::make('secret-password'),
            'status'        => 1,
        ]);
    }

    private function makeOrder(int $userId): ServiceOrder
    {
        return ServiceOrder::create([
            'user_id'       => $userId,
            'seller_id'     => 0,
            'order_number'  => 'ORD' . Str::random(10),
            'name'          => 'Buyer',
            'email_address' => 'buyer@example.com',
            'service_id'    => 1,
            'raise_status'  => 0,
        ]);
    }

    public function test_buyer_can_raise_a_dispute_with_a_reason(): void
    {
        $buyer = $this->makeUser();
        $order = $this->makeOrder($buyer->id);

        $this->actingAs($buyer, 'web')
            ->post(route('user.service_order.raise_dispute', ['id' => $order->id]), [
                'dispute_reason' => 'The delivered work does not match the brief.',
            ])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame(1, (int) $order->raise_status);
        $this->assertSame('The delivered work does not match the brief.', $order->dispute_reason);
    }

    public function test_dispute_requires_a_reason(): void
    {
        $buyer = $this->makeUser();
        $order = $this->makeOrder($buyer->id);

        $this->actingAs($buyer, 'web')
            ->post(route('user.service_order.raise_dispute', ['id' => $order->id]), [])
            ->assertSessionHasErrors('dispute_reason');

        $this->assertSame(0, (int) $order->fresh()->raise_status);
    }

    public function test_user_cannot_raise_a_dispute_on_another_users_order(): void
    {
        $buyer = $this->makeUser();
        $other = $this->makeUser();
        $order = $this->makeOrder($buyer->id);

        $this->actingAs($other, 'web')
            ->post(route('user.service_order.raise_dispute', ['id' => $order->id]), [
                'dispute_reason' => 'not my order',
            ])
            ->assertNotFound();
    }
}
