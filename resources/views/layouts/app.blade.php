<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { 
            background-color: #f8f9fa; 
            padding-top: 0;
        }
        .navbar {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: 600;
        }
        .sidebar {
            position: fixed;
            top: 56px;
            left: 0;
            bottom: 0;
            width: 250px;
            background: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            padding: 20px 0;
            z-index: 100;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: calc(100vh - 56px);
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar-menu li {
            padding: 0;
        }
        .sidebar-menu a {
            display: block;
            padding: 12px 25px;
            color: #333;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        .sidebar-menu a:hover {
            background-color: #f8f9fa;
            color: #4f46e5;
            border-left-color: #4f46e5;
        }
        .sidebar-menu a.active {
            background-color: #f0f0ff;
            color: #4f46e5;
            border-left-color: #4f46e5;
            font-weight: 500;
        }
        .sidebar-menu i {
            width: 20px;
            margin-right: 10px;
            text-align: center;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: none;
        }
        .status-badge { 
            font-size: 0.8rem; 
            padding: 4px 8px; 
        }
        .status-new { background-color: #dc3545; color: white; }
        .status-in_progress { background-color: #ffc107; color: black; }
        .status-processed { background-color: #198754; color: white; }
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    @auth
    <nav class="navbar navbar-dark navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-gear-fill me-2"></i>Mini-CRM
            </a>
            
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                        <div class="me-2">
                            <div class="text-white fw-semibold">{{ Auth::user()->name }}</div>
                            <small class="text-white-50">
                                {{ Auth::user()->getRoleNames()->first() ?? 'Пользователь' }}
                            </small>
                        </div>
                        <i class="bi bi-person-circle fs-4"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-right me-2"></i>Выйти
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="sidebar d-none d-md-block">
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>Главная
                </a>
            </li>
            <li>
                <a href="{{ route('admin.tickets.index') }}" class="{{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">
                    <i class="bi bi-ticket-detailed"></i>Все заявки
                </a>
            </li>
            <li>
                <a href="{{ route('admin.tickets.index', ['status' => 'new']) }}">
                    <i class="bi bi-exclamation-circle"></i>Новые
                    @php
                        $newCount = \App\Models\Ticket::where('status', 'new')->count();
                    @endphp
                    @if($newCount > 0)
                        <span class="badge bg-danger float-end mt-1">{{ $newCount }}</span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('admin.tickets.index', ['status' => 'in_progress']) }}">
                    <i class="bi bi-gear"></i>В работе
                </a>
            </li>
            <li>
                <a href="{{ route('admin.tickets.index', ['status' => 'processed']) }}">
                    <i class="bi bi-check-circle"></i>Обработанные
                </a>
            </li>
            <li class="mt-4">
                <a href="{{ route('widget') }}" target="_blank">
                    <i class="bi bi-box-arrow-up-right"></i>Виджет
                </a>
            </li>
        </ul>
    </div>
    @endauth

    <div class="{{ Auth::check() ? 'main-content' : '' }}">
        <div class="container-fluid">
            @yield('content')
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>