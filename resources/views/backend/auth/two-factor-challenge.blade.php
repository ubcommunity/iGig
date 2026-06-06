<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <title>{{ __('Two-Factor Authentication') . ' | ' . $websiteInfo->website_title }}</title>

  <link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/' . $websiteInfo->favicon) }}">
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/admin-login.css') }}">
</head>

<body>
  <div class="login-page">
    @if (!empty($websiteInfo->logo))
      <div class="text-center mb-4">
        <img class="login-logo" src="{{ asset('assets/img/' . $websiteInfo->logo) }}" alt="logo">
      </div>
    @endif

    <div class="form">
      @if (session()->has('alert'))
        <div class="alert alert-danger fade show mdb_233" role="alert">
          <strong>{{ session('alert') }}</strong>
        </div>
      @endif

      <p class="text-center mb-3">{{ __('Enter the 6-digit code from your authenticator app, or a recovery code.') }}</p>

      <form class="login-form" action="{{ route('admin.2fa.verify') }}" method="POST">
        @csrf
        <input type="text" name="code" placeholder="{{ __('Authentication code') }}" autocomplete="one-time-code"
          autofocus inputmode="text" />
        @if ($errors->has('code'))
          <p class="text-danger text-left">{{ $errors->first('code') }}</p>
        @endif

        <button type="submit">{{ __('Verify') }}</button>
      </form>

      <a class="forget-link" href="{{ route('admin.login') }}">
        {{ __('Back to login') }}
      </a>
    </div>
  </div>

  <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
  <script src="{{ asset('assets/js/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
</body>

</html>
