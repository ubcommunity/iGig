@extends('backend.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">{{ __('Set Up Two-Factor Authentication') }}</h4>
    <ul class="breadcrumbs">
      <li class="nav-home">
        <a href="{{ route('admin.dashboard') }}"><i class="flaticon-home"></i></a>
      </li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="{{ route('admin.2fa.index') }}">{{ __('Security') }}</a></li>
    </ul>
  </div>

  <div class="row">
    <div class="col-md-8 offset-md-2">
      @if (session()->has('alert'))
        <div class="alert alert-danger">{{ session('alert') }}</div>
      @endif

      <div class="card">
        <div class="card-header">
          <div class="card-title">{{ __('1. Scan this QR code') }}</div>
        </div>
        <div class="card-body text-center">
          <p>{{ __('Scan with Google Authenticator, Authy, 1Password, or any TOTP app.') }}</p>
          <div class="d-inline-block p-2" style="background:#fff;">
            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(200)->margin(1)->generate($uri) !!}
          </div>
          <p class="mt-3 mb-1">{{ __("Can't scan? Enter this key manually:") }}</p>
          <code style="font-size:1.1rem;letter-spacing:2px;">{{ trim(chunk_split($secret, 4, ' ')) }}</code>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <div class="card-title">{{ __('2. Enter the code to confirm') }}</div>
        </div>
        <div class="card-body">
          <form action="{{ route('admin.2fa.confirm') }}" method="post">
            @csrf
            <div class="form-group">
              <label>{{ __('Authentication code') }}</label>
              <input type="text" class="form-control" name="code" autocomplete="one-time-code" autofocus
                placeholder="123456">
              @if ($errors->has('code'))
                <p class="mt-1 mb-0 text-danger">{{ $errors->first('code') }}</p>
              @endif
            </div>
            <button type="submit" class="btn btn-primary">{{ __('Enable') }}</button>
            <a href="{{ route('admin.2fa.index') }}" class="btn btn-default">{{ __('Cancel') }}</a>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
