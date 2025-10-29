@extends('Admin.Layouts.App')

@section('content')
<div class="container">
    <h1>Categories</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="/Admin/Categories/Add" class="btn btn-primary mb-3">Add Category</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Category ID</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($categories as $index => $category)
            <tr>
                <td>{{ $index + $categories->firstItem() }}</td>
                <td>{{ $category->category_id }}</td>
                <td>{{ $category->name }}</td>
                <td>
                    <a href="/Admin/Categories/Edit/{{ $category->category_id }}" class="btn btn-sm btn-warning">Edit</a>
                    <button class="btn btn-sm btn-danger delete-category" data-id="{{ $category->category_id }}">Delete</button>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">No categories found.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $categories->links() }}
</div>

@endsection
@section('scripts')
<script src="{{ asset('request/Category.js') }}"></script>
@endsection
