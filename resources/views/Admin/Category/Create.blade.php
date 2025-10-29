@extends('Admin.Layouts.App')

@section('content')
<div class="container">
    <h1>Add Category</h1>

<form id="Category-Form">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">Category Name</label>
        <input type="text" id="name" name="name" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Save</button>
    <a href="/Admin/Categories" class="btn btn-secondary">Cancel</a>
</form>

</div>


@endsection
@section('scripts')
<script src="{{ asset('request/Category.js') }}"></script>
@endsection
