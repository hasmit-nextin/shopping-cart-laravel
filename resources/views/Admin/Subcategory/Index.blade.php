@extends('Admin.Layouts.App')

@section('content')
<div class="container">
    <h1>Subcategory List</h1>
    <a href="/Admin/Subcategories/Add" class="btn btn-success mb-3">Add Subcategory</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Category</th>
                <th>Subcategory Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subcategories as $sub)
            <tr>
                <td>{{ $sub->subcategory_id }}</td>
                <td>{{ $sub->category->name ?? 'N/A' }}</td>
                <td>{{ $sub->name }}</td>
                <td>{{ $sub->description }}</td>
                <td>
                    <a href="/Admin/Subcategories/Edit/{{ $sub->subcategory_id }}" class="btn btn-primary btn-sm">Edit</a>
                    <button class="btn btn-danger btn-sm delete-subcategory" data-id="{{ $sub->subcategory_id }}">Delete</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $subcategories->links() }}
</div>
@endsection

@section('scripts')
<script src="{{ asset('request/Subcategory.js') }}"></script>
@endsection
