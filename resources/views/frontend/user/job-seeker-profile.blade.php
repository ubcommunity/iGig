@extends('frontend.layout')

@php $title = __('Job Seeker Profile'); @endphp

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
                <h4>{{ __('Private Resume Profile') }}</h4>
                <span class="badge badge-primary">{{ $profile->completion_score }}%</span>
              </div>

              <div class="main-info mb-4">
                <ul class="list list-unstyled">
                  <li>
                    <span>{{ __('Visibility') . ':' }}</span>
                    <span>{{ __('Private review only') }}</span>
                  </li>
                  <li>
                    <span>{{ __('Review Status') . ':' }}</span>
                    <span>{{ ucwords(str_replace('_', ' ', $profile->review_status)) }}</span>
                  </li>
                  <li>
                    <span>{{ __('Partner Sync') . ':' }}</span>
                    <span>{{ ucwords(str_replace('_', ' ', $profile->partner_sync_status)) }}</span>
                  </li>
                </ul>
              </div>

              <div class="edit-info-area">
                <form action="{{ route('user.job_seeker_profile.update') }}" method="POST" enctype="multipart/form-data">
                  @csrf

                  <div class="row">
                    <div class="col-lg-12 mb-4">
                      <input type="text" name="headline" class="form-control" placeholder="{{ __('Professional Headline') }}"
                        value="{{ old('headline', $profile->headline) }}">
                      @error('headline')
                        <p class="text-danger mt-1">{{ $message }}</p>
                      @enderror
                    </div>

                    <div class="col-lg-12 mb-4">
                      <textarea name="summary" class="form-control" rows="4" placeholder="{{ __('Career Summary') }}">{{ old('summary', $profile->summary) }}</textarea>
                    </div>

                    <div class="col-lg-6 mb-4">
                      <textarea name="desired_job_functions" class="form-control" rows="3" placeholder="{{ __('Desired Job Functions') }}">{{ old('desired_job_functions', $profile->desired_job_functions) }}</textarea>
                    </div>

                    <div class="col-lg-6 mb-4">
                      <textarea name="industries" class="form-control" rows="3" placeholder="{{ __('Preferred Industries') }}">{{ old('industries', $profile->industries) }}</textarea>
                    </div>

                    <div class="col-lg-12 mb-4">
                      <textarea name="skills" class="form-control" rows="3" placeholder="{{ __('Skills') }}">{{ old('skills', $profile->skills) }}</textarea>
                    </div>

                    <div class="col-lg-6 mb-4">
                      <input type="text" name="experience_level" class="form-control" placeholder="{{ __('Experience Level') }}"
                        value="{{ old('experience_level', $profile->experience_level) }}">
                    </div>

                    <div class="col-lg-6 mb-4">
                      <input type="text" name="availability" class="form-control" placeholder="{{ __('Availability') }}"
                        value="{{ old('availability', $profile->availability) }}">
                    </div>

                    <div class="col-lg-6 mb-4">
                      <input type="text" name="salary_expectation" class="form-control" placeholder="{{ __('Salary Expectation') }}"
                        value="{{ old('salary_expectation', $profile->salary_expectation) }}">
                    </div>

                    <div class="col-lg-6 mb-4">
                      <input type="text" name="location" class="form-control" placeholder="{{ __('Location') }}"
                        value="{{ old('location', $profile->location) }}">
                    </div>

                    <div class="col-lg-12 mb-4">
                      <div class="custom-control custom-checkbox">
                        <input type="checkbox" name="relocation_willingness" class="custom-control-input"
                          id="relocation_willingness" @checked(old('relocation_willingness', $profile->relocation_willingness))>
                        <label class="custom-control-label" for="relocation_willingness">{{ __('Open to relocation') }}</label>
                      </div>
                    </div>

                    <div class="col-lg-12 mb-4">
                      <label>{{ __('CV / Resume') }}</label>
                      <input type="file" name="cv_file" class="form-control">
                      @if ($profile->cv_file)
                        <p class="mt-2 mb-0">
                          <a href="{{ asset('assets/file/job-seeker-cvs/' . $profile->cv_file) }}" target="_blank">
                            {{ __('View current CV') }}
                          </a>
                        </p>
                      @endif
                      @error('cv_file')
                        <p class="text-danger mt-1">{{ $message }}</p>
                      @enderror
                    </div>

                    <div class="col-lg-12 mb-4">
                      <textarea name="work_history" class="form-control" rows="5" placeholder="{{ __('Work History') }}">{{ old('work_history', $profile->work_history) }}</textarea>
                    </div>

                    <div class="col-lg-12 mb-4">
                      <textarea name="education" class="form-control" rows="4" placeholder="{{ __('Academic Qualifications') }}">{{ old('education', $profile->education) }}</textarea>
                    </div>

                    <div class="col-lg-12 mb-4">
                      <textarea name="certifications" class="form-control" rows="3" placeholder="{{ __('Certifications') }}">{{ old('certifications', $profile->certifications) }}</textarea>
                    </div>

                    <div class="col-lg-12 mb-4">
                      <textarea name="portfolio_links" class="form-control" rows="3" placeholder="{{ __('Portfolio / LinkedIn Links') }}">{{ old('portfolio_links', $profile->portfolio_links) }}</textarea>
                    </div>

                    <div class="col-lg-12 mb-4">
                      <div class="custom-control custom-checkbox">
                        <input type="checkbox" name="partner_consent_granted" class="custom-control-input"
                          id="partner_consent_granted" @checked(old('partner_consent_granted', $profile->partner_consent_granted))>
                        <label class="custom-control-label" for="partner_consent_granted">
                          {{ __('Allow iGig to include my profile in approved employer or partner review workflows.') }}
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
