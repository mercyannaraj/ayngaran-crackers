<!DOCTYPE html>
<html>
<head>
    <title>Enquiries - Mercy Crackers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; }
        .dash { display: flex; min-height: 100vh; flex-direction: row; }

        /* SIDEBAR */
        .sidebar { 
            width: 240px; 
            background: #0d9488; 
            padding: 1.5rem 1rem; 
            display: flex; 
            flex-direction: column; 
            gap: 4px; 
            flex-shrink: 0;
            overflow-y: auto;
            position: relative;
            z-index: 100;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                height: 100vh;
                width: 250px;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
        }

        .sidebar-brand { 
            color: #fff; 
            font-size: clamp(12px, 2vw, 15px); 
            font-weight: 600; 
            padding: 0 0.5rem 1rem; 
            border-bottom: 0.5px solid rgba(255,255,255,0.2); 
            margin-bottom: 0.5rem; 
        }

        .nav-item { 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            padding: 10px 12px; 
            border-radius: 8px; 
            color: rgba(255,255,255,0.75); 
            font-size: clamp(11px, 1.5vw, 13px); 
            text-decoration: none; 
            transition: background 0.2s; 
        }
        .nav-item:hover { background: rgba(255,255,255,0.15); color: #fff; }
        .nav-item.active { background: rgba(255,255,255,0.2); color: #fff; }

        /* MAIN */
        .main { 
            flex: 1; 
            padding: clamp(1rem, 2vw, 1.5rem); 
            background: #f1f5f9;
            overflow-x: auto;
        }

        @media (max-width: 768px) {
            .main {
                padding: clamp(0.75rem, 1.5vw, 1rem);
            }
        }

        .topbar { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 10px;
        }

        .topbar-title { 
            font-size: clamp(14px, 2vw, 16px); 
            font-weight: 600; 
            color: #1e293b; 
        }

        .avatar { 
            width: 34px; 
            height: 34px; 
            border-radius: 50%; 
            background: #0d9488; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 13px; 
            font-weight: 600; 
            color: #fff; 
        }

        .logout-btn { 
            font-size: clamp(10px, 1.5vw, 12px); 
            padding: 6px 14px; 
            border-radius: 8px; 
            border: 1px solid #e2e8f0; 
            background: #fff; 
            color: #64748b; 
            cursor: pointer; 
            text-decoration: none; 
        }
        .logout-btn:hover { background: #fee2e2; color: #dc2626; }

        /* TABLE CARD */
        .card { 
            background: #fff; 
            border-radius: 12px; 
            border: 0.5px solid #e2e8f0; 
            padding: clamp(0.75rem, 2vw, 1.2rem); 
            overflow-x: auto;
        }

        .card-title { 
            font-size: clamp(12px, 1.5vw, 14px); 
            font-weight: 600; 
            color: #1e293b; 
            margin-bottom: 1rem; 
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            font-size: clamp(11px, 1.3vw, 13px); 
            min-width: 600px;
        }

        thead tr { background: #f8fafc; }

        th { 
            padding: clamp(8px, 1.5vw, 10px) clamp(10px, 1.5vw, 14px); 
            text-align: left; 
            font-size: clamp(10px, 1.2vw, 11px); 
            font-weight: 600; 
            color: #94a3b8; 
            letter-spacing: 0.5px; 
            border-bottom: 1px solid #e2e8f0; 
        }

        td { 
            padding: clamp(8px, 1.5vw, 12px) clamp(10px, 1.5vw, 14px); 
            color: #1e293b; 
            border-bottom: 0.5px solid #f1f5f9; 
            vertical-align: middle; 
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f8fafc; }

        /* BADGES */
        .badge { 
            font-size: clamp(9px, 1.2vw, 10px); 
            padding: 4px 10px; 
            border-radius: 20px; 
            font-weight: 500; 
            white-space: nowrap;
        }

        .b-new     { background: #E1F5EE; color: #0F6E56; }
        .b-pending { background: #FAEEDA; color: #BA7517; }
        .b-done    { background: #FBEAF0; color: #D4537E; }

        /* STATUS SELECT */
        .status-select { 
            font-size: clamp(10px, 1.2vw, 11px); 
            padding: 4px 8px; 
            border-radius: 6px; 
            border: 1px solid #e2e8f0; 
            background: #f8fafc; 
            color: #1e293b; 
            cursor: pointer; 
        }

        @media (max-width: 480px) {
            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }

            table {
                font-size: 11px;
            }

            th, td {
                padding: 6px 8px;
            }
        }
    </style>
</head>
<body>
<div class="dash">

    {{-- SIDEBAR --}}
    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-store me-2"></i> Mercy Crackers</div>
        <a href="{{ route('admin.dashboard') }}"  class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
        <a href="{{ route('admin.enquiries') }}"  class="nav-item active"><i class="fas fa-envelope"></i> Enquiries</a>
        <a href="{{ route('admin.products') }}"   class="nav-item"><i class="fas fa-box"></i> Products</a>
        <a href="{{ route('admin.orders') }}"     class="nav-item"><i class="fas fa-shopping-cart"></i> Orders</a>
        <a href="{{ route('admin.users') }}" class="nav-item"><i class="fas fa-users"></i> Users</a>
        <a href="{{ route('admin.settings') }}" class="nav-item"><i class="fas fa-cog"></i> Settings</a>
    </div>

    {{-- MAIN --}}
    <div class="main">

        {{-- TOPBAR --}}
        <div class="topbar">
            <p class="topbar-title">Enquiries</p>
            <div class="d-flex align-items-center gap-2">
                <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="card">
            <p class="card-title">All Enquiries ({{ $enquiries->total() }})</p>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NAME</th>
                        <th>PHONE</th>
                        <th>EMAIL</th>
                        <th>SUBJECT</th>
                        <th>MESSAGE</th>
                        <th>STATUS</th>
                        <th>DATE</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enquiries as $enq)
                    <tr>
                        <td>{{ $enq->id }}</td>
                        <td><strong>{{ $enq->name }}</strong></td>
                        <td>{{ $enq->phone ?? '-' }}</td>
                        <td>{{ $enq->email ?? '-' }}</td>
                        <td>{{ $enq->subject ?? '-' }}</td>
                        <td style="max-width:180px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $enq->message ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $enq->status == 'new' ? 'b-new' : ($enq->status == 'pending' ? 'b-pending' : 'b-done') }}">
                                {{ ucfirst($enq->status) }}
                            </span>
                        </td>
                        <td style="color:#94a3b8; font-size:11px;">{{ $enq->created_at->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align:center; color:#94a3b8; padding:2rem;">No enquiries found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $enquiries->links() }}
            </div>
        </div>

    </div>
</div>
</body>
</html>