@extends('backend.app')

@push('style')
<style>
    .order-details img {
        max-width: 400px;
        max-height: 400px;
        border-radius: 5px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .table th {
        width: 30%;
    }
</style>
@endpush

@section('title', 'Special Order Details')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">Special Order Details</h2>
                    <a href="{{ route('special_orders.index') }}" class="btn btn-primary">Back to Orders</a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Image Section -->
                        <div class="col-md-4 text-center">
                            <div class="order-details">
                                <td>
                                    @if ($specialOrder->image_url)
                                        @php
                                            $fileExtension = pathinfo($specialOrder->image_url, PATHINFO_EXTENSION);
                                        @endphp

                                        @if (in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                            <!-- Display the Image -->
                                            <img src="{{ asset('storage/' . $specialOrder->image_url) }}" alt="Special Order File" style="max-width: 200px; max-height: 200px;">
                                        @else
                                            <!-- Provide a Download Link for Other Files -->
                                            <p>Customer provide the File</p>
                                            <a href="{{ asset('storage/' . $specialOrder->image_url) }}" download class="btn btn-primary">
                                                <i class="bx bx-download"></i> Download File
                                            </a>
                                        @endif
                                    @else
                                        No File Available
                                    @endif
                                </td>
                            </div>
                        </div>

                        <!-- Details Section -->
                        <div class="col-md-8">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Order ID</th>
                                    <td>SPE00-{{ $specialOrder->id }}</td>
                                </tr>
                                <tr>
                                    <th>Location</th>
                                    <td>{{ $specialOrder->location->location_name }}</td>
                                </tr>
                                <tr>
                                    <th>Address</th>
                                    <td>{{ $specialOrder->location->location_address }}</td>
                                </tr>
                                <tr>
                                    <th>Customer Name</th>
                                    <td>{{ $specialOrder->first_name }} {{ $specialOrder->last_name }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $specialOrder->email }}</td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $specialOrder->phone }}</td>
                                </tr>
                                <tr>
                                    <th>Category</th>
                                    <td>{{ $specialOrder->category->name }}</td>
                                </tr>
                                <tr>
                                    <th>Quantity</th>
                                    <td>{{ $specialOrder->quantity }}</td>
                                </tr>
                                <tr>
                                    <th>Description</th>
                                    <td>
                                        <textarea class="form-control" rows="8" readonly>{{ $specialOrder->description }}</textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Additional Instructions</th>
                                    <td>
                                        <textarea class="form-control" rows="8" readonly>{{ $specialOrder->additional_instructions }}</textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        <span class="badge
                                            @if($specialOrder->status == 'pending') bg-warning
                                            @elseif($specialOrder->status == 'approved') bg-success
                                            @else bg-danger
                                            @endif">
                                            {{ ucfirst($specialOrder->status) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $specialOrder->created_at->format('d M Y, h:i A') }}</td>
                                </tr>
                                <tr>
                                    <th>Last Updated</th>
                                    <td>{{ $specialOrder->updated_at->format('d M Y, h:i A') }}</td>
                                </tr>
                            </table>

                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
