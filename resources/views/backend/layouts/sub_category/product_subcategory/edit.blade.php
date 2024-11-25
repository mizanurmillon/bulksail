@extends('backend.app')
@push('style')

@endpush

@section('title', 'Product Category Edit Page')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-lg-9 col-md-4 order-1 m-auto">
        <div class="row">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Product Category Name</h4>
                    <form action="{{ route('product_subcategories.update', $subcategory->id) }}" method="POST" class="mt-4">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-4">
                            <label for="name" class="form-lable">Category Name <span class="text-danger">*</span></span></label>
                            <select name="product_category_id" id="product_category_id" class="form-control @error('product_category_id') is-invalid @enderror">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ $category->id == $subcategory->product_category_id ? 'selected' : '' }}>{{ $category->category_name }}</option>
                                @endforeach
                            </select>
                            @error('product_category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="name" class="form-lable">SubCategory Name <span class="text-danger">*</span></span></label>
                            <input type="text" id="name" class="form-control @error('subcategory_name') is-invalid @enderror" name="subcategory_name" value="{{ $subcategory->sub_category_name }}">
                            @error('subcategory_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('product_subcategories.index') }}" class="btn btn-danger">Cancel</a>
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
