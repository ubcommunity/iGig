@extends('backend.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">{{ __('Job Seeker Profiles') }}</h4>
    <ul class="breadcrumbs">
      <li class="nav-home">
        <a href="{{ route('admin.dashboard') }}"><i class="flaticon-home"></i></a>
      </li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="#">{{ __('Customers Management') }}</a></li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="#">{{ __('Job Seeker Profiles') }}</a></li>
    </ul>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <div class="row align-items-center">
            <div class="col-lg-3">
              <div class="card-title">{{ __('Private Resume Profiles') }}</div>
            </div>
            <div class="col-lg-9">
              <a href="{{ route('admin.job_seeker_profiles.export_partner_ready') }}"
                class="btn btn-success btn-sm float-right ml-2 mb-2">{{ __('Export Partner-Ready') }}</a>
              <form class="form-inline float-right" action="{{ route('admin.job_seeker_profiles.index') }}" method="GET">
                <input name="info" type="text" class="form-control form-control-sm mr-2 mb-2"
                  placeholder="{{ __('Search') }}" value="{{ request()->input('info') }}">
                <select name="review_status" class="form-control form-control-sm mr-2 mb-2">
                  <option value="">{{ __('All Statuses') }}</option>
                  @foreach (['draft', 'reviewed', 'needs_update', 'hidden', 'partner_ready'] as $status)
                    <option value="{{ $status }}" @selected(request()->input('review_status') === $status)>
                      {{ ucwords(str_replace('_', ' ', $status)) }}
                    </option>
                  @endforeach
                </select>
                <select name="partner_consent" class="form-control form-control-sm mr-2 mb-2">
                  <option value="">{{ __('Any Consent') }}</option>
                  <option value="yes" @selected(request()->input('partner_consent') === 'yes')>{{ __('Consent Granted') }}</option>
                  <option value="no" @selected(request()->input('partner_consent') === 'no')>{{ __('No Consent') }}</option>
                </select>
                <input name="min_completion" type="number" min="0" max="100" class="form-control form-control-sm mr-2 mb-2"
                  placeholder="{{ __('Min %') }}" value="{{ request()->input('min_completion') }}">
                <button class="btn btn-primary btn-sm mb-2">{{ __('Filter') }}</button>
              </form>
            </div>
          </div>
        </div>

        <div class="card-body">
          @if ($profiles->count() == 0)
            <h3 class="text-center mt-2">{{ __('NO JOB SEEKER PROFILE FOUND') . '!' }}</h3>
          @else
            <div class="table-responsive">
              <table class="table table-striped mt-3">
                <thead>
                  <tr>
                    <th>{{ __('Candidate') }}</th>
                    <th>{{ __('Headline') }}</th>
                    <th>{{ __('Location') }}</th>
                    <th>{{ __('Completion') }}</th>
                    <th>{{ __('Consent') }}</th>
                    <th>{{ __('Review') }}</th>
                    <th>{{ __('Sync') }}</th>
                    <th>{{ __('Actions') }}</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($profiles as $profile)
                    <tr>
                      <td>
                        {{ $profile->user->username ?? '-' }}<br>
                        <small>{{ $profile->user->email_address ?? '' }}</small>
                      </td>
                      <td>{{ $profile->headline ?: '-' }}</td>
                      <td>{{ $profile->location ?: '-' }}</td>
                      <td>{{ $profile->completion_score }}%</td>
                      <td>{{ $profile->partner_consent_granted ? __('Yes') : __('No') }}</td>
                      <td>{{ ucwords(str_replace('_', ' ', $profile->review_status)) }}</td>
                      <td>{{ ucwords(str_replace('_', ' ', $profile->partner_sync_status)) }}</td>
                      <td>
                        <a href="{{ route('admin.job_seeker_profiles.show', ['id' => $profile->id]) }}"
                          class="btn btn-secondary btn-sm">{{ __('Details') }}</a>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>

        <div class="card-footer text-center">
          {{ $profiles->appends(request()->query())->links() }}
        </div>
      </div>
    </div>
  </div>
@endsection
