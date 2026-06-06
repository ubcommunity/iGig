<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Controllers\Controller;
use App\Models\JobSeekerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class JobSeekerProfileController extends Controller
{
  public function index(Request $request)
  {
    $profiles = JobSeekerProfile::with('user')
      ->when($request->filled('info'), function ($query) use ($request) {
        $search = $request->input('info');
        $query->where(function ($profileQuery) use ($search) {
          $profileQuery->where('headline', 'like', '%' . $search . '%')
            ->orWhere('skills', 'like', '%' . $search . '%')
            ->orWhere('location', 'like', '%' . $search . '%')
            ->orWhereHas('user', function ($userQuery) use ($search) {
              $userQuery->where('username', 'like', '%' . $search . '%')
                ->orWhere('email_address', 'like', '%' . $search . '%');
            });
        });
      })
      ->when($request->filled('review_status'), function ($query) use ($request) {
        $query->where('review_status', $request->input('review_status'));
      })
      ->when($request->filled('partner_consent'), function ($query) use ($request) {
        $query->where('partner_consent_granted', $request->input('partner_consent') == 'yes');
      })
      ->when($request->filled('min_completion'), function ($query) use ($request) {
        $query->where('completion_score', '>=', (int) $request->input('min_completion'));
      })
      ->orderByDesc('updated_at')
      ->paginate(10);

    return view('backend.job-seeker-profiles.index', compact('profiles'));
  }

  public function show($id)
  {
    $profile = JobSeekerProfile::with('user')->findOrFail($id);

    return view('backend.job-seeker-profiles.show', compact('profile'));
  }

  public function exportPartnerReady()
  {
    $profiles = JobSeekerProfile::with('user')
      ->where('partner_consent_granted', 1)
      ->whereIn('review_status', ['reviewed', 'partner_ready'])
      ->where('completion_score', '>=', 60)
      ->orderByDesc('updated_at')
      ->get();

    $rows = [[
      'username',
      'email',
      'headline',
      'location',
      'skills',
      'experience_level',
      'availability',
      'completion_score',
      'review_status',
      'partner_sync_status',
    ]];

    foreach ($profiles as $profile) {
      $rows[] = [
        $profile->user->username ?? '',
        $profile->user->email_address ?? '',
        $profile->headline,
        $profile->location,
        $profile->skills,
        $profile->experience_level,
        $profile->availability,
        $profile->completion_score,
        $profile->review_status,
        $profile->partner_sync_status,
      ];
    }

    $csv = '';
    foreach ($rows as $row) {
      $csv .= implode(',', array_map(function ($value) {
        return '"' . str_replace('"', '""', (string) $value) . '"';
      }, $row)) . "\n";
    }

    return Response::make($csv, 200, [
      'Content-Type' => 'text/csv',
      'Content-Disposition' => 'attachment; filename="partner-ready-job-seeker-profiles.csv"',
    ]);
  }

  public function downloadCv($id)
  {
    $profile = JobSeekerProfile::findOrFail($id);

    abort_if(empty($profile->cv_file), 404);

    $path = 'job-seeker-cvs/' . $profile->cv_file;
    abort_unless(Storage::disk('local')->exists($path), 404);

    return Storage::disk('local')->download($path);
  }

  public function updateStatus(Request $request, $id)
  {
    $request->validate([
      'review_status' => 'required|in:draft,reviewed,needs_update,hidden,partner_ready',
      'partner_sync_status' => 'nullable|in:not_ready,eligible,queued,synced,failed',
    ]);

    $profile = JobSeekerProfile::findOrFail($id);
    $profile->review_status = $request->review_status;
    $profile->visibility_status = $request->review_status === 'hidden' ? 'hidden' : 'private';

    if ($request->filled('partner_sync_status')) {
      $profile->partner_sync_status = $request->partner_sync_status;
    } elseif ($request->review_status === 'partner_ready') {
      $profile->partner_sync_status = 'eligible';
    }

    $profile->save();

    return redirect()->back()->with('success', 'Job seeker profile status updated successfully.');
  }
}
