@extends('layout.app')

@section('content')
    <div class="container-fluid py-5 mb-5 hero-header technova-hero">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-md-12 col-lg-7">
                    <h4 class="mb-3 text-secondary">TechNova Store</h4>
                    <h1 class="mb-4 display-3 text-primary">Upgrade Your Digital Life</h1>
                    <p class="lead text-light mb-4">Discover the latest smartphones, laptops, smart devices, gaming gear, and accessories built for work, creativity, and play.</p>
                    <form action="{{ route('products.search') }}" method="GET" class="position-relative mx-auto hero-search">
                        <input class="form-control border-2 border-secondary w-75 py-3 px-4 rounded-pill" name="search" type="text" placeholder="Search iPhone, MacBook, RTX, headphones...">
                        <button type="submit" class="btn btn-primary border-2 border-secondary py-3 px-4 position-absolute rounded-pill text-white h-100" style="top: 0; right: 25%;">Search Tech</button>
                    </form>
                </div>

                <div class="col-md-12 col-lg-5">
                    <div class="hero-device-card">
                        <img src="{{ asset('assets/img/banners/hero-tech.jpg') }}" class="img-fluid w-100" alt="Latest electronics collection">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid featurs py-5">
        <div class="container py-5">
            <div class="row g-4">
                @foreach ([
                    ['fas fa-shipping-fast', 'Fast Delivery', 'Quick shipping on top devices'],
                    ['fas fa-shield-alt', 'Secure Payment', 'Encrypted checkout experience'],
                    ['fas fa-undo-alt', 'Easy Returns', 'Simple returns on eligible gear'],
                    ['fas fa-headset', 'Expert Support', 'Tech help before and after purchase'],
                ] as [$icon, $title, $copy])
                    <div class="col-md-6 col-lg-3">
                        <div class="featurs-item text-center rounded bg-light p-4">
                            <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                                <i class="{{ $icon }} fa-3x text-white"></i>
                            </div>
                            <h5>{{ $title }}</h5>
                            <p class="mb-0">{{ $copy }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="container-fluid py-5 category-showcase">
        <div class="container py-5">
            <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
                <div>
                    <h4 class="text-primary">Shop by Category</h4>
                    <h1 class="mb-0">Find the Right Tech Faster</h1>
                </div>
                <a href="{{ route('shop.index') }}" class="btn border border-secondary rounded-pill px-4 text-primary">Browse All</a>
            </div>
            <div class="row g-4">
                @foreach ($categories as $category)
                    @php
                        $categoryFile = match ($category->name) {
                            'Smartphones' => 'smartphones.jpg',
                            'Laptops' => 'laptops.jpg',
                            'Tablets' => 'tablets.jpg',
                            'Smart Watches' => 'smart-watches.jpg',
                            'Headphones' => 'headphones.jpg',
                            'Gaming' => 'gaming.jpg',
                            'Computer Hardware' => 'computer-hardware.jpg',
                            default => 'accessories.jpg',
                        };
                    @endphp
                    <div class="col-6 col-md-4 col-xl-3">
                        <a href="{{ route('shop.index', ['category' => $category->id]) }}" class="category-card">
                            <img src="{{ asset('assets/img/categories/' . $categoryFile) }}" alt="{{ $category->name }}">
                            <span>{{ $category->name }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="container-fluid tech-grid py-5">
        <div class="container py-5">
            <div class="tab-class text-center">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-4 text-start">
                        <h1>Featured Electronics</h1>
                    </div>
                    <div class="col-lg-8 text-end">
                        <ul class="nav nav-pills d-inline-flex text-center mb-5">
                            @foreach ($categories as $i => $category)
                                <li class="nav-item">
                                    <a class="d-flex m-2 py-2 bg-light rounded-pill {{ $i === 0 ? 'active' : '' }}" data-bs-toggle="pill" href="#tab-{{ $category->id }}">
                                        <span class="text-dark" style="width: 165px;">{{ $category->name }} ({{ $category->products_count ?? $category->products()->count() }})</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="tab-content">
                    @foreach ($categories as $i => $category)
                        <div id="tab-{{ $category->id }}" class="tab-pane fade show p-0 {{ $i === 0 ? 'active' : '' }}">
                            <div class="row g-4">
                                @php $categoryProducts = $products->where('category_id', $category->id); @endphp
                                @forelse ($categoryProducts as $product)
                                    <div class="col-md-6 col-lg-4 col-xl-3 d-flex">
                                        <div class="rounded position-relative tech-item product-card w-100">
                                            <div class="tech-img">
                                                <a href="{{ route('product.show', $product->id) }}">
                                                    <img src="{{ $product->image_url }}" class="img-fluid w-100 rounded-top" alt="{{ $product->name }}">
                                                </a>
                                            </div>
                                            <div class="text-white bg-secondary px-3 py-1 rounded position-absolute" style="top: 10px; left: 10px;">{{ $product->category?->name ?? 'Tech' }}</div>
                                            <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                <a href="{{ route('product.show', $product->id) }}" class="text-decoration-none"><h4 class="text-dark">{{ $product->name }}</h4></a>
                                                <p class="text-dark">{{ \Illuminate\Support\Str::limit($product->description, 95) }}</p>
                                                <div class="d-flex mb-3 product-rating">
                                                    <i class="fas fa-star text-secondary"></i><i class="fas fa-star text-secondary"></i><i class="fas fa-star text-secondary"></i><i class="fas fa-star text-secondary"></i><i class="fas fa-star-half-alt text-secondary"></i>
                                                </div>
                                                <div class="d-flex justify-content-between flex-lg-wrap align-items-center gap-2">
                                                    <p class="text-dark fs-5 fw-bold mb-0">${{ number_format($product->price, 2) }}</p>
                                                    <div class="d-flex gap-2 flex-wrap">
                                                        <a href="{{ route('product.show', $product->id) }}" class="btn border border-secondary rounded-pill px-3 text-primary"><i class="fa fa-eye me-2 text-primary"></i>View</a>
                                                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="quantity" value="1">
                                                            <button type="submit" class="btn border border-secondary rounded-pill px-3 text-primary">
                                                                <i class="fa fa-shopping-bag me-2 text-primary"></i>Add
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12"><p class="text-muted mb-0">No products in this category yet.</p></div>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid tech-slider py-5">
        <div class="container py-5">
            <div class="d-flex justify-content-between align-items-end flex-wrap gap-3">
                <div>
                    <h4 class="text-primary">Best Sellers</h4>
                    <h1 class="mb-0">Devices People Love</h1>
                </div>
                <a href="{{ route('shop.index') }}" class="btn border border-secondary rounded-pill px-4 text-primary">View All</a>
            </div>

            <div class="owl-carousel tech-carousel justify-content-center">
                @foreach ($products as $product)
                    <div class="border border-primary rounded position-relative tech-slider-item product-card">
                        <div class="tech-slider-img">
                            <a href="{{ route('product.show', $product->id) }}">
                                <img src="{{ $product->image_url }}" class="img-fluid w-100 rounded-top" alt="{{ $product->name }}">
                            </a>
                        </div>
                        <div class="text-white bg-primary px-3 py-1 rounded position-absolute" style="top: 10px; right: 10px;">{{ $product->category?->name ?? 'Tech' }}</div>
                        <div class="p-4 rounded-bottom">
                            <a href="{{ route('product.show', $product->id) }}" class="text-decoration-none"><h4 class="text-dark">{{ $product->name }}</h4></a>
                            <p class="text-dark">{{ \Illuminate\Support\Str::limit($product->description, 100) }}</p>
                            <div class="d-flex justify-content-between flex-lg-wrap align-items-center gap-2">
                                <p class="text-dark fs-5 fw-bold mb-0">${{ number_format($product->price, 2) }}</p>
                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn border border-secondary rounded-pill px-3 text-primary">
                                        <i class="fa fa-shopping-bag me-2 text-primary"></i>Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="container-fluid banner bg-secondary my-5">
        <div class="container py-5">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="py-4">
                        <h1 class="display-5 text-white">Limited-Time Tech Deals</h1>
                        <p class="fw-normal display-6 text-dark mb-4">Save on flagship devices</p>
                        <p class="mb-4 text-dark">Explore performance laptops, premium headphones, gaming devices, and everyday accessories selected for quality and value.</p>
                        <a href="{{ route('shop.index') }}" class="banner-btn btn border-2 border-white rounded-pill text-dark py-3 px-5">Shop Offers</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="{{ asset('assets/img/banners/banner-tech.jpg') }}" class="img-fluid w-100 rounded" alt="TechNova special offer">
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="text-center mx-auto mb-5" style="max-width: 700px;">
                <h4 class="text-primary">Why Choose Us</h4>
                <h1 class="display-5">Premium Tech, Clear Choices</h1>
                <p>Every product page focuses on the specs, stock, price, and warranty details shoppers need before buying electronics online.</p>
            </div>
            <div class="row g-4">
                @foreach ([
                    ['fas fa-microchip', 'Curated Hardware', 'A focused catalog of dependable devices, accessories, gaming gear, and components.'],
                    ['fas fa-clipboard-check', 'Clear Specifications', 'Readable descriptions and feature highlights help customers compare products quickly.'],
                    ['fas fa-tools', 'After-Sale Support', 'Friendly support for setup, returns, warranty questions, and product guidance.'],
                ] as [$icon, $title, $copy])
                    <div class="col-md-4">
                        <div class="p-4 rounded bg-light h-100">
                            <i class="{{ $icon }} fa-3x text-primary mb-4"></i>
                            <h4>{{ $title }}</h4>
                            <p class="mb-0">{{ $copy }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="container-fluid testimonial py-5">
        <div class="container py-5">
            <div class="testimonial-header text-center">
                <h4 class="text-primary">Customer Reviews</h4>
                <h1 class="display-5 mb-5 text-dark">Trusted By Tech Shoppers</h1>
            </div>

            <div class="owl-carousel testimonial-carousel">
                @forelse ($reviews as $review)
                    <div class="testimonial-item img-border-radius bg-light rounded p-4">
                        <div class="position-relative">
                            <i class="fa fa-quote-right fa-2x text-secondary position-absolute" style="bottom: 30px; right: 0;"></i>
                            <div class="mb-4 pb-4 border-bottom border-secondary">
                                <p class="mb-0 review-copy">{{ $review->content }}</p>
                            </div>
                            <div class="d-flex align-items-center flex-nowrap">
                                <div class="bg-secondary rounded">
                                    <img src="{{ asset('img/avatar.jpg') }}" class="img-fluid rounded" style="width: 100px; height: 100px;" alt="{{ $review->name }}">
                                </div>
                                <div class="ms-4 d-block">
                                    <h4 class="text-dark">{{ $review->name }}</h4>
                                    <p class="m-0 pb-3">{{ $review->email }}</p>
                                    <div class="d-flex pe-5">
                                        <i class="fas fa-star text-primary"></i><i class="fas fa-star text-primary"></i><i class="fas fa-star text-primary"></i><i class="fas fa-star text-primary"></i><i class="fas fa-star text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted">No reviews yet.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
