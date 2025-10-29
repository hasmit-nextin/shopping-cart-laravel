@extends('Admin.Layouts.App')

@section('content')
<div class="container">
    <h1>Products</h1>

    <a href="/Admin/Products/Add" class="btn btn-primary mb-3">Add Product</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Product ID</th>
                <th>Subcategory</th>
                <th>Name</th>
                <th>Image</th>
                <th>Price</th>
                <th>Material</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $index => $p)
            <tr>
                <td>{{ $index + $products->firstItem() }}</td>
                <td>{{ $p->product_id }}</td>
                <td>{{ $p->subcategory->name ?? 'N/A' }}</td>
                <td>{{ $p->name }}</td>
                <td>
                    @if($p->image)
                        <img src="{{ asset('storage/products/'.$p->image) }}" alt="img" style="height:50px;">

                    @endif
                </td>
                <td>{{ number_format($p->price, 2) }}</td>
                <td>{{ $p->material }}</td>
                <td>
                    <a href="/Admin/Products/Edit/{{ $p->product_id }}" class="btn btn-sm btn-warning">Edit</a>
                    <button class="btn btn-sm btn-danger delete-product" data-id="{{ $p->product_id }}">Delete</button>
                </td>
            </tr>
            @empty
            <tr><td colspan="8">No products found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $products->links() }}
</div>
@endsection

@section('scripts')
<script src="{{ asset('request/Product.js') }}"></script>
@endsection
