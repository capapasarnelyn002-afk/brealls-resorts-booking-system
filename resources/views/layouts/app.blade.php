<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <style>
        :root { --primary: #0f766e; --dark: #0f172a; --muted: #64748b; --bg: #f8fafc; --card: #ffffff; --danger: #dc2626; --warning: #d97706; --success: #16a34a; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; color: var(--dark); background: var(--bg); }
        a { color: var(--primary); text-decoration: none; }
        .nav { background: white; border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 10; }
        .container { max-width: 1180px; margin: 0 auto; padding: 0 18px; }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; min-height: 68px; gap: 16px; }
        .brand { font-weight: 800; font-size: 18px; color: var(--dark); }
        .nav-links { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .nav-links a, .nav-links button { border: 0; background: transparent; font: inherit; cursor: pointer; color: var(--dark); padding: 8px 10px; border-radius: 8px; }
        .nav-links a:hover, .nav-links button:hover { background: #ecfeff; }
        main { padding: 28px 0 60px; }
        .hero { background: linear-gradient(135deg, #0f766e, #14b8a6); color: white; padding: 42px; border-radius: 24px; margin-bottom: 24px; }
        .hero h1 { margin: 0 0 12px; font-size: clamp(28px, 5vw, 48px); }
        .hero p { max-width: 760px; line-height: 1.6; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; }
        .card { background: var(--card); border: 1px solid #e2e8f0; border-radius: 18px; padding: 18px; box-shadow: 0 8px 28px rgba(15, 23, 42, 0.04); }
        .card h3 { margin-top: 0; }
        .stat { font-size: 28px; font-weight: 800; color: var(--primary); }
        .muted { color: var(--muted); }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; background: var(--primary); color: white !important; border: none; border-radius: 10px; padding: 10px 14px; cursor: pointer; font-weight: 700; }
        .btn.secondary { background: #e2e8f0; color: var(--dark) !important; }
        .btn.danger { background: var(--danger); }
        .btn.warning { background: var(--warning); }
        .btn.success { background: var(--success); }
        .btn.small { padding: 7px 10px; font-size: 13px; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .alert { padding: 12px 14px; border-radius: 12px; margin-bottom: 18px; }
        .alert.success { background: #dcfce7; color: #166534; }
        .alert.error { background: #fee2e2; color: #991b1b; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 14px; overflow: hidden; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        th { background: #f1f5f9; font-size: 13px; text-transform: uppercase; color: #475569; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; }
        label { display: block; font-weight: 700; margin-bottom: 6px; }
        input, select, textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 10px; padding: 10px 12px; font: inherit; background: white; }
        textarea { min-height: 100px; }
        .field-error { color: var(--danger); font-size: 13px; margin-top: 4px; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #e2e8f0; color: #334155; text-transform: capitalize; }
        .badge.pending { background: #fef3c7; color: #92400e; }
        .badge.approved, .badge.paid, .badge.available { background: #dcfce7; color: #166534; }
        .badge.checked_in, .badge.partial { background: #dbeafe; color: #1d4ed8; }
        .badge.checked_out { background: #ede9fe; color: #6d28d9; }
        .badge.cancelled, .badge.rejected, .badge.unavailable, .badge.maintenance { background: #fee2e2; color: #991b1b; }
        .pagination { margin-top: 16px; }
        .section-title { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
        @media (max-width: 720px) { .nav-inner { align-items: flex-start; flex-direction: column; padding: 14px 0; } table { display: block; overflow-x: auto; } .hero { padding: 28px; } }
    </style>
</head>
<body>
<nav class="nav">
    <div class="container nav-inner">
        <a href="{{ route('home') }}" class="brand">Brealls Resorts</a>
        <div class="nav-links">
            <a href="{{ route('home') }}">Home</a>
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.users.index') }}">Users</a>
                    <a href="{{ route('admin.accommodations.index') }}">Accommodations</a>
                    <a href="{{ route('admin.reports.index') }}">Reports</a>
                @endif
                @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
                    <a href="{{ route('management.bookings.index') }}">Bookings</a>
                    <a href="{{ route('management.payments.index') }}">Payments</a>
                @endif
                @if(auth()->user()->isCustomer())
                    <a href="{{ route('customer.bookings.index') }}">My Reservations</a>
                    <a href="{{ route('customer.bookings.create') }}">Book Now</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </div>
</nav>

<main class="container">
    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>
