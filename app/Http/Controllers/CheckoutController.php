<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Products;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;

class CheckoutController extends Controller
{
    private function normalizeCartItems(array $cart): array
    {
        /**
         * ندعم كذا شكل للكارت:
         * 1) [ 4 => 2, 3 => 1 ]  (productId => qty)
         * 2) [ 4 => ['qty'=>2], 3 => ['qty'=>1] ]
         * 3) [ ['product_id'=>4,'qty'=>2], ... ]
         * 4) [ 4 => ['quantity'=>2], ... ]
         */

        if (empty($cart)) return [];

        $ids = [];
        $qtyMap = [];

        foreach ($cart as $key => $val) {
            // case: productId => qty
            if (is_numeric($key) && (is_numeric($val) || is_string($val))) {
                $id = (int)$key;
                $qty = (int)$val;
                $ids[] = $id;
                $qtyMap[$id] = max(1, $qty);
                continue;
            }

            // case: productId => ['qty'=>..] أو ['quantity'=>..]
            if (is_numeric($key) && is_array($val)) {
                $id = (int)$key;
                $qty = (int)($val['qty'] ?? $val['quantity'] ?? 1);
                $ids[] = $id;
                $qtyMap[$id] = max(1, $qty);
                continue;
            }

            // case: ['product_id'=>..,'qty'=>..]
            if (is_array($val)) {
                $id = (int)($val['product_id'] ?? $val['id'] ?? 0);
                if ($id > 0) {
                    $qty = (int)($val['qty'] ?? $val['quantity'] ?? 1);
                    $ids[] = $id;
                    $qtyMap[$id] = max(1, $qty);
                }
            }
        }

        $ids = array_values(array_unique($ids));
        if (empty($ids)) return [];

        $products = Products::whereIn('id', $ids)->get()->keyBy('id');

        $items = [];
        foreach ($ids as $id) {
            $p = $products->get($id);
            if (!$p) continue;

            $qty = $qtyMap[$id] ?? 1;

            $items[] = [
                'product_id' => $p->id,
                'name'       => $p->name,
                'price'      => (float)$p->price,
                'qty'        => (int)$qty,
                'image'      => $p->image_url,
            ];
        }

        return $items;
    }

    public function index(Request $request)
    {
        $cart = session('cart', []);
        $items = $this->normalizeCartItems($cart);

        if (empty($items)) {
            return redirect()->route('cart.index')->with('success', 'Cart is empty');
        }

        $subtotal = collect($items)->sum(fn($i) => ((float)$i['price']) * ((int)$i['qty']));
        $shipping = 3.00;
        $total = $subtotal + $shipping;

        return view('chackout', compact('items', 'subtotal', 'shipping', 'total'));
    }


public function placeOrder(Request $request)
{
    $cart = session('cart', []);
    $items = $this->normalizeCartItems($cart);

    if (empty($items)) {
        return redirect()->route('cart.index')->with('success', 'Cart is empty');
    }

    $request->validate([
        'first_name'     => ['required','string','max:255'],
        'phone'          => ['required','string','max:50'],
        'city'           => ['required','string','max:255'],
        'address'        => ['required','string'],
        'payment_method' => ['required','in:bank,check,cod,paypal'],
        'shipping'       => ['required','in:0,8,15'],
    ]);

    $subtotal = collect($items)->sum(fn($i) => ((float)$i['price']) * ((int)$i['qty']));
    $shipping = (float) $request->input('shipping');
    $total    = $subtotal + $shipping;

    $order = DB::transaction(function () use ($request, $items, $subtotal, $shipping, $total) {

        $order = Order::create([
            'user_id'        => Auth::id(),
            'status'         => 'pending',
            'subtotal'       => $subtotal,
            'shipping'       => $shipping,
            'total'          => $total,
            'name'           => $request->first_name,
            'phone'          => $request->phone,
            'city'           => $request->city,
            'address'        => $request->address,
            'payment_method' => $request->payment_method,
        ]);

foreach ($items as $item) {
    $order->items()->create([
        'product_id' => $item['product_id'],
        'price'      => $item['price'],
        'qty'        => $item['qty'],
        'total'      => $item['price'] * $item['qty'], // اسم العمود عندك total
    ]);
}

        return $order;
    });

    session()->forget('cart');
    Cookie::queue(Cookie::forget('cart_count'));

    return redirect()->route('home')->with('success', 'Order placed successfully.');
}
}
