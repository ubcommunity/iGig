<?php

namespace App\Services\Coop;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Co-operative Bank STK Push (POST {stk_push_url} -> /FT/stk/1.0.0) and status
 * enquiry (POST {stk_status_url} -> /Enquiry/STK/1.0.0/).
 *
 * MessageCode === "0" means accepted (initiate) / paid (status enquiry).
 */
class CoopStkService
{
    public function __construct(
        private readonly CoopAuthService $authService,
        private readonly PhoneNormalizer $phoneNormalizer
    ) {
    }

    /**
     * Initiate an STK push.
     *
     * @param  array  $params  {message_reference, phone, amount, callback_url, narration?, user_id?, operator_code?, currency?}
     */
    public function initiate(array $params): array
    {
        $reference = (string) ($params['message_reference'] ?? '');
        $callbackUrl = trim((string) ($params['callback_url'] ?? ''));
        $amount = max(1, (int) round((float) ($params['amount'] ?? 0)));

        if ($reference === '') {
            throw new RuntimeException('Co-op STK message reference is required.');
        }
        if ($callbackUrl === '') {
            throw new RuntimeException('Co-op STK callback URL is not configured.');
        }

        $userId = trim((string) ($params['user_id'] ?? config('coopbank.user_id')));
        $operatorCode = trim((string) ($params['operator_code'] ?? config('coopbank.operator_code') ?? $userId));
        $currency = strtoupper(trim((string) ($params['currency'] ?? config('coopbank.transaction_currency', 'KES'))));

        if ($userId === '' || $operatorCode === '') {
            throw new RuntimeException('Co-op Bank merchant identifiers (UserId/OperatorCode) are not configured.');
        }

        $normalizedPhone = $this->phoneNormalizer->normalize((string) ($params['phone'] ?? ''));
        $narration = $this->truncate(trim((string) ($params['narration'] ?? 'Payment')) ?: 'Payment', 50);

        $payload = [
            'MessageReference' => $reference,
            'CallBackUrl' => $callbackUrl,
            'UserId' => $userId,
            'OperatorCode' => $operatorCode,
            'TransactionCurrency' => $currency,
            'MobileNumber' => $normalizedPhone,
            'Narration' => $narration,
            'Amount' => $amount,
            'MessageDateTime' => now()->utc()->format('Y-m-d\TH:i:s.v\Z'),
            'OtherDetails' => array_values((array) ($params['other_details'] ?? [])),
        ];

        if (config('coopbank.simulator', false)) {
            return [
                'accepted' => true,
                'message_code' => '0',
                'message' => 'Simulator accepted',
                'message_reference' => $reference,
                'normalized_phone' => $normalizedPhone,
                'request_payload' => $payload,
                'response' => ['MessageCode' => '0', 'MessageDescription' => 'Simulator accepted', 'MessageReference' => $reference],
            ];
        }

        $response = Http::acceptJson()
            ->timeout((int) config('coopbank.timeout', 45))
            ->withToken($this->authService->getAccessToken())
            ->post((string) config('coopbank.stk_push_url'), $payload);

        $body = $response->json() ?: [];
        $messageCode = (string) ($body['MessageCode'] ?? '');
        $message = $body['MessageDescription'] ?? $body['message'] ?? null;
        $accepted = $response->successful() && $messageCode === '0';

        if (! $accepted) {
            Log::warning('Co-op STK push was not accepted.', [
                'gateway' => 'coop',
                'endpoint' => config('coopbank.stk_push_url'),
                'status_code' => $response->status(),
                'message_code' => $messageCode,
                'message' => $message,
                'message_reference' => $reference,
            ]);
            if (! $response->successful()) {
                $body['http_status'] = $response->status();
            }
        }

        return [
            'accepted' => $accepted,
            'message_code' => $messageCode,
            'message' => $message,
            'message_reference' => (string) ($body['MessageReference'] ?? $reference),
            'normalized_phone' => $normalizedPhone,
            'request_payload' => $payload,
            'response' => $body,
        ];
    }

    /**
     * Query the status of a previously initiated STK push.
     * POST {stk_status_url} -> /Enquiry/STK/1.0.0/ with {MessageReference, UserId}.
     */
    public function queryStatus(string $messageReference, ?string $userId = null): array
    {
        if (config('coopbank.simulator', false)) {
            // In simulator mode, treat the push as paid so the poll loop can complete.
            return [
                'MessageCode' => '0',
                'MessageDescription' => 'Simulator paid',
                'MessageReference' => $messageReference,
                'ReceiptNumber' => 'SIM'.strtoupper(Str::random(8)),
            ];
        }

        $userId = trim((string) ($userId ?? config('coopbank.user_id')));

        $response = Http::acceptJson()
            ->timeout((int) config('coopbank.timeout', 45))
            ->withToken($this->authService->getAccessToken())
            ->post((string) config('coopbank.stk_status_url'), [
                'MessageReference' => $messageReference,
                'UserId' => $userId,
            ]);

        return $response->json() ?: [];
    }

    /**
     * Interpret a status-enquiry body into a normalized result.
     *
     * @return array{paid: bool, message_code: string, receipt: ?string, amount: ?float, raw: array}
     */
    public function interpretStatus(array $status): array
    {
        $messageCode = (string) ($status['MessageCode'] ?? '');
        $paid = $messageCode === '0';
        $receipt = $status['ReceiptNumber'] ?? $status['MpesaReceiptNumber'] ?? $status['TransactionReceipt'] ?? null;
        $amount = isset($status['TransactionAmount']) || isset($status['Amount'])
            ? (float) ($status['TransactionAmount'] ?? $status['Amount'])
            : null;

        return [
            'paid' => $paid,
            'message_code' => $messageCode,
            'receipt' => $receipt,
            'amount' => $amount,
            'raw' => $status,
        ];
    }

    private function truncate(string $value, int $length): string
    {
        return Str::length($value) <= $length ? $value : Str::substr($value, 0, $length);
    }
}
