@extends('backend.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">{{ __('Seller Verifications') }}</h4>
    <ul class="breadcrumbs">
      <li class="nav-home"><a href="{{ route('admin.dashboard') }}"><i class="flaticon-home"></i></a></li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="#">{{ __('Sellers Management') }}</a></li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="#">{{ __('Verifications') }}</a></li>
    </ul>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <div class="row align-items-center">
            <div class="col-lg-4"><div class="card-title">{{ __('Identity Verification Queue') }}</div></div>
            <div class="col-lg-8">
              <form class="form-inline float-right" action="{{ route('admin.seller_verifications.index') }}" method="GET">
                <select name="status" class="form-control form-control-sm mr-2 mb-2" onchange="this.form.submit()">
                  @foreach (['pending', 'verified', 'rejected', 'unverified'] as $s)
                    <option value="{{ $s }}" @selected($status === $s)>{{ ucwords($s) }}</option>
                  @endforeach
                </select>
                <input name="info" type="text" class="form-control form-control-sm mr-2 mb-2"
                  placeholder="{{ __('Search') }}" value="{{ request()->input('info') }}">
                <button class="btn btn-primary btn-sm mb-2">{{ __('Filter') }}</button>
              </form>
            </div>
          </div>
        </div>

        <div class="card-body">
          @if ($sellers->count() == 0)
            <h3 class="text-center mt-2">{{ __('NO SELLERS IN THIS STATUS') . '!' }}</h3>
          @else
            <div class="table-responsive">
              <table class="table table-striped mt-3">
                <thead>
                  <tr>
                    <th>{{ __('Seller') }}</th>
                    <th>{{ __('ID Type') }}</th>
                    <th>{{ __('Submitted') }}</th>
                    <th>{{ __('Document') }}</th>
                    <th>{{ __('Actions') }}</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($sellers as $seller)
                    <tr>
                      <td>
                        {{ optional($seller->seller_info)->name ?: $seller->username }}<br>
                        <small>{{ $seller->email }}</small>
                      </td>
                      <td>{{ ucwords(str_replace('_', ' ', $seller->verification_id_type ?: '-')) }}</td>
                      <td>{{ $seller->verification_submitted_at ? $seller->verification_submitted_at->format('d M Y H:i') : '-' }}</td>
                      <td>
                        @if ($seller->verification_document)
                          <a href="{{ route('admin.seller_verifications.document', ['id' => $seller->id]) }}"
                            target="_blank" class="btn btn-secondary btn-sm">{{ __('View') }}</a>
                        @else
                          -
                        @endif
                      </td>
                      <td>
                        <form action="{{ route('admin.seller_verifications.approve', ['id' => $seller->id]) }}"
                          method="POST" class="d-inline">
                          @csrf
                          <button class="btn btn-success btn-sm">{{ __('Approve') }}</button>
                        </form>
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="collapse"
                          data-target="#reject{{ $seller->id }}">{{ __('Reject') }}</button>
                        <form action="{{ route('admin.seller_verifications.reject', ['id' => $seller->id]) }}"
                          method="POST" class="collapse mt-2" id="reject{{ $seller->id }}">
                          @csrf
                          <input name="verification_note" type="text" class="form-control form-control-sm mb-1"
                            placeholder="{{ __('Reason (optional)') }}">
                          <button class="btn btn-danger btn-sm">{{ __('Confirm Reject') }}</button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>

        <div class="card-footer text-center">
          {{ $sellers->appends(request()->query())->links() }}
        </div>
      </div>
    </div>
  </div>
@endsection
