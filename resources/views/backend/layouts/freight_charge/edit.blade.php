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
                                <label for="size_category" class="form-lable">Size Category <span class="text-danger">*</span></label>
                                <select name="size_category" class="form-control @error('size_category') is-invalid @enderror" id="size_category">
                                    <option value="">Select Size Category</option>
                                    <option value="Small" @if($freightCharge->size_category === 'Small') selected @endif>Small</option>
                                    <option value="Medium" @if($freightCharge->size_category === 'Medium') selected @endif>Medium</option>
                                    <option value="Large" @if($freightCharge->size_category === 'Large') selected @endif>Large</option>
                                    <option value="Extra Large" @if($freightCharge->size_category === 'Extra Large') selected @endif>Extra Large</option>
                                    <option value="XXL" @if($freightCharge->size_category === 'XXL') selected @endif>XXL</option>
                                    <option value="XXXL" @if($freightCharge->size_category === 'XXXL') selected @endif>XXXL</option>
                                </select>
                                @error('size_category')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="bvi_charge" class="form-lable">BVI Freight Charge && Rate<span class="text-danger">*</span></label>
                                <input type="text" id="bvi_charge" name="bvi_charge" value="{{old('bvi_charge',$freightCharge->bvi_charge)}}" class="form-control @error('bvi_charge') is-invalid @enderror">
                                @error('bvi_charge')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="usvi_charge" class="form-lable">USVI Freight Charge && Rate<span class="text-danger">*</span></label>
                                <input type="text" id="usvi_charge" name="usvi_charge" value="{{old('usvi_charge',$freightCharge->usvi_charge)}}" class="form-control @error('usvi_charge') is-invalid @enderror">
                                @error('usvi_charge')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="st_maarten" class="form-lable">St. Maarten Freight Charge && Rate<span class="text-danger">*</span></label>
                                <input type="text" id="st_maarten" name="st_maarten" value="{{old('st_maarten',$freightCharge->st_maarten)}}" class="form-control @error('st_maarten') is-invalid @enderror">
                                @error('st_maarten')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <button type="submit" class="btn btn-primary">Submit</button>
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
