@extends('backend.app')
@push('style')
<style>
    .order-track {
    margin-top: 2rem;
    padding: 0 1rem;
    border-top: 1px dashed #2c3e50;
    padding-top: 2.5rem;
    display: flex;
    flex-direction: column;
    }
    .order-track-step {
    display: flex;
    height: 6rem;
    }
    .order-track-step:last-child {
    overflow: hidden;
    height: 4rem;
    }
    .order-track-step:last-child .order-track-status span:last-of-type {
    display: none;
    }
    .order-track-status {
    margin-right: 1.5rem;
    position: relative;
    }
    .order-track-status-dot {
    display: block;
    width: 2.2rem;
    height: 2.2rem;
    border-radius: 50%;
    background: #fb7185;
    }
    .order-track-status-line {
    display: block;
    margin: 0 auto;
    width: 2px;
    height: 6rem;
    background: #fb7185;
    }
    .order-track-text-stat {
    font-size: 1rem;
    font-weight: 500;
    margin-bottom: 3px;
    }
    .order-track-text-sub {
    font-size: .875rem;
    font-weight: 300;
    }

    .order-track {
    transition: all 0.3s height 0.3s;
    transform-origin: top center;
    }
</style>
@endpush

@section('title', 'Order Page')

@section('content')
    @php($statusColors = \App\Enums\OrderStatus::map())
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-8 col-md-4 order-0">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-3" style="color: rgb(11 123 247) !important">Order information #{{ $order->order_number }}
                            <span class="float-end">
                                <a href="{{ route('download.invoice', $order->id) }}" class="btn text-white" style="background-color: #fb7185;">Download Invoice</a>
                                <select onchange="changeStatus({{$order->id}},this)" id="order_status" style="padding: 8px; font-size: 1.2rem; border-radius: 8px; font-size: 1rem;">
                                    @foreach($statusColors as $key => $value)
                                        <option class="text-{{$value ?? 'gray' }}-500" @if($key == $order->status) selected @endif value="{{$key}}">{{ucfirst($key)}}</option>;
                                    @endforeach
                                </select>
                            </span>
                        </h4>
                        <br>
                        <hr>
                        <div class="table-responsive">
                            <table class="table table-striped">

                                <tbody>
                                @foreach($order->orderItems as $key => $item)
                                    <tr>
                                        <td><img src="{{is_url($item->product?->thumbnail) ? $item->product?->thumbnail : asset($item->product?->thumbnail ? $item->product?->thumbnail : '/backend/images/product.png')}}" alt="" class="rounded" style="width: 6rem; height: 6rem;"></td>
                                        <td>{{$item->product?->title ?? ''}}</td>
                                        <td>${{$item->price ?? ''}}</td>
                                        <td>x{{$item->quantity ?? ''}}</td>
                                        <td>${{number_format($item->quantity * $item->price ?? '')}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <hr>
                        <div mt-6>
                            <div class="d-flex justify-content-between">
                                <p class="fw-bold p-0 m-0">Quantity</p>
                                <p class="p-0 m-0">x{{$order->orderItems->sum('quantity') ?? ''}}</p>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <p class="fw-bold p-0 m-0">Subtotal</p>
                                <p class="p-0 m-0">${{$order->total_amount ?? ''}}</p>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <p class="fw-bold p-0 m-0">Shipping</p>
                                <p class="p-0 m-0">${{$order->shipping ?? '0.00'}}</p>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <p class="fw-bold p-0 m-0">Tax</p>
                                <p class="p-0 m-0">${{$order->tax ?? '0.00'}}</p>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <p class="fw-bold p-0 m-0" style="color: rgb(11 123 247) !important; font-weight: bold; font-size: 1.5rem">Total Amount</p>
                                <p class="p-0 m-0" style="color: #fb7185 !important; font-weight: bold; font-size: 1.5rem">${{$order->total_amount ?? ''}}</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <h4>Notes:</h4>
                            @foreach($order->notes as $note)
                            <div style="margin-left: 1rem">
                                <span class="font-semibold text-gray text-sm mb-1">{{$note->created_at->format('d/m/Y')}}</span>
                                <p class="text-sm text-gray mb-3">
                                    {{$note->description}}
                                </p>
                            </div>
                            @endforeach
                            <form action="{{ route('order.note', $order->id) }}" method="POST">
                                @csrf
                                <textarea name="note" class="form-control $error->has('note') ? 'is-invalid' : ''" rows="3" placeholder="Add note...">{{old('note')}}</textarea>
                                @error('note')
                                <p class="text-sm text-danger">{{$message}}</p>
                                @enderror
                                <button class="btn btn-primary mt-3">Save</button>
                            </form>
                        </div>
                    </div>
                </div>
                <br>
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title" style="color: rgb(11 123 247) !important">Order Tracking Hestory</h4>
                        <div class="items-center mb-4">
                            <section class="root">
                                <div class="order-track">
                                @foreach($order->orderStatusHistories as $history)
                                  <div class="order-track-step">
                                    <div class="order-track-status">
                                      <span class="order-track-status-dot"></span>
                                      <span class="order-track-status-line"></span>
                                    </div>
                                    <div class="order-track-text">
                                      <p class="order-track-text-stat">{{ $history->content }}</p>
                                      <span class="order-track-text-sub">{{ $history->created_at->format('d F, Y h:i') }}</span>
                                    </div>
                                  </div>
                                @endforeach
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-8 order-0">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title" style="color: rgb(11 123 247) !important">Customer Information</h4>
                        <div class="items-center mb-4">
                            <img  src="{{is_url($order->user?->avatar) ? $order->user?->avatar : asset($order->user?->avatar ? $order->user?->avatar : '/backend/images/user.png')}}" alt="Customer Image" class="rounded mb-2" style="width: 3rem; height: 3rem;">
                            <div>
                                <p class="p-0 m-0 font-bold" style="font-size: 1.2rem; font-weight: bold; color: rgb(11 123 247) !important">{{$order->user?->first_name ?? ''}} {{$order->user?->last_name ?? ''}}</p>
                                <p class="p-0 m-0">Total Orders: {{$order->user?->orders?->count() ?? 0}}</p>
                                <p class="p-0 m-0">Email: {{$order->user?->email ?? 'N/A'}}</p>
                                <p class="p-0 m-0">Phone: {{$order->user?->phone ?? 'N/A'}}</p>
                                <p class="p-0 m-0">Island: {{ $order->user?->island ?? 'N/A' }}</p>
                                <p class="p-0 m-0">Address: {{$order->user?->address ?? 'N/A'}}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title" style="color: rgb(11 123 247) !important">Shipping Information</h4>
                        <div class="items-center mb-4">
                            <div>
                                <p class="p-0 m-0">Country: {{$order->country_name?->name ?? 'N/A'}}</p>
                                <p class="p-0 m-0">City: {{$order->city_name?->name ?? 'N/A'}}</p>
                                <p class="p-0 m-0">Island: {{ $order->location?->location_name ?? 'N/A' }}</p>
                                <p class="p-0 m-0">State: {{$order->state_name?->name ?? 'N/A'}}</p>
                                <p class="p-0 m-0">Address: {{$order->address ?? 'N/A'}} , {{ $order->postal_code ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title" style="color: rgb(11 123 247) !important">Payment Information</h4>
                        <div class="items-center mb-4">
                            <div>
                                <p class="p-0 m-0">TrxID: {{$order->payment?->transaction_id ?? ''}}</p>
                                <p class="p-0 m-0">Amount: {{$order->payment?->amount ?? ''}}</p>
                                <p class="p-0 m-0">Payment Method: {{ $order->payment?->payment_method ?? '' }} </p>
                                <p class="p-0 m-0">Payment Status: {{$order->payment?->payment_status ?? ''}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        function changeStatus(id,element){
            let url = '{{ route('orders.status', ':id') }}';
            let csrfToken = '{{ csrf_token() }}';
            let val = $(element).val()
            $.ajax({
                type: "POST",
                url: url.replace(':id', id),
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data:{
                  'status':  val
                },
                success: function(resp) {
                    flasher.success(resp.message);
                    let statusSelect = $(element);
                    let statusColors = @json($statusColors);
                    let status = resp.status;
                    statusSelect.empty();
                    $.each(statusColors, function(key, color) {
                        let isSelected = (key === status) ? 'selected' : '';
                        let option = `<option class="text-${color ?? 'gray'}-500" ${isSelected} value="${key}">${key.charAt(0).toUpperCase() + key.slice(1)}</option>`;
                        statusSelect.append(option);
                    });
                    let borderColor = statusColors[status] ?? 'gray';
                    statusSelect.attr('class', `bg-gray-50 border border-${borderColor}-500 text-${borderColor}-500 w-[180px] text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500.`);
                },
                error: function(error) {
                    if(error.responseJSON?.message){
                        flasher.error(error.responseJSON?.message);
                    }else {
                        flasher.error('Something went wrong. Please try again later.');
                    }
                }
            });
        }

    </script>
@endpush
