<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Products;
use App\Models\reviews;

class reviewsController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'product_id' => 'required|integer|exists:products,id',
            'content' => 'required|string',
        ]);

        reviews::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'product_id' => $request->input('product_id'),
            'content' => $request->input('content'),
        ]);

        return redirect()->route('product.show', [
            'id' => $request->input('product_id')
        ])
            ->with('success', 'Review submitted successfully!');
    }
}
