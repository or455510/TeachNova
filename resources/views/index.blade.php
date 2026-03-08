@extends('layout.app')

@section('content')
    <!-- Hero Start -->
    <div class="container-fluid py-5 mb-5 hero-header">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-md-12 col-lg-7">
                    <h4 class="mb-3 text-secondary">100% Organic Foods</h4>
                    <h1 class="mb-5 display-3 text-primary">Organic Veggies & Fruits Foods</h1>

                    {{-- Search (اختياري تفعله بعدين) --}}
                    <div class="position-relative mx-auto">
                        <input class="form-control border-2 border-secondary w-75 py-3 px-4 rounded-pill" type="text"
                            placeholder="Search">
                        <button type="button"
                            class="btn btn-primary border-2 border-secondary py-3 px-4 position-absolute rounded-pill text-white h-100"
                            style="top: 0; right: 25%;">Submit Now</button>
                    </div>
                </div>

                <div class="col-md-12 col-lg-5">
                    <div id="carouselId" class="carousel slide position-relative" data-bs-ride="carousel">
                        <div class="carousel-inner" role="listbox">
                            <div class="carousel-item active rounded">
                                <img src="{{ asset('img/hero-img-1.png') }}"
                                    class="img-fluid w-100 h-100 bg-secondary rounded" alt="First slide">
                                <a href="#" class="btn px-4 py-2 text-white rounded">Fruits</a>
                            </div>
                            <div class="carousel-item rounded">
                                <img src="{{ asset('img/hero-img-2.jpg') }}" class="img-fluid w-100 h-100 rounded"
                                    alt="Second slide">
                                <a href="#" class="btn px-4 py-2 text-white rounded">Vegetables</a>
                            </div>
                        </div>

                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselId"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>

                        <button class="carousel-control-next" type="button" data-bs-target="#carouselId"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Hero End -->


    <!-- Featurs Section Start -->
    <div class="container-fluid featurs py-5">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="featurs-item text-center rounded bg-light p-4">
                        <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                            <i class="fas fa-car-side fa-3x text-white"></i>
                        </div>
                        <div class="featurs-content text-center">
                            <h5>Free Shipping</h5>
                            <p class="mb-0">Free on order over $300</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="featurs-item text-center rounded bg-light p-4">
                        <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                            <i class="fas fa-user-shield fa-3x text-white"></i>
                        </div>
                        <div class="featurs-content text-center">
                            <h5>Security Payment</h5>
                            <p class="mb-0">100% security payment</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="featurs-item text-center rounded bg-light p-4">
                        <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                            <i class="fas fa-exchange-alt fa-3x text-white"></i>
                        </div>
                        <div class="featurs-content text-center">
                            <h5>30 Day Return</h5>
                            <p class="mb-0">30 day money guarantee</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="featurs-item text-center rounded bg-light p-4">
                        <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                            <i class="fa fa-phone-alt fa-3x text-white"></i>
                        </div>
                        <div class="featurs-content text-center">
                            <h5>24/7 Support</h5>
                            <p class="mb-0">Support every time fast</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Featurs Section End -->


    <!-- Fruits Shop Start-->
    <div class="container-fluid fruite py-5">
        <div class="container py-5">
            <div class="tab-class text-center">
                <div class="row g-4">
                    <div class="col-lg-4 text-start">
                        <h1>Our Organic Products</h1>
                    </div>

                    <div class="col-lg-8 text-end">
                        <ul class="nav nav-pills d-inline-flex text-center mb-5">
                            @foreach ($categories as $i => $category)
                                <li class="nav-item">
                                    <a class="d-flex m-2 py-2 bg-light rounded-pill {{ $i === 0 ? 'active' : '' }}"
                                        data-bs-toggle="pill" href="#tab-{{ $category->id }}">
                                        <span class="text-dark" style="width: 160px;">
                                            {{ $category->name }} ({{ $category->products_count }})
                                        </span>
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
                                <div class="col-lg-12">
                                    <div class="row g-4">

                                        @php
                                            $categoryProducts = $products->where('category_id', $category->id);
                                        @endphp

                                        @forelse ($categoryProducts as $product)
                                            @php
                                                $img = $product->main_image
                                                    ? asset('storage/' . $product->main_image)
                                                    : asset('img/fruite-item-5.jpg');
                                            @endphp

                                            <div class="col-md-6 col-lg-4 col-xl-3">
                                                <div class="rounded position-relative fruite-item">
                                                    <div class="fruite-img">
                                                        <a href="{{ route('product.show', $product->id) }}">
                                                            <img src="{{ $img }}"
                                                                class="img-fluid w-100 rounded-top" alt="">
                                                        </a>
                                                    </div>

                                                    <div class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                                                        style="top: 10px; left: 10px;">
                                                        {{ $product->category?->name ?? 'Category' }}
                                                    </div>

                                                    <div class="p-4 border border-secondary border-top-0 rounded-bottom">
                                                        <a href="{{ route('product.show', $product->id) }}"
                                                            class="text-decoration-none">
                                                            <h4 class="text-dark">{{ $product->name }}</h4>
                                                        </a>

                                                        <p class="text-dark">{!! nl2br(e($product->description)) !!}</p>

                                                        <div
                                                            class="d-flex justify-content-between flex-lg-wrap align-items-center">
                                                            <p class="text-dark fs-5 fw-bold mb-0">${{ $product->price }}
                                                            </p>

                                                            {{-- Add to cart (بدّل route لما تعمل cart) --}}
                                                            <form action="{{ route('cart.add', $product->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                <input type="hidden" name="quantity" value="1">
                                                                <button type="submit"
                                                                    class="btn border border-secondary rounded-pill px-3 text-primary">
                                                                    <i class="fa fa-shopping-bag me-2 text-primary"></i>
                                                                    Add to cart
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="col-12">
                                                <p class="text-muted mb-0">No products in this category.</p>
                                            </div>
                                        @endforelse

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
    <!-- Fruits Shop End-->


    <!-- Vesitable Shop Start-->
    <div class="container-fluid vesitable py-5">
        <div class="container py-5">
            <h1 class="mb-0">Fresh Organic Vegetables</h1>

            <div class="owl-carousel vegetable-carousel justify-content-center">
                @foreach ($products as $product)
                    @php
                        $img = $product->main_image
                            ? asset('storage/' . $product->main_image)
                            : asset('img/vegetable-item-6.jpg');
                    @endphp

                    <div class="border border-primary rounded position-relative vesitable-item">
                        <div class="vesitable-img">
                            <a href="{{ route('product.show', $product->id) }}">
                                <img src="{{ $img }}" class="img-fluid w-100 rounded-top" alt="">
                            </a>
                        </div>

                        <div class="text-white bg-primary px-3 py-1 rounded position-absolute"
                            style="top: 10px; right: 10px;">
                            {{ $product->category?->name ?? 'Category' }}
                        </div>

                        <div class="p-4 rounded-bottom">
                            <a href="{{ route('product.show', $product->id) }}" class="text-decoration-none">
                                <h4 class="text-dark">{{ $product->name }}</h4>
                            </a>

                            <p class="text-dark">{!! nl2br(e($product->description)) !!}</p>

                            <div class="d-flex justify-content-between flex-lg-wrap align-items-center">
                                <p class="text-dark fs-5 fw-bold mb-0">${{ $product->price }}</p>
                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit"
                                        class="btn border border-secondary rounded-pill px-3 text-primary">
                                        <i class="fa fa-shopping-bag me-2 text-primary"></i> Add to cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
    <!-- Vesitable Shop End -->


    <!-- Bestsaler Product Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="text-center mx-auto mb-5" style="max-width: 700px;">
                <h1 class="display-4">Bestseller Products</h1>
                <p>Popular picks this week.</p>
            </div>

            <div class="row g-4">
                @foreach ($products->take(6) as $product)
                    @php
                        $img = $product->main_image
                            ? asset('storage/' . $product->main_image)
                            : asset('img/best-product-1.jpg');
                    @endphp

                    <div class="col-lg-6 col-xl-4">
                        <div class="p-4 rounded bg-light">
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <a href="{{ route('product.show', $product->id) }}">
                                        <img src="{{ $img }}" class="img-fluid rounded-circle w-100"
                                            alt="">
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="{{ route('product.show', $product->id) }}" class="h5 text-decoration-none">
                                        {{ $product->name }}
                                    </a>

                                    <div class="d-flex my-3">
                                        <i class="fas fa-star text-primary"></i>
                                        <i class="fas fa-star text-primary"></i>
                                        <i class="fas fa-star text-primary"></i>
                                        <i class="fas fa-star text-primary"></i>
                                        <i class="fas fa-star"></i>
                                    </div>

                                    <h4 class="mb-3">${{ $product->price }}</h4>

                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit"
                                            class="btn border border-secondary rounded-pill px-3 text-primary">
                                            <i class="fa fa-shopping-bag me-2 text-primary"></i> Add to cart
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
    <!-- Bestsaler Product End -->


    <!-- Testimonial Start (Dynamic Reviews) -->
    <div class="container-fluid testimonial py-5">
        <div class="container py-5">
            <div class="testimonial-header text-center">
                <h4 class="text-primary">Our Testimonial</h4>
                <h1 class="display-5 mb-5 text-dark">Our Client Saying!</h1>
            </div>

            <div class="owl-carousel testimonial-carousel">
                @forelse ($reviews as $review)
                    <div class="testimonial-item img-border-radius bg-light rounded p-4">
                        <div class="position-relative">
                            <i class="fa fa-quote-right fa-2x text-secondary position-absolute"
                                style="bottom: 30px; right: 0;"></i>

                            <div style="max-width: 100%;"  class="mb-4 pb-4 border-bottom border-secondary">
                                <p class="mb-0"  style="
word-wrap: break-word;
        overflow-wrap: break-word;
        display: -webkit-box;
        -webkit-line-clamp: auto;
        -webkit-box-orient: vertical;
        overflow: hidden; ">>
                                    {{ $review->content }}
                                </p>
                            </div>

                            <div class="d-flex align-items-center flex-nowrap">
                                <div class="bg-secondary rounded">
                                    <img src="{{ asset('img/avatar.jpg') }}" class="img-fluid rounded"
                                        style="width: 100px; height: 100px;" alt="">
                                </div>
                                <div class="ms-4 d-block">
                                    <h4 class="text-dark">{{ $review->name }}</h4>
                                    <p class="m-0 pb-3">{{ $review->email }}</p>

                                    <div class="d-flex pe-5">
                                        {{-- rating لو عندك حقل rating --}}
                                        <i class="fas fa-star text-primary"></i>
                                        <i class="fas fa-star text-primary"></i>
                                        <i class="fas fa-star text-primary"></i>
                                        <i class="fas fa-star text-primary"></i>
                                        <i class="fas fa-star"></i>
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
    <!-- Testimonial End -->
@endsection
