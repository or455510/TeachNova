<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Category;
use App\Models\Products;
use App\Models\reviews;

class successController extends Controller
{

    public function success(Order $order)
    {
        $categories = Category::withCount('products')->get();
        $products   = Products::with('category')->get();
        $reviews    = reviews::latest()->get();

        return view('index', compact('categories', 'products', 'reviews', 'order'));
    }
}
