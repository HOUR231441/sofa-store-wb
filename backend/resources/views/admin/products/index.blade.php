@extends('layouts.admin')

@section('title', 'Products | LK Sofa Admin')

@section('content')
<section class="admin-head">
    <div>
        <p class="eyebrow">Catalog</p>
        <h1>Products</h1>
    </div>
    <a class="btn" href="{{ route('admin.products.create') }}">Add Product</a>
</section>

<div class="admin-panel">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Designer</th>
                <th>Price</th>
                <th>Stock</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td><strong>{{ $product->name }}</strong><span>{{ $product->slug }}</span></td>
                    <td>{{ $product->category }}</td>
                    <td>{{ $product->designer }}</td>
                    <td>${{ number_format($product->price, 0) }}</td>
                    <td>
                        @if($product->stock > 0)
                            <span class="status-pill">{{ $product->stock }} left</span>
                        @else
                            <span class="status-pill status-danger">Sold out</span>
                        @endif
                    </td>
                    <td class="table-actions">
                        <a href="{{ route('admin.products.edit', $product) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $products->links() }}
</div>
@endsection
