<?php

namespace Tests\Feature;

use App\Models\ClientService\ServiceOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Service-order invoices are private financial documents stored off the public
 * web root. They must be downloadable only by the order's buyer, its seller, or
 * an admin — never by an arbitrary user or guest.
 */
class InvoiceAccessTest extends TestCase
{
    use DatabaseTransactions;

    private function makeUser(): User
    {
        $token = Str::random(8);

        return User::create([
            'first_name'    => 'Test',
            'last_name'     => 'User',
            'username'      => 'inv_' . $token,
            'email_address' => 'inv_' . $token . '@example.com',
            'phone_number'  => '+254700000000',
            'password'      => Hash::make('secret-password'),
            'status'        => 1,
        ]);
    }

    private function makeOrder(int $userId, string $invoice = 'inv.pdf'): ServiceOrder
    {
        return ServiceOrder::create([
            'user_id'       => $userId,
            'seller_id'     => 0,
            'order_number'  => 'ORD' . Str::random(10),
            'name'          => 'Buyer',
            'email_address' => 'buyer@example.com',
            'service_id'    => 1,
            'invoice'       => $invoice,
        ]);
    }

    public function test_buyer_can_download_their_own_invoice(): void
    {
        Storage::fake('local');
        $buyer = $this->makeUser();
        $order = $this->makeOrder($buyer->id);
        Storage::disk('local')->put('invoices/service/' . $order->invoice, '%PDF-1.4 test');

        $this->actingAs($buyer, 'web')
            ->get(route('user.service_order.invoice', ['id' => $order->id]))
            ->assertOk();
    }

    public function test_other_user_cannot_download_an_invoice(): void
    {
        $buyer = $this->makeUser();
        $other = $this->makeUser();
        $order = $this->makeOrder($buyer->id);

        $this->actingAs($other, 'web')
            ->get(route('user.service_order.invoice', ['id' => $order->id]))
            ->assertNotFound();
    }

    public function test_guests_cannot_download_invoices_on_any_guard(): void
    {
        $order = $this->makeOrder($this->makeUser()->id);

        $this->get(route('user.service_order.invoice', ['id' => $order->id]))->assertRedirect();
        $this->get(route('seller.service_order.invoice', ['id' => $order->id]))->assertRedirect();
        $this->get(route('admin.service_order.invoice', ['id' => $order->id]))->assertRedirect();
    }
}
