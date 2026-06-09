<!DOCTYPE html>
<html>
<head>
    <title>Settings - Mercy Crackers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; }
        .dash { display: flex; min-height: 100vh; flex-direction: row; }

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

        .main { 
            flex: 1; 
            padding: clamp(1rem, 2vw, 1.5rem); 
            overflow-x: auto;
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

        .card { 
            background: #fff; 
            border-radius: 12px; 
            border: 0.5px solid #e2e8f0; 
            padding: clamp(1rem, 2vw, 1.5rem); 
            max-width: 600px; 
        }

        .card-title { 
            font-size: clamp(12px, 1.5vw, 14px); 
            font-weight: 600; 
            color: #1e293b; 
            margin-bottom: 1.2rem; 
        }

        label { 
            font-size: clamp(11px, 1.5vw, 12px); 
            font-weight: 500; 
            color: #64748b; 
            margin-bottom: 5px; 
            display: block; 
        }

        input { 
            width: 100%; 
            padding: clamp(7px, 1.5vw, 9px) clamp(10px, 1.5vw, 12px); 
            border-radius: 8px; 
            border: 1px solid #e2e8f0; 
            font-size: clamp(12px, 1.5vw, 13px); 
            color: #1e293b; 
            margin-bottom: 1rem; 
        }

        input:focus { outline: none; border-color: #0d9488; }

        .save-btn { 
            background: #0d9488; 
            color: #fff; 
            border: none; 
            padding: clamp(8px, 1.5vw, 10px) clamp(18px, 3vw, 24px); 
            border-radius: 8px; 
            font-size: clamp(12px, 1.5vw, 13px); 
            font-weight: 500; 
            cursor: pointer; 
        }

        .save-btn:hover { background: #0b7c70; }

        @media (max-width: 768px) {
            .main {
                padding: clamp(0.75rem, 1.5vw, 1rem);
            }
        }

        @media (max-width: 480px) {
            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .card {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
<div class="dash">
    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-store me-2"></i> Mercy Crackers</div>
        <a href="{{ route('admin.dashboard') }}"  class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
        <a href="{{ route('admin.enquiries') }}"  class="nav-item"><i class="fas fa-envelope"></i> Enquiries</a>
        <a href="{{ route('admin.products') }}"   class="nav-item"><i class="fas fa-box"></i> Products</a>
        <a href="{{ route('admin.orders') }}"     class="nav-item"><i class="fas fa-shopping-cart"></i> Orders</a>
        <a href="{{ route('admin.users') }}"      class="nav-item"><i class="fas fa-users"></i> Users</a>
        <a href="{{ route('admin.settings') }}"   class="nav-item active"><i class="fas fa-cog"></i> Settings</a>
    </div>

    <div class="main">
        <div class="topbar">
            <p class="topbar-title">Settings</p>
            <div class="d-flex align-items-center gap-2">
                <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>

        <div class="card">
            <p class="card-title">Profile Settings</p>
            <form>
                @csrf
                <label>Name</label>
                <input type="text" value="{{ Auth::user()->name }}">
                <label>Email</label>
                <input type="email" value="{{ Auth::user()->email }}">
                <label>New Password</label>
                <input type="password" placeholder="Leave blank to keep current">
                <label>Confirm Password</label>
                <input type="password" placeholder="Confirm new password">
                <button type="submit" class="save-btn">Save Changes</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>