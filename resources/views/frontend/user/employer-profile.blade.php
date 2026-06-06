@extends('frontend.layout')

@php $title = __('Employer Profile'); @endphp

@section('pageHeading')
  {{ $title }}
@endsection

@section('content')
  @includeIf('frontend.partials.breadcrumb', ['breadcrumb' => $breadcrumb, 'title' => $title])

  <section class="user-dashboard pt-100 pb-60">
    <div class="container">
      <div class="row">
        @includeIf('frontend.user.side-navbar')

        <div class="col-lg-9">
          <div class="user-profile-details mb-40">
            <div class="account-info">
              <div class="title d-flex justify-content-between align-items-center">
                <h4>{{ __('Employer / Company Profile') }}</h4>
                <span class="badge badge-primary">{{ ucwords(str_replace('_', ' ', $profile->review_status)) }}</span>
              </div>

              <div class="edit-info-area">
                <form action="{{ route('user.employer_profile.update') }}" method="POST">
                  @csrf

                  <div class="row">
                    <div class="col-lg-6 mb-4">
                      <input type="text" name="company_name" class="form-control" placeholder="{{ __('Company Name') }}"
                        value="{{ old('company_name', $profile->company_name) }}">
                      @error('company_name')
                        <p class="text-danger mt-1">{{ $message }}</p>
                      @enderror
                    </div>

                    <div class="col-lg-6 mb-4">
                      <input type="text" name="representative_position" class="form-control"
                        placeholder="{{ __('Your Position') }}"
                        value="{{ old('representative_position', $profile->representative_position) }}">
                    </div>

                    <div class="col-lg-6 mb-4">
                      <input type="text" name="industry" class="form-control" placeholder="{{ __('Industry') }}"
                        value="{{ old('industry', $profile->industry) }}">
                    </div>

                    <div class="col-lg-6 mb-4">
                      <input type="text" name="employee_count" class="form-control" placeholder="{{ __('Number of Employees') }}"
                        value="{{ old('employee_count', $profile->employee_count) }}">
                    </div>

                    <div class="col-lg-6 mb-4">
                      <input type="text" name="employer_type" class="form-control" placeholder="{{ __('Employer Type') }}"
                        value="{{ old('employer_type', $profile->employer_type) }}">
                    </div>

                    <div class="col-lg-6 mb-4">
                      <input type="text" name="website" class="form-control" placeholder="{{ __('Company Website') }}"
                        value="{{ old('website', $profile->website) }}">
                    </div>

                    <div class="col-lg-6 mb-4">
                      <input type="text" name="contact_person" class="form-control" placeholder="{{ __('Contact Person') }}"
                        value="{{ old('contact_person', $profile->contact_person) }}">
                    </div>

                    <div class="col-lg-6 mb-4">
                      <input type="email" name="notification_email" class="form-control"
                        placeholder="{{ __('Notification Email') }}"
                        value="{{ old('notification_email', $profile->notification_email) }}">
                      @error('notification_email')
                        <p class="text-danger mt-1">{{ $message }}</p>
                      @enderror
                    </div>

                    <div class="col-lg-6 mb-4">
                      <input type="text" name="country_code" class="form-control" placeholder="{{ __('Country Code') }}"
                        value="{{ old('country_code', $profile->country_code) }}">
                    </div>

                    <div class="col-lg-6 mb-4">
                      <input type="text" name="company_phone" class="form-control" placeholder="{{ __('Company Phone') }}"
                        value="{{ old('company_phone', $profile->company_phone) }}">
                    </div>

                    <div class="col-lg-6 mb-4">
                      <input type="text" name="country" class="form-control" placeholder="{{ __('Country') }}"
                        value="{{ old('country', $profile->country) }}">
                    </div>

                    <div class="col-lg-6 mb-4">
                      <input type="text" name="hear_about" class="form-control" placeholder="{{ __('How did you hear about us?') }}"
                        value="{{ old('hear_about', $profile->hear_about) }}">
                    </div>

                    <div class="col-lg-12 mb-4">
                      <textarea name="address" class="form-control" rows="3" placeholder="{{ __('Company Address') }}">{{ old('address', $profile->address) }}</textarea>
                    </div>

                    <div class="col-lg-12 mb-4">
                      <div class="custom-control custom-checkbox">
                        <input type="checkbox" name="hr_articles_opt_in" class="custom-control-input"
                          id="hr_articles_opt_in" @checked(old('hr_articles_opt_in', $profile->hr_articles_opt_in))>
                        <label class="custom-control-label" for="hr_articles_opt_in">
                          {{ __('Send me HR insights and hiring articles.') }}
                        </label>
                      </div>
                    </div>

                    <div class="col-lg-12">
                      <div class="form-button">
                        <button class="btn btn-md btn-primary radius-sm form-btn">{{ __('Save Profile') }}</button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
