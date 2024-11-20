@extends('backend.app')
@push('style')

@endpush

@section('title', 'Freight Charge Edit')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
          <div class="col-lg-8 col-md-6 order-1 m-auto">
            <div class="row">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Edit Size Category And Freight Charge</h5>
                        <form action="{{ route('freightCharges.update',$freightCharge->id) }}" method="POST" class="mt-4">
                            @csrf
                            @method('PUT')
                            <div class="form-group mb-3">
                                <label for="size_category" class="form-lable">Size Category <span class="text-danger">*</span></span></label>
                                <select name="size_category" class="form-control @error('size_category') is-invalid @enderror" id="size_category">
                                    <option value="">Select Size Category</option>
                                    <option value="Small" @if($freightCharge->size_category == 'Small') selected @endif>Small</option>
                                    <option value="Medium" @if($freightCharge->size_category == 'Medium') selected @endif>Medium</option>
                                    <option value="Large" @if($freightCharge->size_category == 'Large') selected @endif>Large</option>
                                    <option value="Extra Large" @if($freightCharge->size_category == 'Extra Large') selected @endif>Extra Large</option>
                                    <option value="XXL" @if($freightCharge->size_category == 'XXL') selected @endif>XXL</option>
                                    <option value="XXXL" @if($freightCharge->size_category == 'XXXL') selected @endif>XXXL</option>
                                </select>
                                @error('size_category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="destination" class="form-lable">Destination<span class="text-danger">*</span></span></label>
                                <select name="destination" class="form-control @error('destination') is-invalid @enderror" id="destination">
                                    <option value="">Select Destination</option>
                                    <option value="BVI" @if($freightCharge->destination == 'BVI') selected @endif>BVI</option>
                                    <option value="USIV" @if($freightCharge->destination == 'USIV') selected @endif>USIV</option>
                                    <option value="ST Maarten" @if($freightCharge->destination == 'ST Maarten') selected @endif>ST Maarten</option>
                                </select>
                                @error('size_category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="charge" class="form-lable">Freight Charge && Rate<span class="text-danger">*</span></span></label>
                                <input type="text" id="charge" name="charge" class="form-control @error('charge') is-invalid @enderror" value="{{ $freightCharge->charge }}">
                                @error('charge')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="{{ route('freightCharges.index') }}" class="btn btn-danger">Cancel</a>
                            </div>
                        </form>
                    </div>
                  </div>
            </div>
          </div>
    </div>
</div>
@endsection

@push('script')

@endpush
