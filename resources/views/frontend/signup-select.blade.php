@extends('frontend.layout')

@section('pageHeading')
  {{ __('Create Your Account') }}
@endsection

@section('metaKeywords')
  @if (!empty($seoInfo))
    {{ $seoInfo->meta_keyword_customer_signup }}
  @endif
@endsection

@section('metaDescription')
  @if (!empty($seoInfo))
    {{ $seoInfo->meta_description_customer_signup }}
  @endif
@endsection

@section('content')
  <section class="user-area-section ptb-100">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="text-center mb-5">
            <h2>{{ __('Create your Account') }}</h2>
          </div>

          <div class="row justify-content-center">
            <div class="col-md-5 mb-4">
              <div class="user-form text-center h-100 p-5">
                <div class="mb-4">
                  <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                    style="width: 96px; height: 96px; background: var(--color-primary); color: #fff; font-size: 42px;">
                    <i class="far fa-user"></i>
                  </span>
                </div>
                <h3>{{ __('Job Seeker') }}</h3>
                <p class="mb-4">{{ __('Create a private resume profile for employer and partner review.') }}</p>
                <a href="{{ route('user.signup.form', ['mode' => 'job-seeker']) }}"
                  class="btn btn-md btn-primary radius-sm">{{ __('Sign up as Job Seeker') }}</a>
              </div>
            </div>

            <div class="col-md-5 mb-4">
              <div class="user-form text-center h-100 p-5">
                <div class="mb-4">
                  <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                    style="width: 96px; height: 96px; background: var(--color-primary); color: #fff; font-size: 42px;">
                    <i class="far fa-building"></i>
                  </span>
                </div>
                <h3>{{ __('Employer') }}</h3>
                <p class="mb-4">{{ __('Create a company account to review talent and request specialist work.') }}</p>
                <a href="{{ route('user.signup.form', ['mode' => 'employer']) }}"
                  class="btn btn-md btn-primary radius-sm">{{ __('Sign up as Employer') }}</a>
              </div>
            </div>

            <div class="col-md-5 mb-4">
              <div class="user-form text-center h-100 p-5">
                <div class="mb-4">
                  <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                    style="width: 96px; height: 96px; background: var(--color-primary); color: #fff; font-size: 42px;">
                    <i class="far fa-briefcase"></i>
                  </span>
                </div>
                <h3>{{ __('Gig Freelancer') }}</h3>
                <p class="mb-4">{{ __('Sell specialist services and manage task-based contract work.') }}</p>
                <a href="{{ route('user.signup.form', ['mode' => 'gig-freelancer']) }}"
                  class="btn btn-md btn-primary radius-sm">{{ __('Sign up as Freelancer') }}</a>
              </div>
            </div>

            <div class="col-md-5 mb-4">
              <div class="user-form text-center h-100 p-5">
                <div class="mb-4">
                  <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                    style="width: 96px; height: 96px; background: var(--color-primary); color: #fff; font-size: 42px;">
                    <i class="far fa-user-tie"></i>
                  </span>
                </div>
                <h3>{{ __('Both') }}</h3>
                <p class="mb-4">{{ __('Build a resume profile and enable a gig freelancer dashboard.') }}</p>
                <a href="{{ route('user.signup.form', ['mode' => 'both']) }}"
                  class="btn btn-md btn-primary radius-sm">{{ __('Sign up for Both') }}</a>
              </div>
            </div>
          </div>

          <p class="text-center mt-3">{{ __('Already have an account') . '?' }}
            <a href="{{ route('user.login') }}">{{ __('Login Now') }}</a>
          </p>
        </div>
      </div>
    </div>
  </section>
@endsection
