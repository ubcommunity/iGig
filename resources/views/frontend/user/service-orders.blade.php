@extends('frontend.layout')

@php $title = __('Service Orders'); @endphp

@section('pageHeading')
  {{ $title }}
@endsection

@section('content')
  @includeIf('frontend.partials.breadcrumb', ['breadcrumb' => $breadcrumb, 'title' => $title])

  <!--====== Start Service Orders Section ======-->
  <section class="user-dashboard pt-100 pb-60">
    <div class="container">
      <div class="row">
        @includeIf('frontend.user.side-navbar')

        <div class="col-lg-9">
          <div class="row">
            <div class="col-lg-12">
              <div class="user-profile-details mb-40">
                <div class="account-info">
                  <div class="title">
                    <h4>{{ __('Order List') }}</h4>
                  </div>

                  <div class="main-info">
                    @if (count($orders) == 0)
                      <div class="row text-center mt-2">
                        <div class="col">
                          <h4>{{ __('No Order Found') . '!' }}</h4>
                        </div>
                      </div>
                    @else
                      <div class="main-table">
                        <div class="table-responsive">
                          <table id="user-datatable" class="table table-striped w-100">
                            <thead>
                              <tr>
                                <th>{{ __('Order Number') }}</th>
                                <th>{{ __('Service') }}</th>
                                <th>{{ __('Date') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Action') }}</th>
                              </tr>
                            </thead>
                            <tbody>
                              @foreach ($orders as $order)
                                <tr>
                                  <td class="ps-3">{{ '#' . $order->order_number }}</td>
                                  <td class="ps-3">
                                    @php
                                      $title = @$order->serviceInfo->title;
                                      $slug = @$order->serviceInfo->slug;
                                    @endphp
                                    @if (!empty($slug))
                                      <a class="text-primary"
                                        href="{{ route('service_details', ['slug' => $slug, 'id' => $order->service_id]) }}"
                                        target="_blank">
                                        {{ strlen($title) > 75 ? mb_substr($title, 0, 75, 'UTF-8') . '...' : $title }}
                                      </a>
                                    @endif
                                  </td>
                                  <td class="ps-3">
                                    {{ date_format($order->created_at, 'M d, Y') }}
                                  </td>
                                  <td>
                                    @if ($order->order_status == 'pending')
                                      <span
                                        class="pending {{ $currentLanguageInfo->direction == 1 ? 'me-2' : 'ms-2' }}">{{ __('Pending') }}</span>
                                    @elseif ($order->order_status == 'processing')
                                      <span
                                        class="pending {{ $currentLanguageInfo->direction == 1 ? 'me-2' : 'ms-2' }}">{{ __('Processing') }}</span>
                                    @elseif ($order->order_status == 'completed')
                                      <span
                                        class="completed {{ $currentLanguageInfo->direction == 1 ? 'me-2' : 'ms-2' }}">{{ __('Completed') }}</span>
                                    @else
                                      <span
                                        class="rejected {{ $currentLanguageInfo->direction == 1 ? 'me-2' : 'ms-2' }}">{{ __('Rejected') }}</span>
                                    @endif
                                  </td>
                                  <td class="ps-3">
                                    <div class="dropdown">
                                      <button class="btn btn-sm btn-primary rounded-1 dropdown-toggle dropdown_btn" type="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        {{ __('Select') }}
                                      </button>
                                      <div class="dropdown-menu">
                                        <a class="dropdown-item font-sm"
                                          href="{{ route('user.service_order.details', ['id' => $order->id]) }}">{{ __('Details') }}</a>
                                        @if ($order->payment_status == 'completed')
                                          @if (!is_null($order->seller_id))
                                            @php
                                              $liveChatStatus = App\Http\Helpers\SellerPermissionHelper::getPackageInfoByMembership($order->seller_membership_id);
                                            @endphp
                                            @if ($liveChatStatus == true)
                                              <a href="{{ route('user.service_order.message', ['id' => $order->id]) }}"
                                                class="dropdown-item font-sm">
                                                {{ __('Chat with Talent') }}
                                              </a>
                                            @endif
                                          @else
                                            <a href="{{ route('user.service_order.message', ['id' => $order->id]) }}"
                                              class="dropdown-item font-sm">
                                              {{ __('Chat with Talent') }}
                                            </a>
                                          @endif
                                        @endif

                                        @if ($order->raise_status == 1)
                                          <a href="{{ route('user.service_order.raise_request', ['id' => $order->id, 'status' => 0]) }}"
                                            class="dropdown-item font-sm">{{ __('Cancel Dispute') }}</a>
                                        @elseif ($order->raise_status == 2)
                                          <a href="#" class="dropdown-item font-sm">{{ __('Dispute Completed') }}</a>
                                        @elseif ($order->raise_status == 3)
                                          <a href="#" class="dropdown-item font-sm">{{ __('Dispute Rejected') }}</a>
                                        @else
                                          <a href="#" class="dropdown-item font-sm" data-toggle="modal"
                                            data-target="#disputeModal{{ $order->id }}">{{ __('Raise Dispute') }}</a>
                                        @endif

                                      </div>
                                    </div>

                                    <div class="modal fade" id="disputeModal{{ $order->id }}" tabindex="-1" role="dialog">
                                      <div class="modal-dialog" role="document">
                                        <form action="{{ route('user.service_order.raise_dispute', ['id' => $order->id]) }}"
                                          method="POST">
                                          @csrf
                                          <div class="modal-content text-left">
                                            <div class="modal-header">
                                              <h5 class="modal-title">{{ __('Raise a Dispute') }}</h5>
                                              <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                              <p class="font-sm text-muted">
                                                {{ __('Tell us what went wrong with order') }} #{{ $order->order_number }}.
                                                {{ __('Our team will review the order and the talent\'s response.') }}
                                              </p>
                                              <textarea name="dispute_reason" class="form-control" rows="4" required
                                                placeholder="{{ __('Describe the issue') }}"></textarea>
                                            </div>
                                            <div class="modal-footer">
                                              <button type="button" class="btn btn-secondary btn-sm"
                                                data-dismiss="modal">{{ __('Close') }}</button>
                                              <button type="submit" class="btn btn-primary btn-sm">{{ __('Submit Dispute') }}</button>
                                            </div>
                                          </div>
                                        </form>
                                      </div>
                                    </div>


                                  </td>
                                </tr>
                              @endforeach
                            </tbody>
                          </table>
                        </div>
                      </div>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--====== End Service Orders Section ======-->
@endsection
