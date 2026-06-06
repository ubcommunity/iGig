@extends('backend.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">{{ __('Employer Profiles') }}</h4>
    <ul class="breadcrumbs">
      <li class="nav-home">
        <a href="{{ route('admin.dashboard') }}"><i class="flaticon-home"></i></a>
      </li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="#">{{ __('Customers Management') }}</a></li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="#">{{ __('Employer Profiles') }}</a></li>
    </ul>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <div class="row align-items-center">
            <div class="col-lg-3">
              <div class="card-title">{{ __('Employer / Company Profiles') }}</div>
            </div>
            <div class="col-lg-9">
              <form class="form-inline float-right" action="{{ route('admin.employer_profiles.index') }}" method="GET">
                <input name="info" type="text" class="form-control form-control-sm mr-2 mb-2"
                  placeholder="{{ __('Search') }}" value="{{ request()->input('info') }}">
                <select name="review_status" class="form-control form-control-sm mr-2 mb-2">
                  <option value="">{{ __('All Statuses') }}</option>
                  @foreach (['draft', 'reviewed', 'needs_update', 'hidden', 'approved'] as $status)
                    <option value="{{ $status }}" @selected(request()->input('review_status') === $status)>
                      {{ ucwords(str_replace('_', ' ', $status)) }}
                    </option>
                  @endforeach
                </select>
                <button class="btn btn-primary btn-sm mb-2">{{ __('Filter') }}</button>
              </form>
            </div>
          </div>
        </div>

        <div class="card-body">
          @if ($profiles->count() == 0)
            <h3 class="text-center mt-2">{{ __('NO EMPLOYER PROFILE FOUND') . '!' }}</h3>
          @else
            <div class="table-responsive">
              <table class="table table-striped mt-3">
                <thead>
                  <tr>
                    <th>{{ __('Company') }}</th>
                    <th>{{ __('Account') }}</th>
                    <th>{{ __('Industry') }}</th>
                    <th>{{ __('Type') }}</th>
                    <th>{{ __('Contact') }}</th>
                    <th>{{ __('Review') }}</th>
                    <th>{{ __('Actions') }}</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($profiles as $profile)
                    <tr>
                      <td>{{ $profile->company_name ?: '-' }}</td>
                      <td>
                        {{ $profile->user->username ?? '-' }}<br>
                        <small>{{ $profile->user->email_address ?? '' }}</small>
                      </td>
                      <td>{{ $profile->industry ?: '-' }}</td>
                      <td>{{ $profile->employer_type ?: '-' }}</td>
                      <td>{{ $profile->contact_person ?: '-' }}</td>
                      <td>{{ ucwords(str_replace('_', ' ', $profile->review_status)) }}</td>
                      <td>
                        <a href="{{ route('admin.employer_profiles.show', ['id' => $profile->id]) }}"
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
