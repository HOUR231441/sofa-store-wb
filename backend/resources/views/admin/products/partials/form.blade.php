<div class="admin-form-grid">
    <div>
        <label for="name">Name</label>
        <input id="name" name="name" value="{{ old('name', $product->name) }}" required>
        @error('name')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="slug">Slug</label>
        <input id="slug" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="Auto generated when empty">
        @error('slug')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="category">Category</label>
        <select id="category" name="category" required>
            @foreach(['Indoor', 'Outdoor'] as $category)
                <option value="{{ $category }}" @selected(old('category', $product->category) === $category)>{{ $category }}</option>
            @endforeach
        </select>
        @error('category')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="designer">Designer</label>
        <input id="designer" name="designer" value="{{ old('designer', $product->designer) }}" required>
        @error('designer')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="certification">Certification</label>
        <input id="certification" name="certification" value="{{ old('certification', $product->certification) }}">
        @error('certification')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="price">Price</label>
        <input id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price', $product->price) }}" required>
        @error('price')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="stock">Stock left</label>
        <input id="stock" name="stock" type="number" min="0" max="9999" value="{{ old('stock', $product->stock ?? 10) }}" required>
        @error('stock')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div class="admin-form-wide product-upload-field">
        <label for="image_upload">Product photo</label>
        @if($product->image)
            <div class="product-upload-preview">
                <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name ?: 'Current product photo' }}">
                <span>Current: {{ $product->image }}</span>
            </div>
        @endif
        <input id="image_upload" name="image_upload" type="file" accept="image/png,image/jpeg,image/webp,image/gif,image/svg+xml">
        <small>Upload JPG, PNG, WebP, GIF, or SVG up to 4 MB.</small>
        @error('image_upload')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="image">Image filename</label>
        <input id="image" name="image" value="{{ old('image', $product->image) }}" placeholder="Optional when uploading a photo">
        @error('image')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="dimensions">Dimensions</label>
        <input id="dimensions" name="dimensions" value="{{ old('dimensions', $product->dimensions) }}" required>
        @error('dimensions')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div class="admin-form-wide">
        <label for="material">Material</label>
        <input id="material" name="material" value="{{ old('material', $product->material) }}" required>
        @error('material')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div class="admin-form-wide">
        <label for="description">Description</label>
        <textarea id="description" name="description" required>{{ old('description', $product->description) }}</textarea>
        @error('description')<p class="field-error">{{ $message }}</p>@enderror
    </div>
</div>
