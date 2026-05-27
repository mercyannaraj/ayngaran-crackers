<!DOCTYPE html>
<html>
<head>
    <title>Ayngaran Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="d-flex">
        {{-- Sidebar --}}
        <div style="width:250px; min-height:100vh; background:#1a1040; color:white; padding:20px;">
            <h5 class="mb-4">🎆 Ayngaran Admin</h5>
            <ul class="nav flex-column gap-2">
                <li><a href="{{ route('admin.dashboard') }}"  class="nav-link text-white"><i class="fas fa-home me-2"></i> Dashboard</a></li>
                <li><a href="{{ route('admin.enquiries') }}"  class="nav-link text-white"><i class="fas fa-envelope me-2"></i> Enquiries</a></li>
                <li><a href="{{ route('admin.products') }}"   class="nav-link text-white"><i class="fas fa-box me-2"></i> Products</a></li>
            </ul>
        </div>
        {{-- Main Content --}}
        <div class="flex-grow-1 p-4" style="background:#f8f4ff; min-height:100vh;">
            @yield('content')
        </div>
    </div>
</body>
</html>