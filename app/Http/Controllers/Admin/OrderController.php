<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Category;
use App\Models\Products;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index()
    {

        $orders = Order::with(['items.product'])->latest()->get();

        $statuses = [
            'تم الطلب',
            'يتم التجهيز',
            'في انتظار الشحن',
            'تم الشحن',
            'في الطريق اليك',
            'تم الاستلام',
            'لا يرد',
            'تم التأجيل',
            'عنوان خاطيء',
            'تم الالغاء',
            'تم الارجاع',
        ];

        $counts = [
            'all' => Order::count(),
            'تم الطلب' => Order::where('status', 'تم الطلب')->count(),
            'يتم التجهيز' => Order::where('status', 'يتم التجهيز')->count(),
            'في انتظار الشحن' => Order::where('status', 'في انتظار الشحن')->count(),
            'تم الشحن' => Order::where('status', 'تم الشحن')->count(),
            'في الطريق اليك' => Order::where('status', 'في الطريق اليك')->count(),
            'تم الاستلام' => Order::where('status', 'تم الاستلام')->count(),
            'لا يرد' => Order::where('status', 'لا يرد')->count(),
            'تم التأجيل' => Order::where('status', 'تم التأجيل')->count(),
            'عنوان خاطيء' => Order::where('status', 'عنوان خاطيء')->count(),
            'تم الالغاء' => Order::where('status', 'تم الالغاء')->count(),
            'تم الارجاع' => Order::where('status', 'تم الارجاع')->count(),
        ];

        return view('Dashbord.index', compact('orders', 'statuses', 'counts'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => ['required', 'string', 'max:255'],
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.orders.index')
            ->with('success', 'successfully updated order status');
    }

    public function showCategories()
    {
        $categories = Category::latest()->get();

        return view('Dashbord.elaksam', compact('categories'));
    }

    public function createCategory(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);


        Category::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'successfully created category');
    }

    public function destroyCategory(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'successfully deleted category');
    }

    public function showProducts()
    {
        $categories = Category::latest()->get();
        $products = Products::with('category')->latest()->get();

        return view('Dashbord.add_product', compact('products', 'categories'));
    }

    public function createProduct(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'old_price' => ['nullable', 'numeric', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'main_image' => ['required', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:2048'],
        ]);

        $imagePath = null;

        if ($request->hasFile('main_image')) {
            $imagePath = $request->file('main_image')->store('products', 'public');
        }

        Products::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'old_price' => $request->old_price,
            'category_id' => $request->category_id,
            'main_image' => $imagePath,
        ]);

        ProductImage::create([
            'product_id' => Products::latest()->first()->id,
            'path' => $imagePath,
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'saccessfully created product');
    }

    public function destroyProduct(Products $product)
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'successfully deleted product');
    }
}
