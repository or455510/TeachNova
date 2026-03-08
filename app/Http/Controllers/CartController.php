<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $items = [];
        $subtotal = 0;

        if (!empty($cart)) {
            $products = Products::whereIn('id', array_keys($cart))->get()->keyBy('id');

            foreach ($cart as $productId => $row) {
                if (!isset($products[$productId])) continue;

                $product = $products[$productId];
                $qty = max(1, (int)($row['qty'] ?? 1));

                $line = $product->price * $qty;
                $subtotal += $line;

                $items[] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' => $product->main_image,
                    'qty' => $qty,
                    'line_total' => $line,
                ];
            }
        }

        return view('cart', compact('items','subtotal'));
    }

    public function add(Request $request, Products $product)
    {
        $qty = max(1, (int)$request->input('quantity', 1));
        $cart = $request->session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty'] += $qty;
        } else {
            $cart[$product->id] = ['qty' => $qty];
        }

        $request->session()->put('cart', $cart);

        // هنحدث Cookie فيها cart_count
        $count = array_sum(array_map(fn($r)=> (int)$r['qty'], $cart));

        return back()
            ->with('success', 'Added to cart')
            ->cookie('cart_count', $count, 60 * 24 * 30); // 30 يوم
    }

    public function update(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $qtys = $request->input('qty', []); // [product_id => qty]

        foreach ($qtys as $productId => $qty) {
            $qty = (int)$qty;
            if ($qty <= 0) {
                unset($cart[$productId]);
            } else {
                $cart[$productId]['qty'] = $qty;
            }
        }

        $request->session()->put('cart', $cart);

        $count = array_sum(array_map(fn($r)=> (int)$r['qty'], $cart));

        return back()
            ->with('success','Cart updated')
            ->cookie('cart_count', $count, 60 * 24 * 30);
    }

    public function remove(Request $request, Products $product)
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        $count = array_sum(array_map(fn($r)=> (int)$r['qty'], $cart));

        return back()
            ->with('success','Removed')
            ->cookie('cart_count', $count, 60 * 24 * 30);
    }

    public function clear(Request $request)
    {
        $request->session()->forget('cart');

        return back()
            ->with('success','Cart cleared')
            ->cookie('cart_count', 0, 60 * 24 * 30);
    }
}
