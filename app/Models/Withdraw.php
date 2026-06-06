<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdraw extends Model
{
    use HasFactory;

    /** Max withdrawal requests a seller may make in a rolling 24h window. */
    public const DAILY_REQUEST_LIMIT = 3;

    /**
     * Anti-fraud gate for new withdrawal requests. Returns a human-readable
     * reason to block the request, or null if the seller may request a payout.
     * Limits a seller to one pending payout at a time and caps daily requests.
     */
    public static function blockReasonForSeller($sellerId): ?string
    {
        if (self::where('seller_id', $sellerId)->where('status', 0)->exists()) {
            return 'You already have a pending withdrawal request. Please wait until it is processed.';
        }

        if (self::where('seller_id', $sellerId)->where('created_at', '>=', now()->subDay())->count() >= self::DAILY_REQUEST_LIMIT) {
            return 'You have reached the daily withdrawal request limit. Please try again later.';
        }

        return null;
    }

    protected $fillable = [
        'seller_id',
        'withdraw_id',
        'method_id',
        'amount',
        'payable_amount',
        'total_charge',
        'additional_reference',
        'feilds',
        'status',
    ];
    public function method()
    {
        return $this->belongsTo(WithdrawPaymentMethod::class, 'method_id', 'id');
    }
    public function seller()
    {
        return $this->belongsTo(Seller::class, 'seller_id', 'id');
    }
}
