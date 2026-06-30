<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Persediaan Barang')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f4f9; }
        .sidebar { width: 280px; background: linear-gradient(180deg, #1a3c5c 0%, #0f2c44 100%); color: white; position: fixed; height: 100vh; overflow-y: auto; }
        .sidebar-header { padding: 24px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h4 { font-weight: 700; margin: 10px 0 0; }
        .sidebar .nav-link { color: rgba(255,255,255,0.85); padding: 12px 20px; margin: 4px 12px; border-radius: 12px; transition: 0.2s; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,0.12); transform: translateX(4px); }
        .sidebar .nav-link.active { background: rgba(255,255,255,0.2); }
        .sidebar .nav-link i { width: 28px; margin-right: 10px; }
        .main-content { margin-left: 280px; padding: 20px; min-height: 100vh; }
        .top-navbar { background: white; padding: 12px 24px; border-radius: 20px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .menu-toggle { display: none; background: none; border: none; font-size: 1.5rem; color: #1a3c5c; }
        .user-avatar { width: 40px; height: 40px; background: linear-gradient(135deg, #1a3c5c, #0f2c44); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; }
        @media (max-width: 992px) { .sidebar { transform: translateX(-100%); position: fixed; z-index: 1000; } .sidebar.show { transform: translateX(0); } .main-content { margin-left: 0; } .menu-toggle { display: block; } }
        .card { border: none; border-radius: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); transition: 0.2s; }
        .card:hover { transform: translateY(-2px); }
        
        /* ============= ALERT STYLING ============= */
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; border-radius: 12px; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; border-radius: 12px; }
        .alert-warning { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; border-radius: 12px; }
        .alert-info { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; border-radius: 12px; }
        
        /* ============= LOADING OVERLAY ============= */
        #loadingOverlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.85);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            backdrop-filter: blur(4px);
        }
        #loadingOverlay.show {
            display: flex;
        }
        .spinner-custom {
            width: 60px;
            height: 60px;
            border: 5px solid #e2e9f2;
            border-top-color: #1a3c5c;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .loading-text {
            margin-top: 16px;
            color: #1a3c5c;
            font-weight: 500;
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- LOADING OVERLAY --}}
    <div id="loadingOverlay">
        <div class="spinner-custom"></div>
        <p class="loading-text">⏳ Sedang memproses...</p>
    </div>

    <div class="sidebar" id="sidebar">
        @include('layouts.sidebar')
    </div>

    <div class="main-content">
        <div class="top-navbar">
            <div>
                <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
                <span class="ms-2 d-none d-sm-inline fw-semibold">@yield('title')</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="d-none d-md-inline text-muted">
                    <i class="fas fa-user-circle"></i> {{ Auth::user()->username }} ({{ ucfirst(Auth::user()->role) }})
                </span>
                <div class="user-avatar">{{ substr(Auth::user()->username, 0, 1) }}</div>
            </div>
        </div>

        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar
        document.getElementById('menuToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });

        // Close sidebar on outside click (mobile)
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.getElementById('menuToggle');
            if (window.innerWidth <= 992 && sidebar?.classList.contains('show')) {
                if (!sidebar.contains(event.target) && !toggle?.contains(event.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });

        // ============= LOADING SPINNER =============
        function showLoading() {
            document.getElementById('loadingOverlay').classList.add('show');
        }

        function hideLoading() {
            document.getElementById('loadingOverlay').classList.remove('show');
        }

        // Tampilkan loading saat klik tombol PDF / Export
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('a[href*="export=pdf"]').forEach(function(el) {
                el.addEventListener('click', function(e) {
                    showLoading();
                });
            });

            // Sembunyikan loading setelah 5 detik (fallback jika redirect lambat)
            document.querySelectorAll('a[href*="export=pdf"]').forEach(function(el) {
                el.addEventListener('click', function(e) {
                    setTimeout(hideLoading, 5000);
                });
            });
        });

        // Auto-hide alert setelah 5 detik
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
                    alert.classList.remove('show');
                });
            }, 5000);
        });
    </script>
    @stack('scripts')
</body>
</html>