<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Ayngaran Crackers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f4ff; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .login-card { background: #fff; border-radius: 16px; padding: 40px; width: 100%; max-width: 400px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
        .btn-admin { background: linear-gradient(135deg, #D85A30, #cc5de8); border: none; color: #fff; width: 100%; padding: 12px; border-radius: 8px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="login-card">
        <h4 class="text-center mb-1">🎆 Ayngaran Crackers</h4>
        <p class="text-center text-muted mb-4">Admin Login</p>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="admin@gmail.com" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-admin">Login →</button>
        </form>
    </div>
</body>
</html>