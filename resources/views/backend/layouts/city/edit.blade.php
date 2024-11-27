@extends('backend.app')
@push('style')

@endpush

@section('title', 'City Edit Page')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-lg-9 col-md-4 order-1 m-auto">
        <div class="row">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">City Country Name</h4>
                    <form action="{{ route('cities.update',$city->id) }}" method="POST" class="mt-4">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label for="name" class="form-lable">State <span class="text-danger">*</span></span></label>
                            <select name="state_id" id="island_id" class="form-control @error('state_id') is-invalid @enderror ">
                                <option value="">Select Island</option>
                                @foreach ($states as $item)
                                    <option value="{{ $item->id }}" @selected($city->state_id == $item->id)>{{ $item->name }}</option>
                                @endforeach
                            </select>
                            @error('state_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="name" class="form-lable">City <span class="text-danger">*</span></span></label>
                            <input type="text" id="name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ $city->name }}">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="postal_code" class="form-lable">Postal Code <span class="text-danger">*</span></span></label>
                            <input type="text" id="postal_code" class="form-control @error('postal_code') is-invalid @enderror" name="postal_code" value="{{ $city->code }}">
                            @error('postal_code')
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

@push('scripts')

@endpush
