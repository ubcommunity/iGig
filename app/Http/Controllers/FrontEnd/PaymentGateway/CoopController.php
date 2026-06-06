<?php

namespace App\Http\Controllers\FrontEnd\PaymentGateway;

use App\Http\Controllers\Controller;
use App\Http\Controllers\FrontEnd\ClientService\OrderProcessController;
use App\Http\Controllers\FrontEnd\PayController;
use App\Models\ClientService\Service;
use App\Models\Invoice;
use App\Models\PaymentGateway\CoopStkPayment;
use App\Models\Seller;
use App\Services\Coop\CoopStkService;
use App\Services\Coop\PhoneNormalizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Co-operative Bank STK Push gateway (push-and-poll).
 *
 * Unlike the redirect gateways, Co-op pushes a prompt to the buyer's phone and
 * confirms asynchronously. We persist each attempt in coop_stk_payments, show a
 * waiting page that polls {status}, and settle the order/invoice exactly once
 * (via poll, callback, or the reconcile command — whichever confirms first).
 */
class CoopController extends Controller
{
    public function index(Request $request, $data, $paymentFor)
    {
        $currencyInfo = $this->getCurrencyInfo();

        if (strtoupper((string) $currencyInfo->base_currency_text) !== 'KES') {
            return redirect()->back()->with('error', 'Co-op Bank STK requires the base currency to be KES.')->withInput();
        }

        // Validate the M-Pesa/Co-op phone number.
        try {
            $phone = app(PhoneNormalizer::class)->normalize((string) $request->input('coop_phone', ''));
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Please enter a valid Kenyan phone number for Co-op payment.')->withInput();
        }

        // Idempotency: if this client already has an in-flight STK push, send
        // them back to its waiting page instead of firing a second prompt. Stops
        // a double-click / form resubmit from charging the buyer twice.
        $inflight = $this->findInflightPayment($request);
        if ($inflight) {
            return redirect()->route('payments.coop.wait', ['reference' => $inflight->reference]);
        }

        // Fields stored on the order/invoice once payment is confirmed.
        $data['currencyText'] = $currencyInfo->base_currency_text;
        $data['currencyTextPosition'] = $currencyInfo->base_currency_text_position;
        $data['currencySymbol'] = $currencyInfo->base_currency_symbol;
        $data['currencySymbolPosition'] = $currencyInfo->base_currency_symbol_position;
        $data['paymentMethod'] = 'Co-op Bank';
        $data['gatewayType'] = 'online';
        $data['paymentStatus'] = 'completed';
        $data['orderStatus'] = 'pending';

        $reference = strtoupper('IGIG-'.($paymentFor === 'service' ? 'S' : 'M').'-'.now()->format('ymdHis').'-'.Str::random(6));
        $callbackSecret = (string) (config('coopbank.callback_secret') ?: Str::random(40));
        $amount = (float) ($data['grandTotal'] ?? 0);

        // Build the settlement context (must be JSON-serializable).
        if ($paymentFor === 'service') {
            $context = $data;            // full order payload for storeData()
            $invoiceId = null;
        } else {
            /** @var Invoice $invoice */
            $invoice = $data['invoice'];
            $invoiceId = $invoice->id;
            $context = ['slug' => null]; // invoice settled via invoice_id
        }

        $payment = CoopStkPayment::create([
            'reference' => $reference,
            'payment_for' => $paymentFor === 'service' ? 'service' : 'invoice',
            'user_id' => optional(auth('web')->user())->id,
            'phone' => $phone,
            'amount' => $amount,
            'currency' => 'KES',
            'status' => 'initiated',
            'invoice_id' => $invoiceId,
            'callback_secret' => $callbackSecret,
            'context' => $context,
        ]);

        $callbackUrl = route('payments.coop.callback', ['secret' => $callbackSecret]);

        try {
            $result = app(CoopStkService::class)->initiate([
                'message_reference' => $reference,
                'phone' => $phone,
                'amount' => $amount,
                'callback_url' => $callbackUrl,
                'narration' => $paymentFor === 'service' ? 'iGig service order' : 'iGig membership',
                'currency' => 'KES',
            ]);
        } catch (\Throwable $e) {
            $payment->update(['status' => 'failed', 'error_payload' => ['message' => $e->getMessage()]]);

            return redirect()->back()->with('error', 'Co-op STK error: '.$e->getMessage())->withInput();
        }

        $payment->update([
            'provider_reference' => $result['message_reference'] ?: $reference,
            'status' => $result['accepted'] ? 'pending' : 'failed',
            'request_payload' => $result['request_payload'],
            'response_payload' => $result['response'],
            'error_payload' => $result['accepted'] ? null : $result['response'],
        ]);

        if (! $result['accepted']) {
            return redirect()->back()->with('error', 'Co-op STK push was not accepted: '.($result['message'] ?? 'unknown error'))->withInput();
        }

        // Bind this reference to the initiating session so only this client
        // (guest or logged-in) can view/poll it — prevents reference-based IDOR.
        $request->session()->push('coop_payment_refs', $reference);

        return redirect()->route('payments.coop.wait', ['reference' => $reference]);
    }

    /**
     * The most recent still-pending STK push attributable to this client
     * (authenticated user, or the session that initiated it for guests), within
     * a short window covering the live prompt. Null if none — including when we
     * cannot attribute any in-flight push to this client.
     */
    protected function findInflightPayment(Request $request): ?CoopStkPayment
    {
        $userId = optional(auth('web')->user())->id;
        $sessionRefs = array_values((array) $request->session()->get('coop_payment_refs', []));

        if (! $userId && empty($sessionRefs)) {
            return null;
        }

        return CoopStkPayment::query()
            ->whereIn('status', ['initiated', 'pending'])
            ->where('created_at', '>=', now()->subSeconds(120))
            ->where(function ($q) use ($userId, $sessionRefs) {
                $q->whereRaw('1 = 0');
                if ($userId) {
                    $q->orWhere('user_id', $userId);
                }
                if (! empty($sessionRefs)) {
                    $q->orWhereIn('reference', $sessionRefs);
                }
            })
            ->latest('id')
            ->first();
    }

    /**
     * A payment may only be viewed/polled by the session that initiated it
     * (covers guests) or by the authenticated user who owns it.
     */
    protected function authorizePaymentAccess(Request $request, CoopStkPayment $payment): void
    {
        $sessionRefs = (array) $request->session()->get('coop_payment_refs', []);
        $ownedBySession = in_array($payment->reference, $sessionRefs, true);
        $ownedByUser = $payment->user_id && (int) auth('web')->id() === (int) $payment->user_id;

        abort_unless($ownedBySession || $ownedByUser, 404);
    }

    /** Waiting page that polls {status}. */
    public function wait(Request $request, string $reference)
    {
        $payment = CoopStkPayment::where('reference', $reference)->firstOrFail();
        $this->authorizePaymentAccess($request, $payment);

        return view('frontend.payment.coop_wait', [
            'reference' => $reference,
            'phone' => $payment->phone,
            'amount' => $payment->amount,
            'statusUrl' => route('payments.coop.status', ['reference' => $reference]),
        ]);
    }

    /** AJAX poll endpoint. */
    public function status(Request $request, string $reference)
    {
        $payment = CoopStkPayment::where('reference', $reference)->first();
        if (! $payment) {
            return response()->json(['status' => 'failed', 'message' => 'Unknown payment reference.']);
        }
        $this->authorizePaymentAccess($request, $payment);

        if ($payment->isSettled()) {
            return response()->json(['status' => 'completed', 'redirect' => $this->redirectTarget($payment)]);
        }
        if ($payment->status === 'failed') {
            return response()->json(['status' => 'failed', 'redirect' => $this->cancelTarget($payment)]);
        }

        // Still pending: ask Co-op.
        try {
            $status = app(CoopStkService::class)->queryStatus(
                $payment->provider_reference ?: $payment->reference
            );
            $result = app(CoopStkService::class)->interpretStatus($status);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'pending']); // transient; keep polling
        }

        if ($result['paid']) {
            $this->settle($payment, $result);

            return response()->json(['status' => 'completed', 'redirect' => $this->redirectTarget($payment->fresh())]);
        }

        return response()->json(['status' => 'pending']);
    }

    /** Co-op server-to-server callback (best effort; the reconciler is the real safety net). */
    public function callback(Request $request, string $secret)
    {
        try {
            $payload = $request->json()->all() ?: $request->all();
            $reference = (string) ($payload['MessageReference'] ?? $payload['messageReference'] ?? '');
            $payment = CoopStkPayment::where('reference', $reference)->first();

            if (! $payment || ! hash_equals((string) $payment->callback_secret, (string) $secret)) {
                return response()->json(['status' => true]); // do not leak existence
            }

            if (! $payment->isSettled()) {
                // Co-op provides no signature on the callback and the URL secret can
                // leak (logs/referrer), so the posted body is NOT trusted to decide
                // payment. Re-confirm server-to-server via the authenticated status
                // enquiry before settling; a forged callback then cannot settle.
                $status = app(CoopStkService::class)->queryStatus(
                    $payment->provider_reference ?: $payment->reference
                );
                $result = app(CoopStkService::class)->interpretStatus($status);
                if ($result['paid']) {
                    $this->settle($payment, $result);
                }
            }
        } catch (\Throwable $e) {
            Log::error('Co-op callback failed: '.$e->getMessage());
        }

        return response()->json(['status' => true]);
    }

    /**
     * Idempotently complete the order/invoice. Safe to call from poll, callback,
     * or the reconcile command — only the first call does the work.
     */
    public function settle(CoopStkPayment $payment, array $result = null): void
    {
        if ($payment->isSettled()) {
            return;
        }

        $payment->forceFill([
            'status' => 'completed',
            'receipt_number' => $result['receipt'] ?? $payment->receipt_number,
            'amount_paid' => ($result['amount'] ?? null) ?: $payment->amount,
            'settled_at' => now(),
        ])->save();

        if ($payment->payment_for === 'service') {
            $this->settleServiceOrder($payment);
        } else {
            $this->settleInvoice($payment);
        }
    }

    private function settleServiceOrder(CoopStkPayment $payment): void
    {
        $arrData = (array) $payment->context;
        $orderProcess = new OrderProcessController();

        // Resolve seller + credit balance (grand_total - tax), mirroring the redirect gateways.
        $selected = Service::where('id', $arrData['serviceId'])->select('seller_id')->first();
        if ($selected && $selected->seller_id != 0) {
            $arrData['seller_id'] = $selected->seller_id;
            $seller = Seller::find($selected->seller_id);
            if ($seller) {
                $pre_balance = $seller->amount;
                $after_balance = $seller->amount + ($arrData['grandTotal'] - $arrData['tax']);
                $seller->amount = $after_balance;
                $seller->save();
            } else {
                $pre_balance = $after_balance = null;
            }
        } else {
            $arrData['seller_id'] = null;
            $pre_balance = $after_balance = null;
        }

        $orderInfo = $orderProcess->storeData($arrData);

        $transaction_data = [
            'order_id' => $orderInfo->id,
            'transcation_type' => 1,
            'user_id' => $orderInfo->user_id,
            'seller_id' => $orderInfo->seller_id,
            'payment_status' => $orderInfo->payment_status,
            'payment_method' => $orderInfo->payment_method,
            'grand_total' => $orderInfo->grand_total,
            'tax' => $orderInfo->tax,
            'pre_balance' => $pre_balance,
            'after_balance' => $after_balance,
            'gateway_type' => $orderInfo->gateway_type,
            'currency_symbol' => $orderInfo->currency_symbol,
            'currency_symbol_position' => $orderInfo->currency_symbol_position,
        ];
        storeTransaction($transaction_data);
        storeEarnings([
            'life_time_earning' => $orderInfo->grand_total,
            'total_profit' => is_null($orderInfo->seller_id) ? $orderInfo->grand_total : $orderInfo->tax,
        ]);

        $payment->update(['order_id' => $orderInfo->id]);

        // Invoice PDF + email are secondary — never fail a confirmed payment over them.
        try {
            $invoice = $orderProcess->generateInvoice($orderInfo);
            $orderInfo->update(['invoice' => $invoice]);
            $orderProcess->prepareMail($orderInfo);
        } catch (\Throwable $e) {
            Log::warning('Co-op order settled but invoice/mail failed: '.$e->getMessage(), ['order_id' => $orderInfo->id]);
        }
    }

    private function settleInvoice(CoopStkPayment $payment): void
    {
        $invoice = Invoice::find($payment->invoice_id);
        if (! $invoice || $invoice->payment_status === 'paid') {
            return;
        }

        $invoice->update([
            'payment_status' => 'paid',
            'payment_method' => 'Co-op Bank',
            'gateway_type' => 'online',
        ]);

        $pay = new PayController();
        $pay->generateInvoice($invoice);
        $pay->prepareMail($invoice);
    }

    private function redirectTarget(CoopStkPayment $payment): string
    {
        if ($payment->payment_for === 'service') {
            $slug = (string) (($payment->context['slug'] ?? '') ?: '');

            return route('service.place_order.complete', ['slug' => $slug, 'via' => 'online']);
        }

        return route('pay.complete', ['via' => 'online']);
    }

    private function cancelTarget(CoopStkPayment $payment): string
    {
        if ($payment->payment_for === 'service') {
            $slug = (string) (($payment->context['slug'] ?? '') ?: '');

            return route('service.place_order.cancel', ['slug' => $slug]);
        }

        return route('pay.cancel');
    }
}
