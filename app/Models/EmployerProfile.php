<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployerProfile extends Model
{
  use HasFactory;

  protected $guarded = [];

  protected $casts = [
    'hr_articles_opt_in' => 'boolean',
  ];

  public function user()
  {
    return $this->belongsTo(User::class);
  }
}
