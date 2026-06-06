@extends('frontend.layout')

@section('content')
  <section class="py-120">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
          <div class="card border-0 shadow-sm radius-md">
            <div class="card-body text-center p-5">
              <div class="mb-4">
                <div class="spinner-border text-primary" role="status" id="coop-spinner">
                  <span class="sr-only">{{ __('Waiting...') }}</span>
                </div>
              </div>
              <h4 class="mb-2" id="coop-title">{{ __('Check your phone') }}</h4>
              <p class="mb-1" id="coop-message">
                {{ __('We have sent an STK push prompt to') }} <strong>{{ $phone }}</strong>.
              </p>
              <p class="text-muted mb-4">
                {{ __('Enter your PIN to approve the payment of') }} <strong>{{ number_format((float) $amount, 2) }} KES</strong>.
                {{ __('This page will update automatically.') }}
              </p>
              <p class="small text-muted" id="coop-hint">{{ __('Do not close this window.') }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('script')
  <script>
    (function() {
      var statusUrl = @json($statusUrl);
      var attempts = 0;
      var maxAttempts = 45; // ~3 minutes at 4s intervals

      function setFailed(msg) {
        document.getElementById('coop-spinner').style.display = 'none';
        document.getElementById('coop-title').textContent = @json(__('Payment not completed'));
        document.getElementById('coop-message').textContent = msg || @json(__('The payment was not confirmed. Please try again.'));
        document.getElementById('coop-hint').textContent = '';
      }

      function poll() {
        attempts++;
        fetch(statusUrl, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
          .then(function(r) { return r.json(); })
          .then(function(data) {
            if (data.status === 'completed' && data.redirect) {
              window.location.href = data.redirect;
              return;
            }
            if (data.status === 'failed') {
              if (data.redirect) { window.location.href = data.redirect; return; }
              setFailed();
              return;
            }
            if (attempts >= maxAttempts) {
              setFailed(@json(__('Timed out waiting for confirmation. If you were charged, your order will be settled automatically.')));
              return;
            }
            setTimeout(poll, 4000);
          })
          .catch(function() {
            if (attempts >= maxAttempts) { setFailed(); return; }
            setTimeout(poll, 4000);
          });
      }

      setTimeout(poll, 4000);
    })();
  </script>
@endsection
