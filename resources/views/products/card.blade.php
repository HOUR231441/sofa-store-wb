@php
    $imagePath = 'images/' . $product->image;
    $fallbackImage = preg_replace('/sofa(\d+)\.png$/', 'sofa-$1.svg', $imagePath);
    $resolvedImage = file_exists(public_path($imagePath)) ? $imagePath : $fallbackImage;
@endphp

<article class="product-card">
    <a href="{{ route('sofas.show', $product) }}">
        <img src="{{ asset($resolvedImage) }}" alt="{{ $product->name }}">
        <div class="product-info">
            <p>{{ $product->category }} / {{ $product->designer }}</p>
            <h3>{{ $product->name }}</h3>
            <div class="product-meta">
                <span>${{ number_format($product->price, 0) }}</span>
                <small>
                    @if($product->stock > 0)
                        {{ $product->stock }} left
                    @else
                        Sold out
                    @endif
                </small>
            </div>
        </div>
    </a>
</article>
