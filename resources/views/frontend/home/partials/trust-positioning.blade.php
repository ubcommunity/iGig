<section class="trust-positioning-area pt-80 pb-60">
  <div class="container">
    <div class="row align-items-center mb-40">
      <div class="col-lg-7">
        <div class="section-title mb-20" data-aos="fade-up">
          <span class="subtitle">{{ __('Kenya-first freelance marketplace') }}</span>
          <h2 class="title mb-20">{{ __('Hire local talent, find online jobs, and get paid through familiar channels.') }}</h2>
          <p>
            {{ __('iGig connects Kenyan businesses with freelancers for design, web, marketing, writing, admin, and specialist project work. It is built for local hiring realities: M-Pesa-ready payments, Kenyan support, private job seeker profiles, and service gigs for short-contract tasks.') }}
          </p>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="row" data-aos="fade-up">
          <div class="col-6">
            <div class="p-25 radius-md bg-primary-light mb-25">
              <h4 class="mb-1">{{ __('Kenya') }}</h4>
              <p class="mb-0">{{ __('Local freelancers and SMEs') }}</p>
            </div>
          </div>
          <div class="col-6">
            <div class="p-25 radius-md bg-primary-light mb-25">
              <h4 class="mb-1">{{ __('M-Pesa') }}</h4>
              <p class="mb-0">{{ __('Local payment workflow') }}</p>
            </div>
          </div>
          <div class="col-6">
            <div class="p-25 radius-md bg-primary-light mb-25">
              <h4 class="mb-1">{{ __('Gigs') }}</h4>
              <p class="mb-0">{{ __('Task-based specialist work') }}</p>
            </div>
          </div>
          <div class="col-6">
            <div class="p-25 radius-md bg-primary-light mb-25">
              <h4 class="mb-1">{{ __('Profiles') }}</h4>
              <p class="mb-0">{{ __('Resume and portfolio readiness') }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row mb-20" data-aos="fade-up">
      <div class="col-12">
        <div class="p-25 radius-md border">
          <div class="row text-center">
            <div class="col-lg-3 col-6 mb-20 mb-lg-0">
              <i class="fas fa-shield-alt fa-2x text-primary mb-2"></i>
              <h6 class="mb-1">{{ __('Secure payments') }}</h6>
              <p class="font-sm mb-0">{{ __('M-Pesa-ready and trusted gateways') }}</p>
            </div>
            <div class="col-lg-3 col-6 mb-20 mb-lg-0">
              <i class="fas fa-lock fa-2x text-primary mb-2"></i>
              <h6 class="mb-1">{{ __('Funds held until delivery') }}</h6>
              <p class="font-sm mb-0">{{ __('Released to the talent after your order completes') }}</p>
            </div>
            <div class="col-lg-3 col-6">
              <i class="fas fa-user-check fa-2x text-primary mb-2"></i>
              <h6 class="mb-1">{{ __('Verified talent') }}</h6>
              <p class="font-sm mb-0">{{ __('ID-verified freelancers carry a badge') }}</p>
            </div>
            <div class="col-lg-3 col-6">
              <i class="fas fa-headset fa-2x text-primary mb-2"></i>
              <h6 class="mb-1">{{ __('Support & disputes') }}</h6>
              <p class="font-sm mb-0">{{ __('Local support and a dispute process') }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row" data-aos="fade-up">
      <div class="col-lg-4 col-md-6">
        <div class="card border p-25 radius-md mb-25 h-100">
          <h4 class="card_title mb-15">{{ __('For businesses') }}</h4>
          <p>{{ __('Post a need, browse service gigs, compare specialists, and work with Kenyan freelancers who understand local business context.') }}</p>
          <a href="{{ route('services') }}" class="btn-text icon-end">
            {{ __('Hire a Freelancer') }}
            <i class="far fa-long-arrow-alt-right"></i>
          </a>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="card border p-25 radius-md mb-25 h-100">
          <h4 class="card_title mb-15">{{ __('For freelancers') }}</h4>
          <p>{{ __('Create a gig profile, list your services, receive local orders, and build credibility through completed work and client reviews.') }}</p>
          <a href="{{ route('user.signup.form', ['mode' => 'gig-freelancer']) }}" class="btn-text icon-end">
            {{ __('Start Freelancing') }}
            <i class="far fa-long-arrow-alt-right"></i>
          </a>
        </div>
      </div>
      <div class="col-lg-4 col-md-6">
        <div class="card border p-25 radius-md mb-25 h-100">
          <h4 class="card_title mb-15">{{ __('For job seekers') }}</h4>
          <p>{{ __('Set up a private resume profile for review readiness while keeping gig work separate from career-profile workflows.') }}</p>
          <a href="{{ route('user.signup.form', ['mode' => 'job-seeker']) }}" class="btn-text icon-end">
            {{ __('Create Job Seeker Profile') }}
            <i class="far fa-long-arrow-alt-right"></i>
          </a>
        </div>
      </div>
    </div>

    <div class="row mt-30" data-aos="fade-up">
      <div class="col-12">
        <div class="p-25 radius-md bg-light">
          <div class="row align-items-center">
            <div class="col-lg-8">
              <h4 class="mb-10">{{ __('Why use iGig instead of a global marketplace?') }}</h4>
              <p class="mb-lg-0">
                {{ __('iGig is focused on freelance jobs in Kenya, online jobs in Kenya, local support, local payment habits, and verified profile workflows for Kenyan businesses and talent.') }}
              </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-20 mt-lg-0">
              <a href="{{ route('user.signup') }}" class="btn btn-md btn-primary radius-sm">{{ __('Create Your Account') }}</a>
              <a href="{{ route('contact') }}" class="btn btn-md btn-outline radius-sm">{{ __('Talk to Support') }}</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
