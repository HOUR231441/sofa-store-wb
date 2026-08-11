@extends('layouts.admin')

@section('title', 'Edit Product | LK Sofa Admin')

@section('content')
<section class="admin-head">
    <div>
        <p class="eyebrow">Catalog</p>
        <h1>Edit Product</h1>
    </div>
    <a class="btn btn-ghost" href="{{ route('sofas.show', $product) }}">View Product</a>
</section>

<div class="admin-panel">
    <form class="admin-form" method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.products.partials.form')
        <button class="btn" type="submit">Save Changes</button>
    </form>
</div>
@endsection
