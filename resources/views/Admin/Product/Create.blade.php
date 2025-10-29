@extends('Admin.Layouts.App')

@section('content')
<div class="container">
    <h1>Add Product</h1>

    <form id="Product-Form" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="subcategory_id" class="form-label">Subcategory</label>
            <select name="subcategory_id" id="subcategory_id" class="form-control" required>
                <option value="">Select Subcategory</option>
                @foreach($subcategories as $sub)
                    <option value="{{ $sub->subcategory_id }}">{{ $sub->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Product Name</label>
            <input type="text" id="name" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            <input type="file" id="image" name="image" class="form-control">
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" step="0.01" id="price" name="price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="material" class="form-label">Material</label>
            <input type="text" id="material" name="material" class="form-control">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
        <a href="/Admin/Products" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection

@section('scripts')
<script src="{{ asset('request/Product.js') }}"></script>
@endsection
