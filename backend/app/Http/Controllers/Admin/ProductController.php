<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Product::create($this->validatedData($request));

        return redirect()->route('admin.products.index')->with('status', 'Product created.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->validatedData($request, $product));

        return redirect()->route('admin.products.index')->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Product deleted.');
    }

    private function validatedData(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:products,slug,' . ($product?->id ?? 'NULL')],
            'category' => ['required', 'string', 'max:255'],
            'designer' => ['required', 'string', 'max:255'],
            'certification' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0', 'max:9999'],
            'image' => [$product ? 'nullable' : 'required_without:image_upload', 'string', 'max:255'],
            'image_upload' => [$product ? 'nullable' : 'required_without:image', 'image', 'mimes:jpg,jpeg,png,webp,gif,svg', 'max:4096'],
            'material' => ['required', 'string', 'max:255'],
            'dimensions' => ['required', 'string', 'max:255'],
        ]);

        $data['slug'] = filled($data['slug'] ?? null) ? $data['slug'] : Str::slug($data['name']);
        unset($data['image_upload']);

        if ($request->hasFile('image_upload')) {
            $data['image'] = $this->storeProductImage($request);
        } elseif ($product && blank($data['image'] ?? null)) {
            $data['image'] = $product->image;
        }

        return $data;
    }

    private function storeProductImage(Request $request): string
    {
        $file = $request->file('image_upload');
        $extension = $file->getClientOriginalExtension() ?: $file->extension();
        $filename = Str::slug($request->input('name')) . '-' . Str::random(8) . '.' . strtolower($extension);
        $destination = public_path('images');

        File::ensureDirectoryExists($destination);
        $file->move($destination, $filename);

        return $filename;
    }
}
