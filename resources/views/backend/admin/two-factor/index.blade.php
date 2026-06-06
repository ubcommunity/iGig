@extends('backend.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">{{ __('Two-Factor Authentication') }}</h4>
    <ul class="breadcrumbs">
      <li class="nav-home">
        <a href="{{ route('admin.dashboard') }}"><i class="flaticon-home"></i></a>
      </li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="#">{{ __('Security') }}</a></li>
    </ul>
  </div>

  <div class="row">
    <div class="col-md-8 offset-md-2">
      @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif
      @if (session()->has('alert'))
        <div class="alert alert-danger">{{ session('alert') }}</div>
      @endif

      {{-- One-time display of freshly generated recovery codes --}}
      @if (session()->has('2fa:recovery_codes'))
        <div class="card border-warning">
          <div class="card-header"><div class="card-title">{{ __('Recovery Codes') }}</div></div>
          <div class="card-body">
            <p class="text-danger">
              {{ __('Store these somewhere safe. Each code can be used once if you lose access to your authenticator. They will not be shown again.') }}
            </p>
            <pre class="p-3" style="background:#f5f5f5;border-radius:4px;">@foreach (session('2fa:recovery_codes') as $rc){{ $rc }}
@endforeach</pre>
          </div>
        </div>
      @endif

      <div class="card">
        <div class="card-header">
          <div class="card-title">{{ __('Authenticator App') }}</div>
        </div>
        <div class="card-body">
          @if ($admin->hasTwoFactorEnabled())
            <p class="text-success">
              <i class="fas fa-shield-alt"></i>
              {{ __('Two-factor authentication is enabled.') }}
              ({{ __('since') }} {{ $admin->two_factor_confirmed_at->format('d M Y') }})
            </p>
            <p>{{ __('You are asked for a code at login, and when approving payouts.') }}</p>

            <div class="d-flex" style="gap:10px;flex-wrap:wrap;">
              <form action="{{ route('admin.2fa.recovery_codes') }}" method="post">
                @csrf
                <button type="submit" class="btn btn-secondary">{{ __('Regenerate recovery codes') }}</button>
              </form>

              <form action="{{ route('admin.2fa.disable') }}" method="post" class="form-inline"
                onsubmit="return confirm('{{ __('Disable two-factor authentication?') }}');">
                @csrf
                <input type="password" class="form-control mr-2" name="password"
                  placeholder="{{ __('Confirm password') }}" required>
                <button type="submit" class="btn btn-danger">{{ __('Disable 2FA') }}</button>
              </form>
            </div>
          @else
            <p>{{ __('Add a second layer of security to your account using an authenticator app (Google Authenticator, Authy, 1Password, etc.).') }}</p>
            <a href="{{ route('admin.2fa.setup') }}" class="btn btn-primary">{{ __('Set up two-factor authentication') }}</a>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection
