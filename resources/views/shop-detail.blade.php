@extends('layout.app')

@section('content')
<style>
    .product-main-image{width:100%;height:430px;object-fit:contain;background:#f8fafc;padding:24px}
    .review-item{display:flex;gap:15px;margin-bottom:25px;padding-bottom:20px;border-bottom:1px solid #e5e7eb}
    .review-avatar{width:90px;height:90px;object-fit:cover;flex-shrink:0}
    .review-content{flex:1;min-width:0}
    .review-text{margin-bottom:0;color:#444;line-height:1.8;word-break:break-word;overflow-wrap:break-word}
    .related-card{background:#fff;border:1px solid #0ea5e9;border-radius:12px;overflow:hidden;height:100%;display:flex;flex-direction:column}
    .related-image-wrap{width:100%;height:220px;overflow:hidden;background:#f8fafc}
    .related-image{width:100%;height:100%;object-fit:contain;display:block;padding:18px}
    .related-card-body{padding:20px;display:flex;flex-direction:column;flex:1}
    .related-title{font-size:20px;font-weight:700;margin-bottom:10px;min-height:48px}
    .related-desc{color:#666;line-height:1.7;margin-bottom:15px;overflow:hidden;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;min-height:78px}
    .related-bottom{margin-top:auto;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}
    .related-price{font-size:20px;font-weight:700;color:#222;margin:0}
    .product-description,.tab-description{line-height:1.9;color:#475569;word-break:break-word}
    .spec-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin:0;padding:0;list-style:none}
    .spec-list li{background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:14px;color:#334155}
    .quantity input{max-width:40px}
    @media(max-width:768px){.spec-list{grid-template-columns:1fr}.product-main-image{height:320px}}
</style>

<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Product Details</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('shop.index') }}">Shop</a></li>
        <li class="breadcrumb-item active text-white">{{ $products->name }}</li>
    </ol>
</div>

<div class="container-fluid py-5 mt-5">
    <div class="container py-5">
        <div class="row g-4 mb-5">
            <div class="col-lg-8 col-xl-9">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="border rounded overflow-hidden">
                            <img src="{{ $products->image_url }}" class="img-fluid rounded product-main-image" alt="{{ $products->name }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <h4 class="fw-bold mb-3">{{ $products->name }}</h4>
                        <p class="mb-3">Category: <a href="{{ route('shop.index', ['category' => $products->category_id]) }}">{{ $products->category?->name }}</a></p>
                        <h5 class="fw-bold mb-3">${{ number_format($products->price, 2) }}</h5>
                        <p class="{{ $products->stock > 0 ? 'text-success' : 'text-danger' }} fw-bold mb-3">
                            {{ $products->stock > 0 ? $products->stock . ' units available' : 'Out of stock' }}
                        </p>

                        <div class="d-flex mb-4">
                            <i class="fa fa-star text-secondary"></i><i class="fa fa-star text-secondary"></i><i class="fa fa-star text-secondary"></i><i class="fa fa-star text-secondary"></i><i class="fa fa-star-half-alt text-secondary"></i>
                        </div>

                        <div class="product-description">{!! nl2br(e($products->description)) !!}</div>

                        <div class="input-group quantity mb-4 mt-4" style="width: 120px;">
                            <div class="input-group-btn"><button class="btn btn-sm btn-minus rounded-circle bg-light border" type="button"><i class="fa fa-minus"></i></button></div>
                            <input type="text" class="form-control form-control-sm text-center border-0" value="1">
                            <div class="input-group-btn"><button class="btn btn-sm btn-plus rounded-circle bg-light border" type="button"><i class="fa fa-plus"></i></button></div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <form action="{{ route('cart.add', $products->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn border border-secondary rounded-pill px-4 text-primary" {{ $products->stock <= 0 ? 'disabled' : '' }}>
                                    <i class="fa fa-shopping-bag me-2 text-primary"></i>Add to Cart
                                </button>
                            </form>
                            <button type="button" class="btn border border-secondary rounded-pill px-4 text-primary">
                                <i class="fa fa-heart me-2 text-primary"></i>Wishlist
                            </button>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <nav>
                            <div class="nav nav-tabs mb-3">
                                <button class="nav-link active border-white border-bottom-0" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#nav-about" aria-selected="true">Description</button>
                                <button class="nav-link border-white border-bottom-0" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#nav-specs" aria-selected="false">Specifications</button>
                                <button class="nav-link border-white border-bottom-0" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#nav-reviews" aria-selected="false">Reviews</button>
                            </div>
                        </nav>

                        <div class="tab-content mb-5">
                            <div class="tab-pane active" id="nav-about" role="tabpanel">
                                <div class="tab-description">{!! nl2br(e($products->description)) !!}</div>
                            </div>
                            <div class="tab-pane" id="nav-specs" role="tabpanel">
                                @php
                                    $specMap = [
                                        'Smartphones' => ['5G connectivity', 'High-resolution OLED display', 'Advanced camera system', 'Fast USB-C charging'],
                                        'Laptops' => ['Fast SSD storage', 'Premium portable chassis', 'Wi-Fi 6E connectivity', 'All-day productivity battery'],
                                        'Tablets' => ['Large touch display', 'USB-C connectivity', 'Creative stylus support', 'Immersive speakers'],
                                        'Smart Watches' => ['Health tracking sensors', 'Water-resistant design', 'Notification sync', 'Fast magnetic charging'],
                                        'Headphones' => ['Active noise cancellation', 'Wireless Bluetooth audio', 'Long battery life', 'Comfort-fit earcups'],
                                        'Gaming' => ['4K-ready performance', 'Fast storage', 'Immersive controller support', 'HDR gameplay'],
                                        'Computer Hardware' => ['Performance cooling', 'PCIe compatibility', 'Creator and gaming workloads', 'Efficient power profile'],
                                        'Accessories' => ['Compact build', 'USB-C ready', 'Multi-device support', 'Travel-friendly design'],
                                    ];
                                    $specs = $specMap[$products->category?->name] ?? ['Premium build quality', 'Reliable daily performance', 'Warranty support', 'TechNova quality checked'];
                                @endphp
                                <ul class="spec-list">
                                    @foreach ($specs as $spec)
                                        <li><i class="fa fa-check text-primary me-2"></i>{{ $spec }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="tab-pane" id="nav-reviews" role="tabpanel">
                                @forelse ($reviews as $review)
                                    <div class="review-item">
                                        <img src="{{ asset('img/avatar.jpg') }}" class="img-fluid rounded-circle review-avatar" alt="{{ $review->name }}">
                                        <div class="review-content">
                                            <p class="mb-2 text-muted" style="font-size: 14px;">{{ optional($review->created_at)->format('Y-m-d') }}</p>
                                            <h5 class="mb-2">{{ $review->name }}</h5>
                                            <p class="review-text">{{ $review->content }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted">No reviews yet.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <form action="{{ route('reviews.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $products->id }}">
                            <h4 class="mb-5 fw-bold">Share Your Review</h4>
                            <div class="row g-4">
                                <div class="col-lg-6">
                                    <div class="border-bottom rounded"><input type="text" name="name" class="form-control border-0 me-4" placeholder="Your Name *" value="{{ old('name') }}"></div>
                                    @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                                <div class="col-lg-6">
                                    <div class="border-bottom rounded"><input type="email" name="email" class="form-control border-0" placeholder="Your Email *" value="{{ old('email') }}"></div>
                                    @error('email')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                                <div class="col-lg-12">
                                    <div class="border-bottom rounded my-4"><textarea name="content" class="form-control border-0" cols="30" rows="8" placeholder="Your Review *">{{ old('content') }}</textarea></div>
                                    @error('content')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                                <div class="col-lg-12">
                                    <button type="submit" class="btn border border-secondary text-primary rounded-pill px-4 py-3">Post Review</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-xl-3">
                <div class="row g-4 fruite">
                    <div class="col-lg-12">
                        <div class="mb-4">
                            <h4>Categories</h4>
                            <ul class="list-unstyled fruite-categorie">
                                @foreach ($categories as $category)
                                    <li>
                                        <div class="d-flex justify-content-between fruite-name">
                                            <a href="{{ route('shop.index', ['category' => $category->id]) }}"><i class="fas fa-microchip me-2"></i>{{ $category->name }}</a>
                                            <span>({{ $category->products_count ?? 0 }})</span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="position-relative">
                            <img src="{{ asset('img/products/banner-tech.svg') }}" class="img-fluid w-100 rounded" alt="TechNova deals">
                            <div class="position-absolute" style="top: 50%; right: 10px; transform: translateY(-50%);">
                                <h3 class="text-white fw-bold">Upgrade<br>Your<br>Setup</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <h1 class="fw-bold mb-4">Related Products</h1>
        @if ($relatedProducts->count())
            <div class="vesitable">
                <div class="owl-carousel vegetable-carousel">
                    @foreach ($relatedProducts as $product)
                        <div class="px-2">
                            <div class="related-card position-relative">
                                <div class="related-image-wrap">
                                    <img src="{{ $product->image_url }}" class="related-image" alt="{{ $product->name }}">
                                </div>
                                <div class="text-white bg-primary px-3 py-1 rounded position-absolute" style="top: 10px; right: 10px; z-index: 2;">{{ $product->category?->name ?? 'Tech' }}</div>
                                <div class="related-card-body">
                                    <h4 class="related-title">{{ $product->name }}</h4>
                                    <p class="related-desc">{{ \Illuminate\Support\Str::limit($product->description, 100) }}</p>
                                    <div class="related-bottom">
                                        <p class="related-price">${{ number_format($product->price, 2) }}</p>
                                        <a href="{{ route('product.show', $product->id) }}" class="btn border border-secondary rounded-pill px-3 py-2 text-primary"><i class="fa fa-eye me-2 text-primary"></i>View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <p class="text-muted">No related products found.</p>
        @endif
    </div>
</div>
@endsection
