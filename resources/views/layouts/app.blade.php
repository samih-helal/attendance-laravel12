<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'نظام إدارة الحضور والغياب — جامعة')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #1e3a5f;
            --primary-clear: #3b82f6;
            --primary-dark: #1e3a5f;
            --secondary-bg: #f8fafc;
            --card-bg: #ffffff;
            --text-primary: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --success-bg: #d1fae5;
            --success-text: #065f46;
            --danger-bg: #fee2e2;
            --danger-text: #991b1b;
            --warning-bg: #fef3c7;
            --warning-text: #92400e;
            --info-bg: #dbeafe;
            --info-text: #1e40af;
        }

        body {
            background-color: var(--secondary-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-primary);
        }

        .navbar-custom {
            background-color: var(--primary-navy);
            border-bottom: 3px solid var(--primary-clear);
            padding: 0.75rem 1.5rem;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            color: #ffffff !important;
        }

        .sidebar {
            background-color: var(--primary-navy);
            min-height: calc(100vh - 62px);
            padding: 1.5rem 0;
            border-left: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.85);
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            margin: 0.25rem 1rem;
            transition: all 0.2s;
            font-weight: 500;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: var(--primary-clear);
            color: #ffffff;
        }

        .sidebar .nav-link i {
            margin-left: 0.5rem;
            font-size: 1.1rem;
        }

        .card {
            border: 1px solid var(--border-color);
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            background-color: var(--card-bg);
        }

        .card-header {
            background-color: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            font-weight: 600;
            padding: 1rem 1.25rem;
            color: var(--primary-navy);
        }

        .stat-card {
            border: none;
            border-radius: 1rem;
            padding: 1.5rem;
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-card.blue { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white; }
        .stat-card.green { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; }
        .stat-card.orange { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; }
        .stat-card.purple { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; }

        .stat-card .icon-box {
            font-size: 2.5rem;
            opacity: 0.9;
        }

        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: 700;
        }

        .stat-card .stat-label {
            font-size: 0.875rem;
            opacity: 0.9;
        }

        .table thead th {
            background-color: var(--primary-navy);
            color: white;
            font-weight: 600;
            border: none;
            padding: 0.875rem 1rem;
        }

        .table tbody tr {
            border-bottom: 1px solid var(--border-color);
        }

        .table tbody tr:hover {
            background-color: var(--secondary-bg);
        }

        .table td {
            padding: 0.875rem 1rem;
            vertical-align: middle;
        }

        .badge-present { background-color: var(--success-bg); color: var(--success-text); padding: 0.375rem 0.75rem; border-radius: 0.5rem; font-weight: 600; }
        .badge-absent { background-color: var(--danger-bg); color: var(--danger-text); padding: 0.375rem 0.75rem; border-radius: 0.5rem; font-weight: 600; }
        .badge-late { background-color: var(--warning-bg); color: var(--warning-text); padding: 0.375rem 0.75rem; border-radius: 0.5rem; font-weight: 600; }
        .badge-excused { background-color: var(--info-bg); color: var(--info-text); padding: 0.375rem 0.75rem; border-radius: 0.5rem; font-weight: 600; }

        .btn-primary {
            background-color: var(--primary-clear);
            border-color: var(--primary-clear);
            padding: 0.625rem 1.25rem;
            font-weight: 600;
            border-radius: 0.5rem;
        }

        .btn-primary:hover {
            background-color: var(--primary-navy);
            border-color: var(--primary-navy);
        }

        .btn-outline-primary {
            color: var(--primary-clear);
            border-color: var(--primary-clear);
            padding: 0.625rem 1.25rem;
            font-weight: 600;
            border-radius: 0.5rem;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-clear);
            color: white;
        }

        .form-control, .form-select {
            border-color: var(--border-color);
            border-radius: 0.5rem;
            padding: 0.625rem 1rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-clear);
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
        }

        .alert {
            border-radius: 0.75rem;
            border: none;
        }

        .page-header {
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--primary-clear) 100%);
            color: white;
            padding: 2rem 1.5rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
        }

        .page-header h1 {
            font-weight: 700;
            margin: 0;
        }

        .page-header .breadcrumb {
            margin-bottom: 0;
        }

        .page-header .breadcrumb-item a {
            color: rgba(255,255,255,0.8);
        }

        .page-header .breadcrumb-item.active {
            color: white;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                min-height: auto;
                padding: 1rem 0;
            }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('lectures.index') }}">
            <i class="bi bi-mortarboard-fill me-2"></i>
            نظام إدارة الحضور والغياب
        </a>
        @if(session()->has('user'))
        <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <i class="bi bi-list fs-3"></i>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            {{-- On small screens the sidebar is hidden, so the same links are shown here. --}}
            <div class="navbar-nav d-lg-none mt-3">
                @include('layouts._nav_links', ['linkClass' => 'text-white'])
            </div>
            <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0 me-lg-auto">
                <div class="text-white">
                    <small class="d-block opacity-75">مرحباً،</small>
                    <strong>{{ session('user.name') }}</strong>
                </div>
                <span class="badge {{ session('user.role') === 'manager' ? 'bg-warning text-dark' : 'bg-light text-dark' }}">
                    {{ session('user.role') === 'manager' ? 'مدير' : 'موظف' }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light btn-sm" type="submit">
                        <i class="bi bi-box-arrow-right"></i> خروج
                    </button>
                </form>
            </div>
        </div>
        @else
        <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">
            <i class="bi bi-box-arrow-in-right"></i> دخول
        </a>
        @endif
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        @if(session()->has('user'))
        <div class="col-lg-2 d-none d-lg-block sidebar">
            <nav class="nav flex-column">
                @include('layouts._nav_links')
            </nav>
        </div>
        @endif

        <div class="col-lg-10 col-12 py-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
