@extends('layouts.app')
@section('title', 'Sofas | LK Sofa')
@section('content')
<section class="page-head">
    <p class="eyebrow">{{ __('app.products_label') }}</p>
    <h1>{{ __('app.find_your_sofa') }}</h1>
    <p>{{ __('app.catalog_intro') }}</p>
    <div class="tabs">
        <a @class(['active' => !request('category')]) href="{{ route('sofas.index') }}">{{ __('app.view_all') }}</a>
        <a @class(['active' => request('category') === 'Indoor']) href="{{ route('sofas.index', ['category' => 'Indoor']) }}">{{ __('app.indoor') }}</a>
        <a @class(['active' => request('category') === 'Outdoor']) href="{{ route('sofas.index', ['category' => 'Outdoor']) }}">{{ __('app.outdoor') }}</a>
    </div>
</section>
<section class="catalog-wrap">
    <aside class="filters">
        <form method="GET">
            <label>{{ __('app.category') }}</label>
            <select name="category">
                <option value="">{{ __('app.view_all') }}</option>
                <option value="Indoor" @selected(request('category') === 'Indoor')>{{ __('app.indoor') }}</option>
                <option value="Outdoor" @selected(request('category') === 'Outdoor')>{{ __('app.outdoor') }}</option>
            </select>
            <label>{{ __('app.designer') }}</label>
            <select name="designer">
                <option value="">{{ __('app.view_all') }}</option>
                @foreach($designers as $designer)
                    <option value="{{ $designer }}" @selected(request('designer') === $designer)>{{ $designer }}</option>
                @endforeach
            </select>
            <label>Certification</label>
            <select name="certification">
                <option value="">{{ __('app.view_all') }}</option>
                @foreach($certifications as $certification)
                    <option value="{{ $certification }}" @selected(request('certification') === $certification)>{{ $certification }}</option>
                @endforeach
            </select>
            <button class="btn" type="submit">{{ __('app.apply_filter') }}</button>
            <a class="reset-link" href="{{ route('sofas.index') }}">{{ __('app.reset') }}</a>
        </form>
    </aside>
    <div>
        <div class="catalog-bar">
            <span>{{ __('app.sofas_found', ['count' => $products->count()]) }}</span>
            <span>Showing curated LK Sofa catalogue</span>
        </div>
        <div class="grid product-grid" id="productGrid">
            @forelse($products as $product)
                @include('products.card', ['product' => $product])
            @empty
                <div class="empty-state">
                    <h2>No sofa found</h2>
                    <p>Try clearing one filter or browsing the full collection.</p>
                    <a class="btn" href="{{ route('sofas.index') }}">View all sofas</a>
                </div>
            @endforelse
        </div>
        @if($products->count() > 6)
            <button class="load-more" id="loadMore" type="button">{{ __('app.view_all_link') }}</button>
        @endif
    </div>
</section>
@endsection
