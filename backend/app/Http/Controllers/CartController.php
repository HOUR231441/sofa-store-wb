<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        return view('cart.index', $this->cartViewData($request));
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        if (! $product->inStock()) {
            return back()->with('status', $product->name . ' is sold out.');
        }

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:' . min(20, $product->stock)],
        ]);

        $cart = $request->session()->get('cart', []);
        $productId = (string) $product->id;
        $cart[$productId] = min(($cart[$productId] ?? 0) + $data['quantity'], min(20, $product->stock));

        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with([
            'status' => $product->name . ' added to cart.',
            'cart_notification' => [
                'product_name' => $product->name,
                'quantity' => $data['quantity'],
            ],
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:' . min(20, max($product->stock, 0))],
        ]);

        $cart = $request->session()->get('cart', []);
        $productId = (string) $product->id;

        if ($data['quantity'] === 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $data['quantity'];
        }

        $request->session()->put('cart', $cart);

        return back()->with('status', 'Cart updated.');
    }

    public function remove(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[(string) $product->id]);
        $request->session()->put('cart', $cart);

        return back()->with('status', 'Item removed.');
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $cartData = $this->cartViewData($request);

        if ($cartData['items']->isEmpty()) {
            return redirect()->route('cart.index')->with('status', 'Your cart is empty.');
        }

        if ($message = $this->stockErrorMessage($cartData['items'])) {
            return redirect()->route('cart.index')->with('status', $message);
        }

        return view('cart.checkout', $cartData);
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $cartData = $this->cartViewData($request);

        if ($cartData['items']->isEmpty()) {
            return redirect()->route('cart.index')->with('status', 'Your cart is empty.');
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:40'],
            'shipping_address' => ['required', 'string', 'max:3000'],
            'notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $order = DB::transaction(function () use ($request, $data, $cartData) {
            $order = Order::create([
                ...$data,
                'user_id' => $request->user()->id,
                'subtotal' => $cartData['subtotal'],
            ]);

            foreach ($cartData['items'] as $item) {
                $product = Product::whereKey($item['product']->id)->lockForUpdate()->firstOrFail();

                if ($product->stock < $item['quantity']) {
                    throw new \RuntimeException($product->name . ' has only ' . $product->stock . ' left.');
                }

                $product->decrement('stock', $item['quantity']);

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_slug' => $product->slug,
                    'unit_price' => $product->price,
                    'quantity' => $item['quantity'],
                    'line_total' => $item['line_total'],
                ]);
            }

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()->route('orders.thank-you', $order)->with('status', 'Your order has been placed.');
    }

    public function thankYou(Request $request, Order $order): View
    {
        abort_unless(
            $order->user_id === $request->user()->id || $request->user()->is_admin,
            403
        );

        return view('cart.thank-you', [
            'order' => $order->load('items'),
        ]);
    }

    private function cartViewData(Request $request): array
    {
        $cart = $request->session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        $items = collect($cart)->map(function (int $quantity, string $productId) use ($products) {
            $product = $products->get((int) $productId);

            if (! $product) {
                return null;
            }

            return [
                'product' => $product,
                'quantity' => min($quantity, max($product->stock, 0)),
                'line_total' => min($quantity, max($product->stock, 0)) * (float) $product->price,
            ];
        })->filter(fn ($item) => $item && $item['quantity'] > 0)->values();

        return [
            'items' => $items,
            'subtotal' => $items->sum('line_total'),
            'cartCount' => $items->sum('quantity'),
        ];
    }

    private function stockErrorMessage($items): ?string
    {
        foreach ($items as $item) {
            if ($item['product']->stock < $item['quantity']) {
                return $item['product']->name . ' has only ' . $item['product']->stock . ' left.';
            }
        }

        return null;
    }
}
