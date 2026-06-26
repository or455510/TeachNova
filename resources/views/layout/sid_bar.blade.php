<aside class="tn-sidebar">
    <a href="{{ route('admin.Dashbord') }}" class="tn-brand">
        <span class="tn-brand-mark">TN</span>
        <span>
            <span class="tn-brand-title">TechNova</span>
            <span class="tn-brand-subtitle">Admin Console</span>
        </span>
    </a>

    <nav class="tn-nav">
        <a class="tn-nav-link {{ request()->routeIs('admin.Dashbord') || request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.Dashbord') }}">
            <i class="fa-solid fa-chart-line"></i>
            Dashboard
        </a>
        <a class="tn-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
            <i class="fa-solid fa-box-open"></i>
            Products
        </a>
        <a class="tn-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
            <i class="fa-solid fa-layer-group"></i>
            Categories
        </a>
        <a class="tn-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
            <i class="fa-solid fa-users"></i>
            Users
        </a>
        <a class="tn-nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">
            <i class="fa-solid fa-star"></i>
            Reviews
        </a>
        <a class="tn-nav-link" href="{{ route('home') }}">
            <i class="fa-solid fa-store"></i>
            Back to Store
        </a>
    </nav>
</aside>
