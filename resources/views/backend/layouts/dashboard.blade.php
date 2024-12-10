@extends('backend.app')

@section('title', 'Dashboard')

@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
      <div class="col-lg-12 col-md-4 order-1">
        <div class="row">
          <div class="col-lg-3 col-md-12 col-6 mb-4">
            <div class="card">
              <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                  <div class="avatar flex-shrink-0">
                    <img
                      src="{{ asset('/backend/assets/img/icons/unicons/chart.png') }}"
                      alt="chart success"
                      class="rounded"
                    />
                  </div>

                </div>
                <span class="fw-semibold d-block mb-1">Total Product</span>
                <h3 class="card-title mb-2">{{ $data['total_products'] }}</h3>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-12 col-6 mb-4">
            <div class="card">
              <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                  <div class="avatar flex-shrink-0">
                    <img
                      src="{{ asset('/backend/assets/img/icons/unicons/wallet-info.png') }}"
                      alt="Credit Card"
                      class="rounded"
                    />
                  </div>
                </div>
                <span>Total Sales</span>
                <h3 class="card-title text-nowrap mb-1">$0.00</h3>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-12 col-6 mb-4">
            <div class="card">
              <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                  <div class="avatar flex-shrink-0">
                    <img
                      src="{{ asset('/backend/assets/img/icons/unicons/chart.png') }}"
                      alt="chart success"
                      class="rounded"
                    />
                  </div>
                </div>
                <span class="fw-semibold d-block mb-1">Total Order</span>
                <h3 class="card-title mb-2">{{ $data['total_orders'] }}</h3>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-12 col-6 mb-4">
            <div class="card">
              <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                  <div class="avatar flex-shrink-0">
                    <img
                      src="{{ asset('/backend/assets/img/icons/unicons/wallet-info.png') }}"
                      alt="Credit Card"
                      class="rounded"
                    />
                  </div>
                </div>
                <span>Total Customer</span>
                <h3 class="card-title text-nowrap mb-1">{{ $data['total_customers'] }}</h3>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Total Revenue -->
      <div class="col-md-8 col-lg-12 order-2 order-md-3 order-lg-2 mb-4">
        <div class="card">
            <h5 class="card-header m-0 me-2 pb-3">Product Orders</h5>
            <div class="card-body">
                <div class="table-responsive text-nowrap">
                    <table class="table">
                      <thead>
                        <tr>
                          <th>#</th>
                          <th>Order Id</th>
                          <th>Customer Name</th>
                          <th>Order Date</th>
                          <th>Payment Type</th>
                          <th>Payment Status</th>
                          <th>Quantity</th>
                          <th>Total Amount</th>
                          <th>Status</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      {{--  {{ dd($orders) }}  --}}
                      <tbody class="table-border-bottom-0">
                        @if($orders->count() > 0)
                        @foreach($orders as $key => $order)
                        <tr>
                          <td>{{ $key+1 }}</td>
                          <td>#{{ $order->order_number }}</td>
                          <td>{{ $order->user?->first_name }} {{ $order->user?->last_name }}</td>
                          <td>{{ $order->created_at->format('d/m/Y') }}</td>
                          <td>{{ $order->payments?->payment_type }}</td>
                          <td>
                            @if($order->payments?->payment_status == 'paid')
                            <span class="badge bg-label-success me-1">Paid</span>
                            @elseif($order->payments?->payment_status == 'unpaid')
                            <span class="badge bg-label-danger me-1">Unpaid</span>
                            @elseif($order->payments?->payment_status == 'pending')
                            <span class="badge bg-label-warning me-1">Pending</span>
                            @elseif($order->payments?->payment_status == 'refunded')
                            <span class="badge bg-label-danger me-1">Refunded</span>
                            @else
                            <span class="badge bg-label-danger me-1">Unknown</span>
                            @endif
                          </td>
                          <td>{{ $order->order_items_sum_quantity }}</td>
                          <td>${{ $order->total_amount }}</td>
                          <td>
                            @if($order->status == 'pending')
                            <span class="badge bg-label-warning me-1">Pending</span>
                            @elseif($order->status == 'confirmed')
                            <span class="badge bg-label-success me-1">Confirmed</span>
                            @elseif($order->status == 'processing')
                            <span class="badge bg-label-primary me-1">Processing</span>
                            @elseif($order->status == 'delivered')
                            <span class="badge bg-label-success me-1">Delivered</span>
                            @elseif($order->status == 'shipped')
                            <span class="badge bg-label-info me-1">Shipped</span>
                            @elseif($order->status == 'canceled')
                            <span class="badge bg-label-danger me-1">Canceled</span>
                            @else
                            <span class="badge bg-label-danger me-1">Unknown</span>
                            @endif
                          </td>
                          <td>
                            <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="{{ route('orders.show', $order->id) }}" type="button" class="btn text-white" title="view" style="background-color: #696cff;">
                                  <i class="bx bxs-show"></i>
                                </a>
                            </div>
                          </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                          <td colspan="9" class="text-center">No orders found</td>
                        </tr>
                        @endif
                      </tbody>
                    </table>
                  </div>
            </div>
        </div>
      </div>
    </div>
    <div class="row">
      <!-- Order Statistics -->
      <div class="col-md-6 col-lg-4 col-xl-4 order-0 mb-4">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center justify-content-between pb-0">
            <div class="card-title mb-0">
              <h5 class="m-0 me-2">Top Selling Products</h5>
            </div>
          </div>
          <div class="card-body">
            <ul class="p-0 m-0 mt-5">
            @foreach($topSellingProducts as $product)
              <li class="d-flex mb-4 pb-1">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-label-primary"
                    ><img src="{{ $product->thumbnail ? asset($product->thumbnail) : asset('frontend/assets/images/placeholder/image_placeholder.png') }}" alt=""></span>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <small class="text-muted">{{ $product->title }}</small>
                  </div>
                  <div class="user-progress">
                    <small class="fw-semibold">{{ $product->total_sales }} pac</small>
                  </div>
                </div>
              </li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
      <!--/ Order Statistics -->

      <!-- Expense Overview -->
      <div class="col-md-6 col-lg-4 order-1 mb-4">
        <div class="card h-100">
          <div class="card-header">
            <h5 class="card-title mb-0">Top Customer</h5>
          </div>
          <div class="card-body">
            <div class="p-0">
                @foreach($customers as $customer)
                <li class="d-flex mb-4 pb-1">
                  <div class="avatar flex-shrink-0 me-3">
                    <span class="avatar-initial rounded bg-label-primary"
                      ><img src="{{ $customer->avatar ? asset($customer->avatar) : asset('/backend/images/user.png') }}" alt=""></span>
                  </div>
                  <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                    <div class="me-2">
                      <h6 class="mb-0">{{ $customer->first_name ? $customer->first_name : '' }} {{ $customer->last_name ? $customer->last_name : '' }}</h6>
                      <small class="text-muted">{{ $customer->email ? $customer->email : '' }}</small>
                    </div>
                    <div class="user-progress">
                      <small class="fw-semibold">${{$customer->payments_sum_amount ?? 0.00}}</small>
                    </div>
                  </div>
                </li>
                <hr>
                @endforeach
            </div>
          </div>
        </div>
      </div>
      <!--/ Expense Overview -->
    </div>
  </div>

@endsection
