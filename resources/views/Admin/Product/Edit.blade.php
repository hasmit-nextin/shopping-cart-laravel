@extends('Admin.Layouts.App')

@section('content')
<div class="container">
    <h1>Edit Product</h1>

    <form id="Product-Edit-Form" data-id="{{ $product->product_id }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="subcategory_id" class="form-label">Subcategory</label>
            <select name="subcategory_id" id="subcategory_id" class="form-control" required>
                @foreach($subcategories as $sub)
                    <option value="{{ $sub->subcategory_id }}" {{ $product->subcategory_id == $sub->subcategory_id ? 'selected' : '' }}>
                        {{ $sub->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Product Name</label>
            <input type="text" id="name" name="name" value="{{ $product->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            @if($product->image)
                <div><img src="{{ asset('storage/products/'.$product->image) }}" alt="img" style="height:80px;"></div>
            @endif
            <input type="file" id="image" name="image" class="form-control">
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" step="0.01" id="price" name="price" value="{{ $product->price }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="material" class="form-label">Material</label>
            <input type="text" id="material" name="material" value="{{ $product->material }}" class="form-control">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" class="form-control">{{ $product->description }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="/Admin/Products" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection

@section('scripts')
<script src="{{ asset('request/Product.js') }}"></script>
@endsection
