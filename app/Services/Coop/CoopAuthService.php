<?php

namespace App\Services\Coop;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Co-operative Bank OAuth2 client-credentials token issuer.
 *
 * POST {token_url} with HTTP Basic auth (consumer_key:consumer_secret) and a
 * form body of grant_type=client_credentials. Tokens are short lived, so they
 * are cached until shortly before expiry.
 */
class CoopAuthService
{
    public function getAccessToken(): string
    {
        $consumerKey = trim((string) config('coopbank.consumer_key'));
        $cacheKey = 'coopbank_token_'.(config('coopbank.environment') ?? 'sandbox').'_'.sha1($consumerKey);

        $cached = Cache::get($cacheKey);
        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        return $this->issueToken($cacheKey);
    }

    private function issueToken(string $cacheKey): string
    {
        $response = $this->requestToken();
        $token = (string) data_get($response, 'access_token', '');
        $expiresIn = (int) data_get($response, 'expires_in', 3600);

        if ($token === '') {
            throw new RuntimeException('Unable to retrieve Co-op Bank access token.');
        }

        Cache::put($cacheKey, $token, now()->addSeconds(max(60, $expiresIn - 60)));

        return $token;
    }

    private function requestToken(): array
    {
        $tokenUrl = trim((string) config('coopbank.token_url'));
        $consumerKey = trim((string) config('coopbank.consumer_key'));
        $consumerSecret = trim((string) config('coopbank.consumer_secret'));

        if ($tokenUrl === '' || $consumerKey === '' || $consumerSecret === '') {
            throw new RuntimeException('Missing Co-op Bank OAuth credentials.');
        }

        $response = Http::asForm()
            ->timeout((int) config('coopbank.timeout', 45))
            ->withOptions(['verify' => (bool) config('coopbank.token_verify_ssl', true)])
            ->withBasicAuth($consumerKey, $consumerSecret)
            ->post($tokenUrl, ['grant_type' => 'client_credentials']);

        if ($response->failed()) {
            $body = $response->json();
            $message = is_array($body)
                ? (data_get($body, 'error_description') ?: data_get($body, 'error') ?: data_get($body, 'message'))
                : null;

            Log::warning('Co-op Bank authentication request failed.', [
                'gateway' => 'coop',
                'environment' => config('coopbank.environment'),
                'endpoint' => $tokenUrl,
                'status_code' => $response->status(),
                'message' => $message ?: 'Co-op token request failed.',
                'body_excerpt' => Str::limit($response->body(), 220),
            ]);

            throw new RuntimeException($message ?: 'Unable to generate Co-op Bank access token.');
        }

        return $response->json() ?: [];
    }
}
