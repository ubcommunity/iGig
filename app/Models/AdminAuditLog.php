<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Append-only record of state-changing admin actions (edits, approvals,
 * deletions). Written by the LogAdminActivity middleware; never updated.
 */
class AdminAuditLog extends Model
{
  public const UPDATED_AT = null;

  protected $guarded = [];

  protected $casts = [
    'created_at' => 'datetime',
  ];

  public function admin()
  {
    return $this->belongsTo(Admin::class, 'admin_id', 'id');
  }
}
