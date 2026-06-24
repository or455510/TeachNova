@extends('layout.app')

@section('content')
<style>
    .fruite-item{height:100%;display:flex;flex-direction:column;overflow:hidden;background:#fff}
    .fruite-img{width:100%;height:230px;overflow:hidden;background:#f8fafc}
    .fruite-img img{width:100%;height:100%;object-fit:contain;display:block;padding:18px}
    .fruite-item .p-4{flex:1;display:flex;flex-direction:column}
    .fruite-item h4{font-size:20px;min-height:48px;margin-bottom:10px}
    .fruite-item p{flex-grow:1;margin-bottom:15px;overflow:hidden;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical}
    .fruite-item .btn{white-space:nowrap}
    .pagination nav{width:100%;display:flex;justify-content:center}
    .pagination .pagination{display:flex!important;flex-direction:row!important;justify-content:center;align-items:center;flex-wrap:wrap;gap:6px;margin:0;padding:0}
    .pagination .pagination li{list-style:none}
    .pagination .pagination .page-link{color:#0ea5e9;border-radius:40px!important;border:1px solid #0ea5e9;padding:10px 16px;box-shadow:none!important}
    .pagination .pagination .page-link:hover,.pagination .pagination .page-item.active .page-link{background-color:#0ea5e9;color:#fff;border-color:#0ea5e9}
    .shop-filter-form .form-control,.shop-filter-form .form-select{border-radius:10px}
</style>

<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Shop Electronics</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item active text-white">Shop</li>
    </ol>
</div>

<div class="container-fluid fruite py-5">
    <div class="container py-5">
        <h1 class="mb-4">Explore TechNova Devices</h1>

        <form action="{{ route('shop.index') }}" method="GET" class="shop-filter-form">
            <div class="row g-4">
                <div class="col-lg-12">
                    <div class="row g-4 mb-4">
                        <div class="col-xl-4">
                            <div class="input-group w-100 mx-auto d-flex">
                                <input type="search" name="search" class="form-control p-3" placeholder="Search electronics" value="{{ request('search') }}">
                                <button type="submit" class="input-group-text p-3 border-0 bg-secondary text-white"><i class="fa fa-search"></i></button>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <select name="category" class="form-select p-3" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xl-4">
                            <select name="sort" class="form-select p-3" onchange="this.form.submit()">
                                <option value="">Default Sorting</option>
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price Low To High</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price High To Low</option>
                                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name A-Z</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-lg-4 col-xl-3">
                            <div class="row g-4 fruite">
                                <div class="col-lg-12">
                                    <div class="mb-4">
                                        <h4>Categories</h4>
                                        <ul class="list-unstyled fruite-categorie">
                                            @foreach ($categories as $category)
                                                @php
                                                    $icon = match ($category->name) {
                                                        'Smartphones' => 'fa-mobile-alt',
                                                        'Laptops' => 'fa-laptop',
                                                        'Tablets' => 'fa-tablet-alt',
                                                        'Smart Watches' => 'fa-clock',
                                                        'Headphones' => 'fa-headphones',
                                                        'Gaming' => 'fa-gamepad',
                                                        'Computer Hardware' => 'fa-microchip',
                                                        default => 'fa-plug',
                                                    };
                                                @endphp
                                                <li>
                                                    <div class="d-flex justify-content-between fruite-name">
                                                        <a href="{{ route('shop.index', array_merge(request()->query(), ['category' => $category->id])) }}">
                                                            <i class="fas {{ $icon }} me-2"></i>{{ $category->name }}
                                                        </a>
                                                        <span>({{ $category->products_count ?? 0 }})</span>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="position-relative tech-side-banner">
                                        <img src="{{ asset('img/products/banner-tech.svg') }}" class="img-fluid w-100 rounded" alt="TechNova electronics deals">
                                        <div class="position-absolute" style="top: 50%; right: 18px; transform: translateY(-50%);">
                                            <h3 class="text-white fw-bold">Premium<br>Tech<br>Deals</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-8 col-xl-9">
                            <div class="row g-4">
                                @forelse ($products as $product)
                                    <div class="col-md-6 col-lg-6 col-xl-4 d-flex">
                                        <div class="rounded position-relative fruite-item product-card w-100">
                                            <div class="fruite-img">
                                                <a href="{{ route('product.show', $product->id) }}">
                                                    <img src="{{ $product->image_url }}" class="img-fluid w-100 rounded-top" alt="{{ $product->name }}">
                                                </a>
                                            </div>
                                            <div class="text-white bg-secondary px-3 py-1 rounded position-absolute" style="top: 10px; left: 10px;">{{ $product->category->name ?? 'Tech' }}</div>
                                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                <h4>{{ $product->name }}</h4>
                                                <p>{{ \Illuminate\Support\Str::limit($product->description, 90) }}</p>
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <span class="small text-muted"><i class="fas fa-star text-secondary"></i> 4.8</span>
                                                    <span class="small {{ $product->stock > 0 ? 'text-success' : 'text-danger' }}">{{ $product->stock > 0 ? $product->stock . ' in stock' : 'Out of stock' }}</span>
                                                </div>
                                                <div class="d-flex justify-content-between flex-wrap gap-2 align-items-center mt-auto">
                                                    <p class="text-dark fs-5 fw-bold mb-0">${{ number_format($product->price, 2) }}</p>
                                                    <div class="d-flex gap-2 flex-wrap">
                                                        <a href="{{ route('product.show', $product->id) }}" class="btn border border-secondary rounded-pill px-3 text-primary"><i class="fa fa-eye me-2 text-primary"></i>View</a>
                                                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="quantity" value="1">
                                                            <button type="submit" class="btn border border-secondary rounded-pill px-3 text-primary"><i class="fa fa-shopping-bag me-2 text-primary"></i>Add</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center"><h5 class="text-muted">No electronics found</h5></div>
                                @endforelse
                            </div>

                            <div class="pagination mt-5">{{ $products->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
