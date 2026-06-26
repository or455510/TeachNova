@extends('Dashbord.layout')

@section('title', 'TechNova Admin - Categories')
@section('page-title', 'Categories Management')

@section('content')
    <section class="tn-card tn-card-pad" style="margin-bottom: 18px;">
        <div class="tn-toolbar">
            <div>
                <h2 class="tn-section-title" style="margin-bottom: 4px;">Categories</h2>
                <p class="tn-muted" style="margin: 0;">Organize smartphones, laptops, accessories, gaming, and hardware.</p>
            </div>
            <form class="tn-filter-form" method="GET" action="{{ route('admin.categories.index') }}">
                <input class="tn-input" type="search" name="search" placeholder="Search categories..." value="{{ request('search') }}">
                <button class="tn-btn tn-btn-primary" type="submit"><i class="fa-solid fa-search"></i> Search</button>
            </form>
        </div>

        <div class="tn-table-wrap">
            <table class="tn-table">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Products</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>
                                <strong>{{ $category->name }}</strong>
                                <div class="tn-muted">Electronics catalog group</div>
                            </td>
                            <td><span class="tn-badge tn-badge-processing">{{ $category->products_count }} products</span></td>
                            <td>{{ $category->created_at?->format('M d, Y') }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="tn-btn tn-btn-danger" type="submit">
                                        <i class="fa-solid fa-trash"></i>
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4"><div class="tn-empty">No categories found.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="tn-pagination">{{ $categories->links() }}</div>
    </section>

    <section class="tn-card tn-card-pad">
        <h2 class="tn-section-title">Add Category</h2>
        <form class="tn-filter-form" method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            <input class="tn-input" type="text" name="name" placeholder="Category name" value="{{ old('name') }}" required>
            <button class="tn-btn tn-btn-primary" type="submit">
                <i class="fa-solid fa-plus"></i>
                Create Category
            </button>
        </form>
    </section>
@endsection
