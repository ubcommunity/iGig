<?php

namespace App\Console\Commands;

use App\Http\Controllers\FrontEnd\PaymentGateway\CoopController;
use App\Models\PaymentGateway\CoopStkPayment;
use App\Services\Coop\CoopStkService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Safety net for the unreliable Co-op callback: poll the STK status enquiry for
 * pending payments and settle (or expire) them. Without this, a buyer who closes
 * the waiting page after paying would never have their order completed.
 */
class ReconcileCoopStk extends Command
{
    protected $signature = 'coop:reconcile-stk
        {--older-than=2 : Only reconcile payments at least this many minutes old}
        {--expire-after=30 : Mark still-unconfirmed payments failed after this many minutes}
        {--limit=200 : Maximum number of payments to process per run}';

    protected $description = 'Reconcile pending Co-op STK payments via the Co-op status enquiry endpoint.';

    public function handle(CoopStkService $coop): int
    {
        if (! config('coopbank.enabled') && ! config('coopbank.simulator')) {
            $this->info('Co-op Bank is disabled; nothing to reconcile.');

            return self::SUCCESS;
        }

        $olderThan = max(0, (int) $this->option('older-than'));
        $expireAfter = max(0, (int) $this->option('expire-after'));
        $limit = max(1, (int) $this->option('limit'));

        $payments = CoopStkPayment::where('status', 'pending')
            ->where('created_at', '<=', now()->subMinutes($olderThan))
            ->orderBy('id')
            ->limit($limit)
            ->get();

        $settled = $failed = $pending = 0;
        $controller = app(CoopController::class);

        foreach ($payments as $payment) {
            $reference = (string) ($payment->provider_reference ?: $payment->reference);

            try {
                $status = $coop->queryStatus($reference);
                $result = $coop->interpretStatus($status);
            } catch (\Throwable $e) {
                Log::warning('Co-op STK reconciliation query failed.', [
                    'payment_id' => $payment->id,
                    'reference' => $reference,
                    'message' => $e->getMessage(),
                ]);
                $pending++;
                continue;
            }

            if ($result['paid']) {
                $controller->settle($payment, $result);
                $settled++;
                continue;
            }

            if ($payment->created_at && $payment->created_at->lt(now()->subMinutes($expireAfter))) {
                $payment->update([
                    'status' => 'failed',
                    'error_payload' => $status ?: ['reason' => 'expired_without_confirmation'],
                ]);
                $failed++;
                continue;
            }

            $pending++;
        }

        $this->info("Co-op STK reconciliation: {$settled} settled, {$failed} expired/failed, {$pending} still pending.");

        return self::SUCCESS;
    }
}
