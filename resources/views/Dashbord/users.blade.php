@extends('Dashbord.layout')

@section('title', 'TechNova Admin - Users')
@section('page-title', 'Users')

@section('content')
    <section class="tn-card tn-card-pad">
        <div class="tn-toolbar">
            <div>
                <h2 class="tn-section-title" style="margin-bottom: 4px;">Customer Accounts</h2>
                <p class="tn-muted" style="margin: 0;">View registered customers and their order activity.</p>
            </div>
            <form class="tn-filter-form" method="GET" action="{{ route('admin.users.index') }}">
                <input class="tn-input" type="search" name="search" placeholder="Search users..." value="{{ request('search') }}">
                <button class="tn-btn tn-btn-primary" type="submit"><i class="fa-solid fa-search"></i> Search</button>
            </form>
        </div>

        <div class="tn-table-wrap">
            <table class="tn-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Orders</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td><span class="tn-badge {{ $user->role === 'admin' ? 'tn-badge-processing' : 'tn-badge-ok' }}">{{ $user->role ?? 'customer' }}</span></td>
                            <td>{{ $user->orders_count }}</td>
                            <td>{{ $user->created_at?->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"><div class="tn-empty">No users found.</div></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="tn-pagination">{{ $users->links() }}</div>
    </section>
@endsection
