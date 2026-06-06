@extends('backend.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">{{ __('Admin Activity Log') }}</h4>
    <ul class="breadcrumbs">
      <li class="nav-home">
        <a href="{{ route('admin.dashboard') }}"><i class="flaticon-home"></i></a>
      </li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="#">{{ __('Activity Log') }}</a></li>
    </ul>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <div class="row">
            <div class="col-lg-9">
              <div class="card-title d-inline-block">{{ __('Admin Activity Log') }}</div>
            </div>
            <div class="col-lg-3">
              <form action="" method="get">
                <input type="text" value="{{ request()->input('info') }}" name="info"
                  placeholder="{{ __('Admin, action or IP') }}" class="form-control w-100">
              </form>
            </div>
          </div>
        </div>

        <div class="card-body">
          <div class="row">
            <div class="col-lg-12">
              @if (count($logs) == 0)
                <h3 class="text-center mt-3">{{ __('NO ACTIVITY FOUND') . '!' }}</h3>
              @else
                <div class="table-responsive">
                  <table class="table table-striped mt-3">
                    <thead>
                      <tr>
                        <th scope="col">{{ __('When') }}</th>
                        <th scope="col">{{ __('Admin') }}</th>
                        <th scope="col">{{ __('Action') }}</th>
                        <th scope="col">{{ __('Method') }}</th>
                        <th scope="col">{{ __('URL') }}</th>
                        <th scope="col">{{ __('Status') }}</th>
                        <th scope="col">{{ __('IP') }}</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($logs as $log)
                        <tr>
                          <td title="{{ $log->created_at }}">{{ optional($log->created_at)->format('d M Y H:i') }}</td>
                          <td>{{ $log->admin_username ?? '—' }}</td>
                          <td>{{ $log->action ?? '—' }}</td>
                          <td><span class="badge badge-secondary">{{ $log->method }}</span></td>
                          <td style="max-width:340px;word-break:break-all;"><small>{{ $log->url }}</small></td>
                          <td>
                            @if ($log->status_code >= 200 && $log->status_code < 400)
                              <span class="badge badge-success">{{ $log->status_code }}</span>
                            @else
                              <span class="badge badge-danger">{{ $log->status_code ?? '—' }}</span>
                            @endif
                          </td>
                          <td>{{ $log->ip_address }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              @endif
            </div>
          </div>
        </div>

        <div class="card-footer">
          {{ $logs->links() }}
        </div>
      </div>
    </div>
  </div>
@endsection
