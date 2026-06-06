<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellerUserLink extends Model
{
  use HasFactory;

  protected $guarded = [];

  protected $casts = [
    'auto_provisioned_at' => 'datetime',
  ];

  public function user()
  {
    return $this->belongsTo(User::class);
  }

  public function seller()
  {
    return $this->belongsTo(Seller::class);
  }
}
