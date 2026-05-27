<!DOCTYPE html>
<html>
<head>
    <title>Orders - Ayngaran Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; }
        .dash { display: flex; min-height: 100vh; }

        /* SIDEBAR */
        .sidebar { width: 240px; background: #0d9488; padding: 1.5rem 1rem; display: flex; flex-direction: column; gap: 4px; flex-shrink: 0; }
        .sidebar-brand { color: #fff; font-size: 15px; font-weight: 600; padding: 0 0.5rem 1rem; border-bottom: 0.5px solid rgba(255,255,255,0.2); margin-bottom: 0.5rem; }
        .nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; color: rgba(255,255,255,0.75); font-size: 13px; text-decoration: none; transition: background 0.2s; }
        .nav-item:hover { background: rgba(255,255,255,0.15); color: #fff; }
        .nav-item.active { background: rgba(255,255,255,0.2); color: #fff; }

        /* MAIN */
        .main { flex: 1; padding: 1.5rem; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .topbar-title { font-size: 16px; font-weight: 600; color: #1e293b; }
        .avatar { width: 34px; height: 34px; border-radius: 50%; background: #0d9488; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 600; color: #fff; }
        .logout-btn { font-size: 12px; padding: 6px 14px; border-radius: 8px; border: 1px solid #e2e8f0; background: #fff; color: #64748b; cursor: pointer; text-decoration: none; }
        .logout-btn:hover { background: #fee2e2; color: #dc2626; }

        /* TABLE CARD */
        .card { background: #fff; border-radius: 12px; border: 0.5px solid #e2e8f0; padding: 1.2rem; }
        .card-title { font-size: 14px; font-weight: 600; color: #1e293b; margin-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        thead tr { background: #f8fafc; }
        th { padding: 10px 14px; text-align: left; font-size: 11px; font-weight: 600; color: #94a3b8; letter-spacing: 0.5px; border-bottom: 1px solid #e2e8f0; }
        td { padding: 12px 14px; color: #1e293b; border-bottom: 0.5px solid #f1f5f9; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f8fafc; }

        /* BADGES */
        .badge { font-size: 10px; padding: 4px 10px; border-radius: 20px; font-weight: 500; }
        .b-pending { background: #FAEEDA; color: #BA7517; }
        .b-completed { background: #E1F5EE; color: #0F6E56; }
        .b-cancelled { background: #FEE2E2; color: #DC2626; }
    </style>
</head>
<body>
<div class="dash">

    {{-- SIDEBAR --}}
    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-store me-2"></i> Ayngaran Admin</div>
        <a href="{{ route('admin.dashboard') }}"  class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
        <a href="{{ route('admin.enquiries') }}"  class="nav-item"><i class="fas fa-envelope"></i> Enquiries</a>
        <a href="{{ route('admin.products') }}"   class="nav-item"><i class="fas fa-box"></i> Products</a>
        <a href="{{ route('admin.orders') }}"     class="nav-item active"><i class="fas fa-shopping-cart"></i> Orders</a>
        <a href="{{ route('admin.users') }}" class="nav-item"><i class="fas fa-users"></i> Users</a>
        <a href="{{ route('admin.settings') }}" class="nav-item"><i class="fas fa-cog"></i> Settings</a>
    </div>

    {{-- MAIN --}}
    <div class="main">

        {{-- TOPBAR --}}
        <div class="topbar">
            <p class="topbar-title">Orders</p>
            <div class="d-flex align-items-center gap-2">
                <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success mt-2">{{ session('success') }}</div>
        @endif

        {{-- TABLE --}}
        <div class="card">
            <p class="card-title">All Orders ({{ $orders->total() }})</p>
            <table>
                <thead>
                    <tr>
                        <th>ORDER ID</th>
                        <th>CUSTOMER NAME</th>
                        <th>EMAIL</th>
                        <th>PHONE</th>
                        <th>ADDRESS</th>
                        <th>TOTAL AMOUNT</th>
                        <th>STATUS</th>
                        <th>DATE</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td><strong>#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->customer_email }}</td>
                        <td>{{ $order->customer_phone }}</td>
                        <td style="max-width:150px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="{{ $order->customer_address }}">{{ $order->customer_address ?: '-' }}</td>
                        <td><strong class="text-success">₹{{ number_format($order->total_amount, 2) }}</strong></td>
                        <td>
                            <span class="badge {{ $order->status == 'pending' ? 'b-pending' : ($order->status == 'completed' ? 'b-completed' : 'b-cancelled') }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td style="color:#94a3b8; font-size:11px;">{{ $order->created_at->format('d M Y, h:i A') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary" style="font-size:11px;">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" style="text-align:center; color:#94a3b8; padding:2rem;">No orders found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $orders->links() }}
            </div>
        </div>

    </div>
</div>
</body>
</html>
