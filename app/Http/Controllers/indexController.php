<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Products;
use App\Models\reviews;
use Illuminate\Http\Request;

class indexController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();
        $reviews = reviews::latest()->get();
        $products = Products::with('category')->get();

        return view('index', compact('categories', 'products', 'reviews'));
    }

    public function show($id)
    {
        $products = Products::with('category')->findOrFail($id);

        $categories = Category::withCount('products')->get();

        $reviews = reviews::where('product_id', $products->id)->latest()->get();

        $relatedProducts = Products::with('category')
            ->where('category_id', $products->category_id)
            ->where('id', '!=', $products->id)
            ->latest()
            ->take(5)
            ->get();

        return view('shop-detail', compact('products', 'categories', 'reviews', 'relatedProducts'));
    }

    public function shop(Request $request)
{
    $categories = Category::withCount('products')->get();

    $query = Products::with('category');

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
              ->orWhere('description', 'like', '%' . $search . '%');
        });
    }

    if ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }

    if ($request->filled('sort')) {
        switch ($request->sort) {
            case 'latest':
                $query->latest();
                break;

            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;

            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;

            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;

            default:
                $query->latest();
                break;
        }
    } else {
        $query->latest();
    }

    $products = $query->paginate(9)->withQueryString();

    return view('shop', compact('products', 'categories'));
}
    public function search(Request $request)
    {
        $search = $request->search;

        $categories = Category::withCount('products')->get();

        $products = Products::with('category')
            ->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('shop', compact('products', 'categories'));
    }
}
