@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row g-0">
        <!-- Sidebar -->
        <nav class="col-12 col-md-2 bg-light sidebar d-flex flex-column">
            <div class="sidebar-sticky pt-3 flex-grow-1">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                            <i class="fas fa-users"></i> Manage Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            <i class="fas fa-home"></i> Back to Home
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main content -->
        <main role="main" class="col-12 col-md-10 ms-md-auto px-md-4 py-4">
            <div class="pb-2 mb-3 border-bottom">
                <h1 class="h2">@yield('admin-title', 'Admin Dashboard')</h1>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Whoops!</strong> There were some problems with your input.
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('admin-content')
        </main>
    </div>
</div>

<style>
    .sidebar {
        min-height: calc(100vh - 56px);
        position: sticky;
        top: 56px;
        box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
    }

    .sidebar-sticky {
        overflow-x: hidden;
        overflow-y: auto;
        max-height: calc(100vh - 56px - 3rem);
    }

    main {
        min-height: calc(100vh - 56px);
        background-color: #f8f9fa;
    }

    .nav-link {
        color: #666;
        text-decoration: none;
        padding: 0.75rem 1rem;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .nav-link:hover {
        color: #0056b3;
        background-color: #e9ecef;
    }

    .nav-link.active {
        color: #0056b3;
        background-color: #e7f1ff;
        font-weight: 500;
        border-left: 3px solid #0056b3;
        padding-left: calc(1rem - 3px);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .sidebar {
            min-height: auto;
            position: static;
            top: auto;
        }

        .sidebar-sticky {
            max-height: none;
        }

        main {
            margin-left: 0;
            min-height: auto;
        }
    }
</style>
@endsection
