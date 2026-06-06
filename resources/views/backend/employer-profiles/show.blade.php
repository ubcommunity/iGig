@extends('backend.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">{{ __('Employer Profile Details') }}</h4>
    <ul class="breadcrumbs">
      <li class="nav-home">
        <a href="{{ route('admin.dashboard') }}"><i class="flaticon-home"></i></a>
      </li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="{{ route('admin.employer_profiles.index') }}">{{ __('Employer Profiles') }}</a></li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="#">{{ __('Details') }}</a></li>
    </ul>
    <a href="{{ route('admin.employer_profiles.index') }}" class="btn btn-primary ml-auto">{{ __('Back') }}</a>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <div class="card">
        <div class="card-header">
          <div class="card-title">{{ $profile->company_name ?: __('Employer Profile') }}</div>
        </div>
        <div class="card-body">
          @foreach ([
            __('Account') => ($profile->user->username ?? '-') . ' / ' . ($profile->user->email_address ?? '-'),
            __('Representative Position') => $profile->representative_position,
            __('Industry') => $profile->industry,
            __('Employees') => $profile->employee_count,
            __('Employer Type') => $profile->employer_type,
            __('Website') => $profile->website,
            __('Contact Person') => $profile->contact_person,
            __('Notification Email') => $profile->notification_email,
            __('Phone') => trim(($profile->country_code ?? '') . ' ' . ($profile->company_phone ?? '')),
            __('Country') => $profile->country,
            __('Address') => $profile->address,
            __('How They Heard') => $profile->hear_about,
            __('HR Articles Opt-in') => $profile->hr_articles_opt_in ? __('Yes') : __('No'),
          ] as $label => $value)
            <div class="row mb-3">
              <div class="col-lg-3"><strong>{{ $label . ':' }}</strong></div>
              <div class="col-lg-9">{!! nl2br(e($value ?: '-')) !!}</div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card">
        <div class="card-header">
          <div class="card-title">{{ __('Review Controls') }}</div>
        </div>
        <div class="card-body">
          <form action="{{ route('admin.employer_profiles.update_status', ['id' => $profile->id]) }}" method="POST">
            @csrf
            <div class="form-group">
              <label>{{ __('Review Status') }}</label>
              <select name="review_status" class="form-control">
                @foreach (['draft', 'reviewed', 'needs_update', 'hidden', 'approved'] as $status)
                  <option value="{{ $status }}" @selected($profile->review_status === $status)>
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
