<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rice Selling System</title>
    <style>
        :root {
            --bg: #eef2ff;
            --panel: #ffffff;
            --text: #1f2937;
            --muted: #64748b;
            --primary: #4338ca;
            --primary-hover: #3730a3;
            --success: #16a34a;
            --warning: #ca8a04;
            --danger: #dc2626;
            --shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(180deg, #eef2ff 0%, #f8fafc 100%);
            color: var(--text);
        }

        header {
            background: #312e81;
            color: #fff;
            padding: 18px 26px;
        }
        
        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
        }

        nav {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        nav a {
            background: #dedbff;
            padding: 12px 18px;
            border-radius: 999px;
            color: rgba(24, 32, 52, 0.85);
            text-decoration: none;
            font-weight: 700;
            font-size: .95rem;
            transition: color 0.2s ease;
        }

        nav a:hover {
            color: #f8fafc;
        }

        .logout-form {
            margin: 0;
        }

        .logout-form button {
            background: #ef4444;
            color: #fff;
            border: none;
            border-radius: 999px;
            padding: 12px 18px;
            cursor: pointer;
            font-weight: 700;
            font-size: .95rem;
        }

        .logout-form button:hover {
            background: #dc2626;
        }

        .container {
            max-width: 1120px;
            margin: 24px auto;
            padding: 0 18px 32px;
        }

        .card {
            background: var(--panel);
            padding: 26px;
            border-radius: 24px;
            box-shadow: var(--shadow);
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
            font-size: 0.96rem;
        }

        th, td {
            padding: 20px 16px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        td.actions {
            text-align: center;
        }

        th {
            background: #f8fafc;
            color: #475569;
            font-weight: 900;
        }

        tbody tr:hover {
            background: #f8fbff;
        }

        input[type="text"], input[type="email"], input[type="password"], input[type="number"], select, textarea {
            width: 100%;
            padding: 12px;
            margin: 8px 0 16px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(67, 56, 202, 0.12);
        }

        button, .button, .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 110px;
            min-height: 42px;
            padding: 0 18px;
            border: none;
            border-radius: 999px;
            background: var(--primary);
            color: #fff;
            cursor: pointer;
            text-decoration: none;
            font-weight: 700;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        button:hover, .button:hover, .action-button:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .success {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 14px 18px;
            border-radius: 16px;
            margin-bottom: 18px;
        }

        .error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 14px 18px;
            border-radius: 16px;
            margin-bottom: 18px;
        }

        .actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .status-paid {
            color: var(--success);
            font-weight: 700;
        }

        .status-unpaid {
            color: var(--warning);
            font-weight: 700;
        }

        .page-header {
            margin-bottom: 32px;
        }

        .page-header h1 {
            font-size: 2rem;
            margin: 0;
            line-height: 1.1;
        }

        .page-description {
            margin: 10px 0 0;
            color: var(--muted);
            max-width: 680px;
            line-height: 1.6;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            padding: 24px 22px;
            border-radius: 24px;
            color: #fff;
            min-height: 140px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: var(--shadow);
        }

        .stat-label {
            opacity: 0.9;
            font-weight: 600;
        }

        .stat-value {
            font-size: 2.6rem;
            margin-top: 12px;
            line-height: 1;
        }

        .bg-blue { background: #4338ca; }
        .bg-green { background: #15803d; }
        .bg-teal { background: #0f766e; }
        .bg-orange { background: #c2410c; }

        .dashboard-section {
            display: grid;
            gap: 24px;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        }

        .table-card {
            background: var(--panel);
            padding: 22px;
            border-radius: 24px;
            box-shadow: var(--shadow);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 18px;
        }

        .section-header h2 {
            margin: 0;
            font-size: 1.4rem;
            color: var(--text);
        }

        .section-header .button {
            padding: 10px 18px;
        }
    
    </style>
</head>
<body>
    <header>
        <div class="container header-inner">
            <nav>
                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('rices.index') }}">Rice Menu</a>
                    <a href="{{ route('orders.index') }}">Orders</a>
                    <a href="{{ route('payments.index') }}">Payments</a>
                @else
                    <a href="{{ route('login') }}">Login</a>
                @endauth
            </nav>
            @auth
                <form class="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @endauth
        </div>
    </header>
    <div class="container">
        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="error">
                <ul style="margin:0; padding-left: 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="card">
            @yield('content')
        </div>
    </div>
</body>
</html>
