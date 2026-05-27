<!DOCTYPE html>
<html>
<head>
    <title>Order Details - Ayngaran Admin</title>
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

        /* CARD */
        .card { background: #fff; border-radius: 12px; border: 0.5px solid #e2e8f0; padding: 1.5rem; margin-bottom: 1.5rem; }
        .card-title { font-size: 15px; font-weight: 600; color: #1e293b; margin-bottom: 1.2rem; display: flex; justify-content: space-between; }
        
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .info-label { font-size: 11px; color: #94a3b8; font-weight: 600; margin-bottom: 4px; text-transform: uppercase; }
        .info-value { font-size: 14px; color: #1e293b; font-weight: 500; }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        thead tr { background: #f8fafc; }
        th { padding: 10px 14px; text-align: left; font-size: 11px; font-weight: 600; color: #94a3b8; border-bottom: 1px solid #e2e8f0; }
        td { padding: 12px 14px; color: #1e293b; border-bottom: 0.5px solid #f1f5f9; vertical-align: middle; }
        tr:hover td { background: #f8fafc; }

        .badge { font-size: 12px; padding: 5px 12px; border-radius: 20px; font-weight: 500; }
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

        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('admin.orders') }}" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left"></i> Back</a>
                <p class="topbar-title mb-0">Order Details #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            <div class="col-md-8">
                <!-- Order Items -->
                <div class="card">
                    <div class="card-title">Order Items</div>
                    <table>
                        <thead>
                            <tr>
                                <th>PRODUCT NAME</th>
                                <th>PRICE</th>
                                <th>QTY</th>
                                <th>SUBTOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>₹{{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td><strong>₹{{ number_format($item->price * $item->quantity, 2) }}</strong></td>
                            </tr>
                            @endforeach
                            <tr style="background:#f8fafc">
                                <td colspan="3" style="text-align:right; font-weight:bold;">Total Amount:</td>
                                <td><strong class="text-success fs-5">₹{{ number_format($order->total_amount, 2) }}</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Customer Details -->
                <div class="card mb-4">
                    <div class="card-title">Customer Information</div>
                    <div class="mb-3">
                        <div class="info-label">Name</div>
                        <div class="info-value">{{ $order->customer_name }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="info-label">Email</div>
                        <div class="info-value"><a href="mailto:{{ $order->customer_email }}" class="text-decoration-none">{{ $order->customer_email }}</a></div>
                    </div>
                    <div class="mb-3">
                        <div class="info-label">Phone</div>
                        <div class="info-value"><a href="tel:{{ $order->customer_phone }}" class="text-decoration-none">{{ $order->customer_phone }}</a></div>
                    </div>
                    <div class="mb-3">
                        <div class="info-label">Address</div>
                        <div class="info-value">{{ $order->customer_address ?: 'N/A' }}</div>
                    </div>
                    <hr>
                    <div>
                        <div class="info-label">Payment UTR / Transaction ID</div>
                        <div class="info-value">
                            @if($order->utr_number)
                                <code class="bg-light px-2 py-1 rounded">{{ $order->utr_number }}</code>
                            @else
                                <span class="text-muted">Not provided</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Update Status -->
                <div class="card">
                    <div class="card-title">Update Status</div>
                    <form method="POST" action="{{ route('admin.orders.update', $order->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <span class="badge {{ $order->status == 'pending' ? 'b-pending' : ($order->status == 'completed' ? 'b-completed' : 'b-cancelled') }}">Current: {{ ucfirst($order->status) }}</span>
                        </div>
                        <select name="status" class="form-select mb-3" required>
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        <button type="submit" class="btn btn-primary w-100">Save Status</button>
                    </form>
                </div>
                
                <!-- Delete Order -->
                <div class="card border-danger">
                    <div class="card-title text-danger">Delete Order</div>
                    <form method="POST" action="{{ route('admin.orders.destroy', $order->id) }}" onsubmit="return confirm('Are you sure you want to delete this order?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">Permanently Delete</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
</body>
</html>
