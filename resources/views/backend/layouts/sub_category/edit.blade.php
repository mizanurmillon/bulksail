@extends('backend.app')

@section('title', 'Edit Category')

@push('styles')
    {{-- Select2 and custom styling --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <style>
        .form-field-wrapper {
            margin-bottom: 1.5rem;
        }
        .tm-form .form-lable.required::after {
            content: '*';
            color: #dc3545;
            margin-left: 0.25rem;
        }
        .tm-booking-btn-wrapper {
            display: flex;
            gap: 10px;
        }
    </style>
@endpush

@section('content')
    <main class="container-xxl flex-grow-1 container-p-y">
        <h2 class="section-title">Edit Sub Category</h2>
        <nav aria-label="breadcrumb tm-breadcumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item tm-breadcumb-item">
                    <a href="{{ route('subcategories.index') }}">Sub Categories</a>
                </li>
                <li class="breadcrumb-item tm-breadcumb-item active" aria-current="page">
                    Edit Sub Category
                </li>
            </ol>
        </nav>

        <div class="addbooking-form-area">
            <form action="{{ route('subcategories.update', $subCategory->id) }}" method="POST" class="tm-form my-5">
                @csrf
                @method('PUT')

                <div class="form-field-wrapper">
                    {{-- Name Field --}}
                    <div class="form-group">
                        <label for="name" class="form-lable required">Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               id="name" name="name" value="{{ old('name', $subCategory->name) }}" placeholder="Enter category name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-field-wrapper">
                    {{-- CategoryId Field --}}
                    <div class="form-group mt-4">
                        <label for="category_id" class="form-lable required">Category</label>
                        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ $category->id == $subCategory->category_id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="form-field-wrapper row">
                    <div class="form-group col-lg-6">
                        <label for="rate_of_duty">Rate of Duty<span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('rate_of_duty') is-invalid @enderror" id="rate_of_duty"
                            name="rate_of_duty" value="{{ $subCategory->rate_of_duty }}">
                        @error('rate_of_duty')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-lg-6">
                        <label for="gst">Type<span class="text-danger">*</span></label>
                        <select name="type" id="type" class="form-control @error('type') is-invalid @enderror">
                            <option value="">Select Type</option>
                            <option value="fixed" {{ $subCategory->type == 'fixed' ? 'selected' : '' }}>Fixed</option>
                            <option value="percentage" {{ $subCategory->type == 'percentage' ? 'selected' : '' }}>Percentage</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>


                <div class="tm-booking-btn-wrapper" style="justify-content: start;">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('subcategories.index') }}" class="btn btn-danger">Cancel</a>
                </div>
            </form>
        </div>
    </main>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#name').select2();
        });
    </script>
@endpush
