@extends('backend.app')
@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.7.0/build/css/intlTelInput.css">
@endpush

@section('title', 'Supplier Page')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-lg-12 order-1">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Create New Supplier</h4>
                    <form action="{{ route('suppliers.store') }}" method="POST" class="mt-4">
                        @csrf
                        <div class="row">
                            <div class="form-group mb-3 col-lg-4">
                                <label for="name" class="form-lable">Name <span class="text-danger">*</span></span></label>
                                <input type="text" id="name" class="form-control @error('name') is-invalid @enderror" name="name" placeholder="Enter supplier name" >
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group mb-3 col-lg-4">
                                <label for="phone" class="form-lable">Phone <span class="text-danger">*</span></span></label><br>
                                <input type="text" id="phone" class="form-control @error('phone') is-invalid @enderror" name="phone" placeholder="Enter supplier phone" >
                                @error('phone')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group mb-3 col-lg-4">
                                <label for="email" class="form-lable">Email <span class="text-danger">*</span></span></label>
                                <input type="email" id="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="Enter supplier email" >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 form-group">
                            <label for="address" class="form-lable">Address <span class="text-danger">*</span></span></label>
                            <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" cols="30" rows="4"></textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="form-group mb-3 col-lg-4">
                                <label for="country" class="form-lable">Country <span class="text-danger">*</span></span></label>
                                <input type="text" id="country" class="form-control @error('country') is-invalid @enderror" name="country" placeholder="Enter supplier country" >
                                @error('country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group mb-3 col-lg-4">
                                <label for="state" class="form-lable">State <span class="text-danger">*</span></span></label>
                                <input type="text" id="state" class="form-control @error('state') is-invalid @enderror" name="state" placeholder="Enter supplier state" >
                                @error('state')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group mb-3 col-lg-4">
                                <label for="city" class="form-lable">City <span class="text-danger">*</span></span></label>
                                <input type="text" id="city" class="form-control @error('city') is-invalid @enderror" name="city" placeholder="Enter supplier city" >
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group mb-3 col-lg-6">
                                <label for="postal_code" class="form-lable">Postal Code <span class="text-danger">*</span></span></label>
                                <input type="text" id="postal_code" class="form-control @error('postal_code') is-invalid @enderror" name="postal_code" placeholder="Enter supplier zip code" >
                                @error('postal_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group mb-3 col-lg-6">
                                <label for="Island" class="form-lable">Island <span class="text-danger">*</span></span></label>
                                <select name="island" id="Island" class="form-control @error('island') is-invalid @enderror">
                                    <option value="">Select Island</option>
                                    <option value="St. Thomas">St. Thomas</option>
                                    <option value="Tortola">Tortola</option>
                                    <option value="St. Maarten">St. Maarten</option>
                                    <option value="St. Croix">St. Croix</option>
                                </select>
                                @error('island')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <a href="{{ route('suppliers.index') }}" class="btn btn-danger">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.7.0/build/js/intlTelInput.min.js"></script>
    <script>
        const input = document.querySelector("#phone");
        window.intlTelInput(input, {
            initialCountry: "us",
            loadUtilsOnInit: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.7.0/build/js/utils.js",
        });
    </script>
@endpush
