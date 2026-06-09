<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Mercy Crackers</title>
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
                padding: 1rem;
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
            cursor: pointer; 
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
            overflow-x: hidden;
        }

        @media (max-width: 768px) {
            .main {
                padding: clamp(0.75rem, 1.5vw, 1.5rem);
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
        .logout-btn:hover { background: #fee2e2; color: #dc2626; border-color: #fca5a5; }

        /* STAT CARDS */
        .stats { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); 
            gap: clamp(10px, 2vw, 12px); 
            margin-bottom: 1.5rem; 
        }

        @media (max-width: 768px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .stats {
                grid-template-columns: 1fr;
            }
        }

        .stat-card { 
            background: #fff; 
            border-radius: 12px; 
            border: 0.5px solid #e2e8f0; 
            padding: clamp(0.75rem, 2vw, 1.1rem); 
        }
        
        .stat-icon { 
            width: 38px; 
            height: 38px; 
            border-radius: 8px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin-bottom: 12px; 
            font-size: clamp(16px, 2vw, 18px); 
        }
        .ic-teal  { background: #E1F5EE; color: #0d9488; }
        .ic-blue  { background: #E6F1FB; color: #185FA5; }
        .ic-green { background: #EAF3DE; color: #3B6D11; }
        .ic-amber { background: #FAEEDA; color: #BA7517; }
        
        .stat-val   { 
            font-size: clamp(18px, 4vw, 24px); 
            font-weight: 600; 
            color: #1e293b; 
            margin-bottom: 2px; 
        }
        .stat-label { 
            font-size: clamp(10px, 1.5vw, 11px); 
            color: #94a3b8; 
        }

        /* BOTTOM CARDS */
        .bottom { 
            display: grid; 
            grid-template-columns: 1.2fr 1fr; 
            gap: clamp(10px, 2vw, 12px); 
        }

        @media (max-width: 768px) {
            .bottom {
                grid-template-columns: 1fr;
            }
        }

        .card { 
            background: #fff; 
            border-radius: 12px; 
            border: 0.5px solid #e2e8f0; 
            padding: clamp(0.75rem, 2vw, 1.1rem); 
            overflow-x: auto;
        }
        
        .card-title { 
            font-size: clamp(12px, 1.5vw, 13px); 
            font-weight: 600; 
            color: #1e293b; 
            margin-bottom: 1rem; 
        }

        /* ENQUIRY TABLE */
        .enq-item { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 9px 0; 
            border-bottom: 0.5px solid #f1f5f9;
            flex-wrap: wrap;
            gap: 8px;
        }
        .enq-item:last-child { border-bottom: none; }
        .enq-name { 
            font-size: clamp(11px, 1.5vw, 12px); 
            font-weight: 600; 
            color: #1e293b; 
        }
        .enq-sub  { 
            font-size: clamp(10px, 1.2vw, 11px); 
            color: #94a3b8; 
        }
        .badge { 
            font-size: clamp(9px, 1.2vw, 10px); 
            padding: 3px 10px; 
            border-radius: 20px; 
            font-weight: 500; 
            white-space: nowrap;
        }
        .b-new     { background: #E1F5EE; color: #0F6E56; }
        .b-pending { background: #FAEEDA; color: #BA7517; }
        .b-done    { background: #FBEAF0; color: #D4537E; }

        /* CATEGORY BARS */
        .cat-item { 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            padding: 8px 0; 
            border-bottom: 0.5px solid #f1f5f9;
            flex-wrap: wrap;
        }
        .cat-item:last-child { border-bottom: none; }
        .cat-dot  { 
            width: 8px; 
            height: 8px; 
            border-radius: 50%; 
            flex-shrink: 0; 
        }
        .cat-name { 
            font-size: clamp(11px, 1.5vw, 12px); 
            color: #1e293b; 
            flex: 1; 
            min-width: 80px;
        }
        .cat-count { 
            font-size: clamp(11px, 1.5vw, 12px); 
            font-weight: 500; 
            color: #94a3b8; 
        }
        .bar-wrap { 
            flex: 1; 
            height: 6px; 
            background: #f1f5f9; 
            border-radius: 3px; 
            margin: 0 10px; 
            min-width: 100px;
        }
        .bar { height: 6px; border-radius: 3px; }
    </style>
</head>
<body>
<div class="dash">

    {{-- SIDEBAR --}}
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-store me-2"></i> Mercy Crackers
        </div>
        <a href="{{ route('admin.dashboard') }}"  class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> Dashboard</a>
        <a href="{{ route('admin.enquiries') }}"  class="nav-item {{ request()->routeIs('admin.enquiries') ? 'active' : '' }}"><i class="fas fa-envelope"></i> Enquiries</a>
        <a href="{{ route('admin.products') }}"   class="nav-item {{ request()->routeIs('admin.products') ? 'active' : '' }}"><i class="fas fa-box"></i> Products</a>
        <a href="{{ route('admin.orders') }}"     class="nav-item {{ request()->routeIs('admin.orders') ? 'active' : '' }}"><i class="fas fa-shopping-cart"></i> Orders</a>
        <a href="{{ route('admin.users') }}"      class="nav-item {{ request()->routeIs('admin.users') ? 'active' : '' }}"><i class="fas fa-users"></i> Users</a>
        <a href="{{ route('admin.settings') }}"   class="nav-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}"><i class="fas fa-cog"></i> Settings</a>
    </div>

    {{-- MAIN --}}
    <div class="main">

        {{-- TOPBAR --}}
        <div class="topbar">
            <p class="topbar-title">Good morning, {{ Auth::user()->name }}! 👋</p>
            <div class="d-flex align-items-center gap-2">
                <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>

        {{-- STAT CARDS --}}
        <div class="stats">
            <div class="stat-card">
                <div class="stat-icon ic-teal"><i class="fas fa-envelope"></i></div>
                <div class="stat-val">{{ $totalEnquiries }}</div>
                <div class="stat-label">Total Enquiries</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon ic-blue"><i class="fas fa-users"></i></div>
                <div class="stat-val">{{ $totalUsers }}</div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon ic-green"><i class="fas fa-box"></i></div>
                <div class="stat-val">9</div>
                <div class="stat-label">Categories</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon ic-amber"><i class="fas fa-clock"></i></div>
                <div class="stat-val">{{ $pendingEnquiries ?? 0 }}</div>
                <div class="stat-label">Pending</div>
            </div>
        </div>

        {{-- BOTTOM --}}
        <div class="bottom">

            {{-- RECENT ENQUIRIES --}}
            <div class="card">
                <p class="card-title">Recent Enquiries</p>
                @forelse($recentEnquiries ?? [] as $enq)
                <div class="enq-item">
                    <div>
                        <p class="enq-name">{{ $enq->name }}</p>
                        <p class="enq-sub">{{ $enq->subject }}</p>
                    </div>
                    <span class="badge {{ $enq->status == 'new' ? 'b-new' : ($enq->status == 'pending' ? 'b-pending' : 'b-done') }}">
                        {{ ucfirst($enq->status) }}
                    </span>
                </div>
                @empty
                <p style="font-size:12px; color:#94a3b8;">No enquiries yet.</p>
                @endforelse
            </div>

            {{-- TOP CATEGORIES --}}
            <div class="card">
                <p class="card-title">Top Categories</p>
                <div class="cat-item">
                    <div class="cat-dot" style="background:#0d9488"></div>
                    <span class="cat-name">Aerial Shots</span>
                    <div class="bar-wrap"><div class="bar" style="width:85%;background:#0d9488"></div></div>
                    <span class="cat-count">85</span>
                </div>
                <div class="cat-item">
                    <div class="cat-dot" style="background:#185FA5"></div>
                    <span class="cat-name">Rockets</span>
                    <div class="bar-wrap"><div class="bar" style="width:70%;background:#185FA5"></div></div>
                    <span class="cat-count">70</span>
                </div>
                <div class="cat-item">
                    <div class="cat-dot" style="background:#3B6D11"></div>
                    <span class="cat-name">Flower Pots</span>
                    <div class="bar-wrap"><div class="bar" style="width:55%;background:#3B6D11"></div></div>
                    <span class="cat-count">55</span>
                </div>
                <div class="cat-item">
                    <div class="cat-dot" style="background:#BA7517"></div>
                    <span class="cat-name">Bombs</span>
                    <div class="bar-wrap"><div class="bar" style="width:40%;background:#BA7517"></div></div>
                    <span class="cat-count">40</span>
                </div>
                <div class="cat-item">
                    <div class="cat-dot" style="background:#D4537E"></div>
                    <span class="cat-name">Ground Chakkars</span>
                    <div class="bar-wrap"><div class="bar" style="width:30%;background:#D4537E"></div></div>
                    <span class="cat-count">30</span>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>