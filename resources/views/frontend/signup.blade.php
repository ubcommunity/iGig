@extends('frontend.layout')

@section('pageHeading')
  @if (!empty($pageHeading))
    {{ $pageHeading->signup_page_title }}
  @endif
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
@php
  $title = $pageHeading->signup_page_title ?? __('No Page Title Found');
  $profileMode = $profileMode ?? str_replace('-', '_', request()->input('mode', 'job_seeker'));
  $profileModeTitle = [
      'job_seeker' => __('Sign up as a Job Seeker'),
      'employer' => __('Create an Employer Account'),
      'gig_freelancer' => __('Sign up as a Gig Freelancer'),
      'both' => __('Create Both Profiles'),
  ][$profileMode] ?? __('Create Your Account');
  $profileModeText = [
      'job_seeker' => __('Complete this step, verify your email, then build your private resume profile.'),
      'employer' => __('Reach top talent and find the right specialist or candidate today.'),
      'gig_freelancer' => __('Complete this step, verify your email, then open your gig freelancer dashboard.'),
      'both' => __('Complete this step, verify your email, then set up your resume and gig profiles.'),
  ][$profileMode] ?? '';
  $isEmployerSignup = $profileMode === 'employer';
@endphp
@section('content')
  @includeIf('frontend.partials.breadcrumb', ['breadcrumb' => $breadcrumb, 'title' => $profileModeTitle])

  <!--====== Start Signup Area Section ======-->
  <div class="user-area-section ptb-100">
    <div class="container">
      <div class="row justify-content-center">
        <div class="{{ $isEmployerSignup ? 'col-lg-11' : 'col-lg-8' }}">
          <div class="text-center mb-4">
            <h3>{{ $profileModeTitle }}</h3>
            <p>{{ $profileModeText }}</p>
          </div>
          <div class="user-form">
            <form action="{{ route('user.signup_submit') }}" method="POST">
              @csrf
              <input type="hidden" name="profile_mode" value="{{ old('profile_mode', $profileMode) }}">

              @if ($isEmployerSignup)
                <div class="text-center mb-4">
                  <h4>{{ __('STEP 1 of 2') }}</h4>
                </div>

                <div class="row border rounded p-4 mb-5">
                  <div class="col-lg-3 mb-4">
                    <h4>{{ __('Company Representative') }}</h4>
                    <p>{{ __('This is information pertaining to you as a representative of the company.') }}</p>
                  </div>
                  <div class="col-lg-9">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group mb-4">
                          <label>{{ __('First Name') . '*' }}</label>
                          <input type="text" class="form-control" name="first_name" value="{{ old('first_name') }}">
                          @error('first_name')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group mb-4">
                          <label>{{ __('Last Name') . '*' }}</label>
                          <input type="text" class="form-control" name="last_name" value="{{ old('last_name') }}">
                          @error('last_name')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group mb-4">
                          <label>{{ __('Work Email') . '*' }}</label>
                          <input type="email" class="form-control" name="email_address" value="{{ old('email_address') }}">
                          @error('email_address')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group mb-4">
                          <label>{{ __('Create Password') . '*' }}</label>
                          <input type="password" class="form-control" name="password" value="{{ old('password') }}">
                          @error('password')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group mb-4">
                          <label>{{ __('Confirm Password') . '*' }}</label>
                          <input type="password" class="form-control" name="password_confirmation"
                            value="{{ old('password_confirmation') }}">
                          @error('password_confirmation')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group mb-4">
                          <label>{{ __('Position in Company') . '*' }}</label>
                          <select name="representative_position" class="form-control">
                            <option value="">{{ __('Select...') }}</option>
                            @foreach (['C-level: CEO / COO / CIO / CFO / CTO / CPO', 'Senior Management: Head of Department / Team Lead', 'Middle Management: Supervisor / Unit Head', 'Junior Level: Associate / Officer'] as $option)
                              <option value="{{ $option }}" @selected(old('representative_position') === $option)>{{ $option }}</option>
                            @endforeach
                          </select>
                          @error('representative_position')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group mb-4">
                          <label>{{ __('Country Code') . '*' }}</label>
                          <select name="country_code" class="form-control">
                            <option value="Kenya (+254)" @selected(old('country_code', 'Kenya (+254)') === 'Kenya (+254)')>{{ __('Kenya (+254)') }}</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group mb-4">
                          <label>{{ __('Phone Number') . '*' }}</label>
                          <input type="text" class="form-control" name="phone_number" value="{{ old('phone_number') }}">
                          @error('phone_number')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                      </div>
                      <div class="col-lg-12">
                        <p>{{ __('Already have an account') . '?' }} <a href="{{ route('user.login') }}">{{ __('Log in') }}</a></p>
                        <div class="custom-control custom-checkbox">
                          <input type="checkbox" class="custom-control-input" id="hr_articles_opt_in"
                            name="hr_articles_opt_in" @checked(old('hr_articles_opt_in'))>
                          <label class="custom-control-label" for="hr_articles_opt_in">
                            {{ __('Email me high quality articles on HR and recruiting') }}
                          </label>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="text-center mb-4">
                  <h4>{{ __('STEP 2 of 2') }}</h4>
                </div>

                <div class="row border rounded p-4">
                  <div class="col-lg-3 mb-4">
                    <h4>{{ __('Company Information') }}</h4>
                    <p>{{ __('This information pertains to your company.') }}</p>
                  </div>
                  <div class="col-lg-9">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group mb-4">
                          <label>{{ __('Company Name') . '*' }}</label>
                          <input type="text" class="form-control" name="company_name" value="{{ old('company_name') }}">
                          @error('company_name')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group mb-4">
                          <label>{{ __('Industry') . '*' }}</label>
                          <select name="industry" class="form-control">
                            <option value="">{{ __('Select...') }}</option>
                            @foreach (['Accounting, Auditing & Finance', 'Admin & Office', 'Creative & Design', 'Customer Service & Support', 'Engineering & Technology', 'Entertainment & Security', 'Real Estate', 'Tourism & Travel', 'Automotive & Aviation', 'Entertainment, Events & Sport'] as $option)
                              <option value="{{ $option }}" @selected(old('industry') === $option)>{{ $option }}</option>
                            @endforeach
                          </select>
                          @error('industry')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group mb-4">
                          <label>{{ __('Number of Employees') . '*' }}</label>
                          <select name="employee_count" class="form-control">
                            <option value="">{{ __('Select...') }}</option>
                            @foreach (['1-4', '5-10', '11-25', '26-50', '51-100', '101-250', '251+'] as $option)
                              <option value="{{ $option }}" @selected(old('employee_count') === $option)>{{ $option }}</option>
                            @endforeach
                          </select>
                          @error('employee_count')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group mb-4">
                          <label>{{ __('Type of Employer') . '*' }}</label>
                          <select name="employer_type" class="form-control">
                            <option value="">{{ __('Select...') }}</option>
                            @foreach (['Direct Employer', 'Recruitment Agency'] as $option)
                              <option value="{{ $option }}" @selected(old('employer_type') === $option)>{{ $option }}</option>
                            @endforeach
                          </select>
                          @error('employer_type')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group mb-4">
                          <label>{{ __('Website') }}</label>
                          <input type="text" class="form-control" name="website" value="{{ old('website') }}">
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group mb-4">
                          <label>{{ __('Where did you hear about us?') }}</label>
                          <select name="hear_about" class="form-control">
                            <option value="">{{ __('Select...') }}</option>
                            @foreach (['Online Articles', 'Social Media (LinkedIn, Twitter etc)', 'Email Marketing', 'Billboards', 'Referral', 'Search Engine'] as $option)
                              <option value="{{ $option }}" @selected(old('hear_about') === $option)>{{ $option }}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group mb-4">
                          <label>{{ __('Contact Person') . '*' }}</label>
                          <input type="text" class="form-control" name="contact_person" value="{{ old('contact_person') }}">
                          @error('contact_person')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group mb-4">
                          <label>{{ __('Notification Email') . '*' }}</label>
                          <input type="email" class="form-control" name="notification_email" value="{{ old('notification_email') }}">
                          @error('notification_email')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group mb-4">
                          <label>{{ __('Company Phone') . '*' }}</label>
                          <input type="text" class="form-control" name="company_phone" value="{{ old('company_phone') }}">
                          @error('company_phone')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group mb-4">
                          <label>{{ __('Country') . '*' }}</label>
                          <select name="country" class="form-control">
                            <option value="">{{ __('Select...') }}</option>
                            <option value="Kenya" @selected(old('country') === 'Kenya')>{{ __('Kenya') }}</option>
                          </select>
                          @error('country')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group mb-4">
                          <label>{{ __('Country Code') }}</label>
                          <input type="text" class="form-control" value="{{ old('country_code', 'Kenya (+254)') }}" readonly>
                        </div>
                      </div>
                      <div class="col-lg-12">
                        <div class="form-group mb-4">
                          <label>{{ __('Address') . '*' }}</label>
                          <textarea class="form-control" rows="4" name="address">{{ old('address') }}</textarea>
                          @error('address')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                      </div>
                      <div class="col-lg-8">
                        <div class="custom-control custom-checkbox mb-3">
                          <input type="checkbox" class="custom-control-input" id="terms_accepted"
                            name="terms_accepted" @checked(old('terms_accepted'))>
                          <label class="custom-control-label" for="terms_accepted">
                            {{ __('I agree to the') }} <a href="{{ url('/terms-and-conditions') }}">{{ __('TERMS & CONDITIONS') }}</a> *
                          </label>
                          @error('terms_accepted')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                        <div class="custom-control custom-checkbox mb-3">
                          <input type="checkbox" class="custom-control-input" id="privacy_accepted"
                            name="privacy_accepted" @checked(old('privacy_accepted'))>
                          <label class="custom-control-label" for="privacy_accepted">
                            {{ __('I agree to the') }} <a href="{{ url('/privacy-policy') }}">{{ __('PRIVACY POLICY') }}</a> *
                          </label>
                          @error('privacy_accepted')
                            <p class="text-danger mt-1">{{ $message }}</p>
                          @enderror
                        </div>
                      </div>
                      <div class="col-lg-4 text-lg-right">
                        <button type="submit" class="btn btn-lg btn-primary radius-sm">{{ __('Create Your Account') }}</button>
                      </div>
                    </div>
                  </div>
                </div>

                @if ($recaptchaStatus == 1)
                  <div class="form-group my-4">
                    {!! NoCaptcha::renderJs() !!}
                    {!! NoCaptcha::display() !!}

                    @error('g-recaptcha-response')
                      <p class="text-danger mt-1">{{ $message }}</p>
                    @enderror
                  </div>
                @endif

                <p class="mt-3 text-center"><a href="{{ route('user.signup') }}">{{ __('Choose a different account type') }}</a></p>
              @else
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group mb-4">
                    <label>{{ __('First Name') . '*' }}</label>
                    <input type="text" class="form-control" name="first_name" value="{{ old('first_name') }}">
                    @error('first_name')
                      <p class="text-danger mt-1">{{ $message }}</p>
                    @enderror
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group mb-4">
                    <label>{{ __('Last Name') . '*' }}</label>
                    <input type="text" class="form-control" name="last_name" value="{{ old('last_name') }}">
                    @error('last_name')
                      <p class="text-danger mt-1">{{ $message }}</p>
                    @enderror
                  </div>
                </div>
              </div>

              <div class="form-group mb-4">
                <label>{{ __('Username') . '*' }}</label>
                <input type="text" class="form-control" name="username" value="{{ old('username') }}">
                @error('username')
                  <p class="text-danger mt-1">{{ $message }}</p>
                @enderror
              </div>

              <div class="form-group mb-4">
                <label>{{ __('Email Address') . '*' }}</label>
                <input type="email" class="form-control" name="email_address" value="{{ old('email_address') }}">
                @error('email_address')
                  <p class="text-danger mt-1">{{ $message }}</p>
                @enderror
              </div>

              <div class="form-group mb-4">
                <label>{{ __('Phone Number') . '*' }}</label>
                <input type="text" class="form-control" name="phone_number" value="{{ old('phone_number') }}">
                @error('phone_number')
                  <p class="text-danger mt-1">{{ $message }}</p>
                @enderror
              </div>

              <div class="form-group mb-4">
                <label>{{ __('Password') . '*' }}</label>
                <input type="password" class="form-control" name="password" value="{{ old('password') }}">
                @error('password')
                  <p class="text-danger mt-1">{{ $message }}</p>
                @enderror
              </div>

              <div class="form-group mb-4">
                <label>{{ __('Confirm Password') . '*' }}</label>
                <input type="password" class="form-control" name="password_confirmation"
                  value="{{ old('password_confirmation') }}">
                @error('password_confirmation')
                  <p class="text-danger mt-1">{{ $message }}</p>
                @enderror
              </div>

              <div class="custom-control custom-checkbox mb-3">
                <input type="checkbox" class="custom-control-input" id="terms_accepted" name="terms_accepted"
                  @checked(old('terms_accepted'))>
                <label class="custom-control-label" for="terms_accepted">
                  {{ __('I agree to the') }} <a href="{{ url('/terms-and-conditions') }}" target="_blank">{{ __('TERMS & CONDITIONS') }}</a> *
                </label>
                @error('terms_accepted')
                  <p class="text-danger mt-1">{{ $message }}</p>
                @enderror
              </div>

              <div class="custom-control custom-checkbox mb-4">
                <input type="checkbox" class="custom-control-input" id="privacy_accepted" name="privacy_accepted"
                  @checked(old('privacy_accepted'))>
                <label class="custom-control-label" for="privacy_accepted">
                  {{ __('I agree to the') }} <a href="{{ url('/privacy-policy') }}" target="_blank">{{ __('PRIVACY POLICY') }}</a> *
                </label>
                @error('privacy_accepted')
                  <p class="text-danger mt-1">{{ $message }}</p>
                @enderror
              </div>

              @if ($recaptchaStatus == 1)
                <div class="form-group my-4">
                  {!! NoCaptcha::renderJs() !!}
                  {!! NoCaptcha::display() !!}

                  @error('g-recaptcha-response')
                    <p class="text-danger mt-1">{{ $message }}</p>
                  @enderror
                </div>
              @endif

              <div class="form-group">
                <button type="submit" class="btn btn-lg btn-primary radius-sm">{{ __('Signup') }}</button>
              </div>
              <p class="mt-3">{{ __('Already have an account') . '?' }} <a
                  href="{{ route('user.login') }}">{{ __('Login Now') }}</a></p>
              <p class="mt-2"><a href="{{ route('user.signup') }}">{{ __('Choose a different account type') }}</a></p>
              @endif
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--====== End Signup Area Section ======-->
@endsection
