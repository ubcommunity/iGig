<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Controllers\Controller;
use App\Models\EmployerProfile;
use Illuminate\Http\Request;

class EmployerProfileController extends Controller
{
  public function index(Request $request)
  {
    $profiles = EmployerProfile::with('user')
      ->when($request->filled('info'), function ($query) use ($request) {
        $search = $request->input('info');
        $query->where(function ($profileQuery) use ($search) {
          $profileQuery->where('company_name', 'like', '%' . $search . '%')
            ->orWhere('industry', 'like', '%' . $search . '%')
            ->orWhere('contact_person', 'like', '%' . $search . '%')
            ->orWhereHas('user', function ($userQuery) use ($search) {
              $userQuery->where('username', 'like', '%' . $search . '%')
                ->orWhere('email_address', 'like', '%' . $search . '%');
            });
        });
      })
      ->when($request->filled('review_status'), function ($query) use ($request) {
        $query->where('review_status', $request->input('review_status'));
      })
      ->when($request->filled('employer_type'), function ($query) use ($request) {
        $query->where('employer_type', $request->input('employer_type'));
      })
      ->orderByDesc('updated_at')
      ->paginate(10);

    return view('backend.employer-profiles.index', compact('profiles'));
  }

  public function show($id)
  {
    $profile = EmployerProfile::with('user')->findOrFail($id);

    return view('backend.employer-profiles.show', compact('profile'));
  }

  public function updateStatus(Request $request, $id)
  {
    $request->validate([
      'review_status' => 'required|in:draft,reviewed,needs_update,hidden,approved',
    ]);

    $profile = EmployerProfile::findOrFail($id);
    $profile->review_status = $request->review_status;
    $profile->save();

    return redirect()->back()->with('success', 'Employer profile status updated successfully.');
  }
}
