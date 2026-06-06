@extends('backend.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">{{ __('Security Confirmation') }}</h4>
  </div>

  <div class="row">
    <div class="col-md-6 offset-md-3">
      <div class="card">
        <div class="card-header">
          <div class="card-title">{{ __('Two-Factor Confirmation Required') }}</div>
        </div>

        <div class="card-body">
          @if (session()->has('alert'))
            <div class="alert alert-danger">{{ session('alert') }}</div>
          @endif

          <p>{{ __('This action requires a fresh authentication code. Enter the 6-digit code from your authenticator app, or a recovery code.') }}</p>

          <form action="{{ route('admin.2fa.verify_step_up') }}" method="post">
            @csrf
            <div class="form-group">
              <label>{{ __('Authentication code') }}</label>
              <input type="text" class="form-control" name="code" autocomplete="one-time-code" autofocus>
              @if ($errors->has('code'))
                <p class="mt-1 mb-0 text-danger">{{ $errors->first('code') }}</p>
              @endif
            </div>
            <button type="submit" class="btn btn-primary">{{ __('Confirm') }}</button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-default">{{ __('Cancel') }}</a>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
