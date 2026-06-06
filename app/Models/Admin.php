<?php

namespace App\Models;

use App\Models\ClientService\ServiceOrderMessage;
use App\Models\RolePermission;
use App\Models\SupportTicket;
use App\Models\TicketConversation;
use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model implements AuthenticatableContract
{
  use HasFactory, Authenticatable;

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'role_id',
    'first_name',
    'last_name',
    'image',
    'username',
    'email',
    'password',
    'status',
    'two_factor_secret',
    'two_factor_recovery_codes',
    'two_factor_confirmed_at',
  ];

  /**
   * The attributes that should be hidden for arrays.
   *
   * @var array
   */
  protected $hidden = ['password', 'two_factor_secret', 'two_factor_recovery_codes'];

  /**
   * Secret + recovery codes are encrypted at rest via Laravel's encrypted casts.
   *
   * @var array
   */
  protected $casts = [
    'two_factor_secret' => 'encrypted',
    'two_factor_recovery_codes' => 'encrypted:array',
    'two_factor_confirmed_at' => 'datetime',
  ];

  /** Whether this admin has completed two-factor enrolment. */
  public function hasTwoFactorEnabled(): bool
  {
    return !is_null($this->two_factor_confirmed_at) && !empty($this->two_factor_secret);
  }

  public function role()
  {
    return $this->belongsTo(RolePermission::class, 'role_id', 'id');
  }

  public function message()
  {
    return $this->hasMany(ServiceOrderMessage::class, 'person_id', 'id');
  }

  public function ticket()
  {
    return $this->hasMany(SupportTicket::class, 'admin_id', 'id');
  }

  public function ticketConversation()
  {
    return $this->hasMany(TicketConversation::class, 'person_id', 'id');
  }
}
