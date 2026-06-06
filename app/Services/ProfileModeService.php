<?php

namespace App\Services;

use App\Models\EmployerProfile;
use App\Models\JobSeekerProfile;
use App\Models\Language;
use App\Models\Seller;
use App\Models\SellerInfo;
use App\Models\SellerUserLink;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProfileModeService
{
  public const JOB_SEEKER = 'job_seeker';
  public const GIG_FREELANCER = 'gig_freelancer';
  public const EMPLOYER = 'employer';

  public static function normalizeModes($mode)
  {
    if (is_array($mode)) {
      $modes = $mode;
    } elseif ($mode === 'both') {
      $modes = [self::JOB_SEEKER, self::GIG_FREELANCER];
    } elseif ($mode === self::GIG_FREELANCER) {
      $modes = [self::GIG_FREELANCER];
    } elseif ($mode === self::EMPLOYER) {
      $modes = [self::EMPLOYER];
    } else {
      $modes = [self::JOB_SEEKER];
    }

    return array_values(array_unique(array_intersect($modes, [
      self::JOB_SEEKER,
      self::GIG_FREELANCER,
      self::EMPLOYER,
    ])));
  }

  public function enableModes(User $user, $mode, $password = null)
  {
    $existingModes = $user->profile_modes ?: [];
    $modes = array_values(array_unique(array_merge(
      $existingModes,
      self::normalizeModes($mode)
    )));

    $user->profile_modes = $modes;
    $user->active_profile_mode = $user->active_profile_mode ?: $modes[0];
    $user->save();

    if (in_array(self::JOB_SEEKER, $modes)) {
      $this->ensureJobSeekerProfile($user);
    }

    if (in_array(self::EMPLOYER, $modes)) {
      $this->ensureEmployerProfile($user);
    }

    if (in_array(self::GIG_FREELANCER, $modes)) {
      $this->ensureSellerProfile($user, $password);
    }

    return $user->fresh();
  }

  public function ensureJobSeekerProfile(User $user)
  {
    return JobSeekerProfile::firstOrCreate(
      ['user_id' => $user->id],
      ['visibility_status' => 'private', 'review_status' => 'draft']
    );
  }

  public function ensureEmployerProfile(User $user, array $data = [])
  {
    return EmployerProfile::updateOrCreate(
      ['user_id' => $user->id],
      array_merge([
        'company_name' => $data['company_name'] ?? ($user->username ?: 'Company'),
        'notification_email' => $data['notification_email'] ?? $user->email_address,
        'country_code' => $data['country_code'] ?? 'Kenya (+254)',
        'company_phone' => $data['company_phone'] ?? $user->phone_number,
      ], $data)
    );
  }

  public function ensureSellerProfile(User $user, $password = null)
  {
    $existing = SellerUserLink::where('user_id', $user->id)->with('seller')->first();
    if ($existing && $existing->seller) {
      $existing->seller->update([
        'email_verified_at' => $user->email_verified_at,
        'status' => $user->status,
        'phone' => $existing->seller->phone ?: $user->phone_number,
      ]);

      return $existing->seller;
    }

    $seller = Seller::create([
      'email' => $user->email_address,
      'recipient_mail' => $user->email_address,
      'phone' => $user->phone_number,
      'username' => $this->uniqueSellerUsername($user),
      'password' => $user->password ?: Hash::make($password ?: Str::random(24)),
      'status' => $user->status,
      'email_verified_at' => $user->email_verified_at,
    ]);

    SellerUserLink::create([
      'user_id' => $user->id,
      'seller_id' => $seller->id,
      'status' => 'active',
      'auto_provisioned_at' => now(),
    ]);

    $name = trim(($user->first_name ?: '') . ' ' . ($user->last_name ?: ''));
    $name = $name ?: $user->username;

    foreach (Language::get() as $language) {
      SellerInfo::firstOrCreate(
        ['seller_id' => $seller->id, 'language_id' => $language->id],
        ['name' => $name]
      );
    }

    return $seller;
  }

  protected function uniqueSellerUsername(User $user)
  {
    $base = Str::slug($user->username ?: Str::before($user->email_address, '@'), '_');
    $base = $base ?: 'talent_' . $user->id;
    $username = $base;
    $counter = 1;

    while (Seller::where('username', $username)->exists()) {
      $username = $base . '_' . $counter;
      $counter++;
    }

    return $username;
  }
}
