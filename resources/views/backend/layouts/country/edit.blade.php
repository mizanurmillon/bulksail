@extends('backend.app')
@push('style')

@endpush

@section('title', 'Country Edit Page')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-lg-9 col-md-4 order-1 m-auto">
        <div class="row">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Country Name</h4>
                    <form action="{{ route('countries.update',$country->id) }}" method="POST" class="mt-4">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label for="name" class="form-lable">Island <span class="text-danger">*</span></span></label>
                            <select name="location_id" id="island_id" class="form-control @error('location_id') is-invalid @enderror ">
                                <option value="">Select Island</option>
                                @foreach ($locations as $island)
                                    <option value="{{ $island->id }}" @selected($country->location_id == $island->id) >{{ $island->location_name }}</option>
                                @endforeach
                            </select>
                            @error('location_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="name" class="form-lable">Country <span class="text-danger">*</span></span></label>
                            <input type="text" id="name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ $country->name }}">
                            @error('name')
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
