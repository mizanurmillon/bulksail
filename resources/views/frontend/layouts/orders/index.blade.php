@extends('frontend.main')

@section('title', 'My Cart')

@push('styles')
    <!-- ==== All Css Links ==== -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/plugins/aos.css') }}" />

    <!-- All custom CSS Links -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/helper.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/commons.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/tarek.css') }}" />
@endpush

@section('content')
    <main>
        <section class="account-details-section m-top m-bottom">
            <div class="section-padding-x">
                <h2 class="common-heading-2 text-start mb-3">Account</h2>
                <div class="account-details-content-wrapper d-flex align-items-baseline">
                    <div class="menu-wrapper d-flex flex-column">
                        <a class="menu-wrapper-item" href="{{ route('profile') }}">Account Details</a>
                        <a class="menu-wrapper-item active" href="{{ route('orders') }}">Orders</a>
                        <a class="menu-wrapper-item" href="{{ route('user.logout') }}">Logout</a>
                    </div>
                    <div class="details-component overflow-hidden">
                        <div class="order-table-container table-responsive">
                            <table class="order-table">
                                <thead>
                                    <tr class="tm-tr">
                                        <th>Order</th>
                                        <th>Date</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th>Order Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($orders->count() > 0)
                                    @foreach($orders as $order)
                                    <tr class="tm-tr">
                                        <td>#{{ $order->order_number }}</td>
                                        <td>{{ $order->created_at->format('F d, Y') }}</td>
                                        <td>{{ $order->order_items_sum_quantity }}</td>
                                        <td>${{ $order->total_amount }}</td>
                                        <td>
                                            @if($order->status == 'pending')
                                            <span class="badge badge-warning bg-warning">Pending</span>
                                            @elseif($order->status == 'confirmed')
                                            <span class="badge badge-success bg-success">Confirmed</span>
                                            @elseif($order->status == 'processing')
                                            <span class="badge badge-primary bg-primary">Processing</span>
                                            @elseif($order->status == 'shipped')
                                            <span class="badge badge-info bg-info">Shipped</span>
                                            @elseif($order->status == 'delivered')
                                            <span class="badge badge-success bg-success">Delivered</span>
                                            @elseif($order->status == 'canceled')
                                            <span class="badge badge-danger bg-danger">Canceled</span>
                                            @else
                                            <span class="badge badge-danger bg-danger">Unknown</span>
                                            @endif
                                        </td>
                                        {{--  <td><a href="#" class="view-link">View</a></td>  --}}
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="5" class="text-center">No orders found</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <!-- ==== All Js Links ==== -->
@endpush
