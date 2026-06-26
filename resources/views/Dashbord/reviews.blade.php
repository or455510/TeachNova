@extends('Dashbord.layout')

@section('title', 'TechNova Admin - Reviews')
@section('page-title', 'Reviews')

@section('content')
    <section class="tn-card tn-card-pad">
        <div class="tn-toolbar">
            <div>
                <h2 class="tn-section-title" style="margin-bottom: 4px;">Customer Reviews</h2>
                <p class="tn-muted" style="margin: 0;">Monitor product feedback submitted from the storefront.</p>
            </div>
            <form class="tn-filter-form" method="GET" action="{{ route('admin.reviews.index') }}">
                <input class="tn-input" type="search" name="search" placeholder="Search reviews..." value="{{ request('search') }}">
                <button class="tn-btn tn-btn-primary" type="submit"><i class="fa-solid fa-search"></i> Search</button>
            </form>
        </div>

        <div class="tn-table-wrap">
            <table class="tn-table">
                <thead>
                    <tr>
                        <th>Reviewer</th>
                        <th>Product</th>
                        <th>Review</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $review)
                        <tr>
                            <td>
                                <strong>{{ $review->name }}</strong>
                                <div class="tn-muted">{{ $review->email }}</div>
                            </td>
                            <td>{{ $review->product?->name ?? 'Deleted product' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($review->content, 130) }}</td>
                            <td>{{ $review->created_at?->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4"><div class="tn-empty">No reviews found.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="tn-pagination">{{ $reviews->links() }}</div>
    </section>
@endsection
