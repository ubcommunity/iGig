@extends('seller.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">{{ __('Account Verification') }}</h4>
    <ul class="breadcrumbs">
      <li class="nav-home">
        <a href="{{ route('seller.dashboard') }}"><i class="flaticon-home"></i></a>
      </li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="#">{{ __('Account Verification') }}</a></li>
    </ul>
  </div>

  <div class="row">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header">
          <div class="card-title">{{ __('Identity Verification') }}</div>
        </div>
        <div class="card-body">
          @php
            $status = $seller->verification_status ?? 'unverified';
            $badge = [
              'unverified' => 'badge-secondary',
              'pending'    => 'badge-warning',
              'verified'   => 'badge-success',
              'rejected'   => 'badge-danger',
            ][$status] ?? 'badge-secondary';
          @endphp

          <p>
            {{ __('Status') }}:
            <span class="badge {{ $badge }}">{{ ucwords(str_replace('_', ' ', $status)) }}</span>
          </p>

          @if ($status === 'verified')
            <p class="text-success">{{ __('Your account is verified. A verified badge now appears on your public profile.') }}</p>
          @elseif ($status === 'pending')
            <p class="text-muted">{{ __('Your document is under review. We will notify you once it is processed.') }}</p>
          @else
            @if ($status === 'rejected' && $seller->verification_note)
              <div class="alert alert-danger">{{ __('Reason') }}: {{ $seller->verification_note }}</div>
            @endif

            <p class="text-muted">
              {{ __('Verify your identity to earn a trust badge buyers can see. Your document is stored privately and only reviewed by our team.') }}
            </p>

            <form action="{{ route('seller.verification.submit') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                <label>{{ __('ID Type') }}</label>
                <select name="verification_id_type" class="form-control" required>
                  <option value="national_id">{{ __('National ID') }}</option>
                  <option value="passport">{{ __('Passport') }}</option>
                  <option value="driving_license">{{ __('Driving License') }}</option>
                  <option value="business_registration">{{ __('Business Registration') }}</option>
                </select>
                @error('verification_id_type')
                  <p class="text-danger mt-1">{{ $message }}</p>
                @enderror
              </div>

              <div class="form-group">
                <label>{{ __('Upload Document') }} <small>({{ __('PDF/JPG/PNG, max 5MB') }})</small></label>
                <input type="file" name="verification_document" class="form-control" required>
                @error('verification_document')
                  <p class="text-danger mt-1">{{ $message }}</p>
                @enderror
              </div>

              <button class="btn btn-primary">{{ __('Submit for Verification') }}</button>
            </form>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection
