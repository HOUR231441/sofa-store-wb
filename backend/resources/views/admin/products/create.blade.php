@extends('layouts.admin')

@section('title', 'Add Product | LK Sofa Admin')

@section('content')
<section class="admin-head">
    <div>
        <p class="eyebrow">Catalog</p>
        <h1>Add Product</h1>
    </div>
</section>

<div class="admin-panel">
    <form class="admin-form" method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.products.partials.form')
        <button class="btn" type="submit">Create Product</button>
    </form>
</div>
@endsection
