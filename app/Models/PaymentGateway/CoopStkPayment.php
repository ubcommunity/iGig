<?php

namespace App\Models\PaymentGateway;

use Illuminate\Database\Eloquent\Model;

class CoopStkPayment extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'context' => 'array',
        'request_payload' => 'array',
        'response_payload' => 'array',
        'error_payload' => 'array',
        'settled_at' => 'datetime',
        'amount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
    ];

    public function isSettled(): bool
    {
        return ! is_null($this->settled_at) || $this->status === 'completed';
    }
}
