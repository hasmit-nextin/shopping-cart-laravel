@extends('Admin.Layouts.App')

@section('content')
<div class="container">
    <h1>Edit Subcategory</h1>

    <form id="Subcategory-Edit-Form" data-id="{{ $subcategory->subcategory_id }}">
        @csrf
        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select name="category_id" id="category_id" class="form-control" required>
                @foreach($categories as $category)
                <option value="{{ $category->category_id }}" {{ $subcategory->category_id == $category->category_id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Subcategory Name</label>
            <input type="text" id="name" name="name" value="{{ $subcategory->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" class="form-control">{{ $subcategory->description }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="/Admin/Subcategories" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection

@section('scripts')
<script src="{{ asset('request/Subcategory.js') }}"></script>
@endsection
