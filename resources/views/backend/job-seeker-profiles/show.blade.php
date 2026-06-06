@extends('backend.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">{{ __('Job Seeker Profile Details') }}</h4>
    <ul class="breadcrumbs">
      <li class="nav-home">
        <a href="{{ route('admin.dashboard') }}"><i class="flaticon-home"></i></a>
      </li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="{{ route('admin.job_seeker_profiles.index') }}">{{ __('Job Seeker Profiles') }}</a></li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="#">{{ __('Details') }}</a></li>
    </ul>
    <a href="{{ route('admin.job_seeker_profiles.index') }}" class="btn btn-primary ml-auto">{{ __('Back') }}</a>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <div class="card">
        <div class="card-header">
          <div class="card-title">{{ $profile->headline ?: __('Resume Profile') }}</div>
        </div>
        <div class="card-body">
          @foreach ([
            __('Candidate') => ($profile->user->username ?? '-') . ' / ' . ($profile->user->email_address ?? '-'),
            __('Summary') => $profile->summary,
            __('Desired Job Functions') => $profile->desired_job_functions,
            __('Industries') => $profile->industries,
            __('Skills') => $profile->skills,
            __('Experience Level') => $profile->experience_level,
            __('Availability') => $profile->availability,
            __('Salary Expectation') => $profile->salary_expectation,
            __('Location') => $profile->location,
            __('Open to Relocation') => $profile->relocation_willingness ? __('Yes') : __('No'),
            __('Work History') => $profile->work_history,
            __('Education') => $profile->education,
            __('Certifications') => $profile->certifications,
            __('Portfolio Links') => $profile->portfolio_links,
          ] as $label => $value)
            <div class="row mb-3">
              <div class="col-lg-3"><strong>{{ $label . ':' }}</strong></div>
              <div class="col-lg-9">{!! nl2br(e($value ?: '-')) !!}</div>
            </div>
          @endforeach

          <div class="row mb-3">
            <div class="col-lg-3"><strong>{{ __('CV') . ':' }}</strong></div>
            <div class="col-lg-9">
              @if ($profile->cv_file)
                <a href="{{ route('admin.job_seeker_profiles.cv', ['id' => $profile->id]) }}" target="_blank">{{ __('View CV') }}</a>
              @else
                -
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card">
        <div class="card-header">
          <div class="card-title">{{ __('Review Controls') }}</div>
        </div>
        <div class="card-body">
          <ul class="list-unstyled">
            <li class="mb-2"><strong>{{ __('Completion') }}:</strong> {{ $profile->completion_score }}%</li>
            <li class="mb-2"><strong>{{ __('Visibility') }}:</strong> {{ ucwords($profile->visibility_status) }}</li>
            <li class="mb-2"><strong>{{ __('Partner Consent') }}:</strong> {{ $profile->partner_consent_granted ? __('Granted') : __('Not Granted') }}</li>
            <li class="mb-2"><strong>{{ __('External Ref') }}:</strong> {{ $profile->partner_external_reference ?: '-' }}</li>
          </ul>

          <form action="{{ route('admin.job_seeker_profiles.update_status', ['id' => $profile->id]) }}" method="POST">
            @csrf
            <div class="form-group">
              <label>{{ __('Review Status') }}</label>
              <select name="review_status" class="form-control">
                @foreach (['draft', 'reviewed', 'needs_update', 'hidden', 'partner_ready'] as $status)
                  <option value="{{ $status }}" @selected($profile->review_status === $status)>
                    {{ ucwords(str_replace('_', ' ', $status)) }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label>{{ __('Partner Sync Status') }}</label>
              <select name="partner_sync_status" class="form-control">
                @foreach (['not_ready', 'eligible', 'queued', 'synced', 'failed'] as $status)
                  <option value="{{ $status }}" @selected($profile->partner_sync_status === $status)>
                    {{ ucwords(str_replace('_', ' ', $status)) }}
                  </option>
                @endforeach
              </select>
            </div>
            <button class="btn btn-success">{{ __('Update Status') }}</button>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
