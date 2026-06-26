@extends('Dashbord.layout')

@section('title', 'TechNova Admin - Products')
@section('page-title', 'Products Management')

@section('content')
    <section class="tn-card tn-card-pad" style="margin-bottom: 18px;">
        <div class="tn-toolbar">
            <div>
                <h2 class="tn-section-title" style="margin-bottom: 4px;">Product Catalog</h2>
                <p class="tn-muted" style="margin: 0;">Manage electronics inventory, pricing, images, and stock levels.</p>
            </div>
            <form class="tn-filter-form" method="GET" action="{{ route('admin.products.index') }}">
                <input class="tn-input" type="search" name="search" placeholder="Search products..." value="{{ request('search') }}">
                <select class="tn-select" name="category">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <button class="tn-btn tn-btn-primary" type="submit"><i class="fa-solid fa-filter"></i> Filter</button>
            </form>
        </div>

        <div class="tn-table-wrap">
            <table class="tn-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td><img class="tn-thumb" src="{{ $product->image_url }}" alt="{{ $product->name }}"></td>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                <div class="tn-muted">{{ \Illuminate\Support\Str::limit($product->description, 70) }}</div>
                            </td>
                            <td>{{ $product->category?->name ?? 'Uncategorized' }}</td>
                            <td>${{ number_format($product->price, 2) }}</td>
                            <td>
                                <span class="tn-badge {{ $product->stock <= 5 ? 'tn-badge-low' : 'tn-badge-ok' }}">
                                    {{ $product->stock }} in stock
                                </span>
                            </td>
                            <td>{{ $product->created_at?->format('M d, Y') }}</td>
                            <td>
                                <div class="tn-actions">
                                    <a class="tn-btn tn-btn-soft" href="{{ route('product.show', $product) }}" target="_blank">
                                        <i class="fa-solid fa-eye"></i>
                                        View
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="tn-btn tn-btn-danger" type="submit">
                                            <i class="fa-solid fa-trash"></i>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"><div class="tn-empty">No products found.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="tn-pagination">{{ $products->links() }}</div>
    </section>

    <section class="tn-card tn-card-pad">
        <h2 class="tn-section-title">Add New Product</h2>
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="tn-form-grid">
                <div class="tn-form-field">
                    <label for="name">Product Name</label>
                    <input class="tn-input" id="name" type="text" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="tn-form-field">
                    <label for="category_id">Category</label>
                    <select class="tn-select" id="category_id" name="category_id" required>
                        <option value="">Choose category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="tn-form-field">
                    <label for="price">Price</label>
                    <input class="tn-input" id="price" type="number" min="0" step="0.01" name="price" value="{{ old('price') }}" required>
                </div>
                <div class="tn-form-field">
                    <label for="stock">Stock Quantity</label>
                    <input class="tn-input" id="stock" type="number" min="0" step="1" name="stock" value="{{ old('stock', 0) }}">
                </div>
                <div class="tn-form-field full">
                    <label for="description">Description</label>
                    <textarea class="tn-textarea" id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                </div>
                <div class="tn-form-field full">
                    <label for="main_image">Product Image</label>
                    <input class="tn-input" id="main_image" type="file" name="main_image" accept="image/jpeg,image/png,image/webp" required>
                    <img id="imagePreview" class="tn-upload-preview" src="{{ asset('assets/img/products/default-electronics.jpg') }}" alt="Image preview">
                </div>
            </div>
            <div style="margin-top: 18px;">
                <button class="tn-btn tn-btn-primary" type="submit">
                    <i class="fa-solid fa-plus"></i>
                    Create Product
                </button>
            </div>
        </form>
    </section>
@endsection

@push('scripts')
    <script>
        document.getElementById('main_image')?.addEventListener('change', function (event) {
            const [file] = event.target.files;
            if (!file) return;

            document.getElementById('imagePreview').src = URL.createObjectURL(file);
        });
    </script>
@endpush
