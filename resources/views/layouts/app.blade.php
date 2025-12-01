<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Manajemen Asset')</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}"> {{-- ✅ Tambahan agar dashboard.css aktif --}}
</head>

<body>
    {{-- SIDEBAR --}}
    <div class="sidebar" id="sidebar">
        <div class="sidebar-logo text-center mb-4">
            <img src="{{ asset('images/diskominfo.png') }}" alt="Logo" class="logo">
        </div>

        <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="fa fa-home"></i><span>Dashboard</span>
        </a>

        {{-- DATA ASSET --}}
        @can('lihat-asset')
        <a href="{{ route('asset.index') }}" class="{{ request()->is('asset*') ? 'active' : '' }}">
            <i class="fa-solid fa-cube"></i><span>Data Asset</span>
        </a>
        @endcan

        {{-- DATA ASSET KELUAR --}}
        @can('lihat-asset_keluar')
        <a href="{{ route('asset_keluar.index') }}" class="{{ request()->is('asset_keluar*') ? 'active' : '' }}">
            <i class="fa-solid fa-arrow-up-right-from-square"></i><span>Data Asset Keluar</span>
        </a>
        @endcan

        {{-- BARANG --}}
        @can('lihat-barang')
        <a href="{{ route('barang.index') }}" class="{{ request()->is('barang*') ? 'active' : '' }}">
            <i class="fa fa-box"></i><span>Barang</span>
        </a>
        @endcan

        {{-- ASAL PEROLEHAN --}}
        @can('lihat-asal_perolehan')
        <a href="{{ route('asal_perolehan.index') }}" class="{{ request()->is('asal_perolehan*') ? 'active' : '' }}">
            <i class="fa fa-university"></i><span>Asal Perolehan</span>
        </a>
        @endcan

        {{-- PEMINJAM --}}
        @can('lihat-peminjam')
        <a href="{{ route('peminjam.index') }}" class="{{ request()->is('peminjam*') ? 'active' : '' }}">
            <i class="fa fa-user-check"></i><span>Peminjam / Penerima</span>
        </a>
        @endcan

        {{-- USER --}}
        @can('lihat-user')
        <a href="{{ route('user.index') }}" class="{{ request()->is('user*') ? 'active' : '' }}">
            <i class="fa fa-users"></i><span>User</span>
        </a>
        @endcan

        {{-- ROLE --}}
        @can('lihat-role')
        <a href="{{ route('roles.index') }}" class="{{ request()->is('roles*') ? 'active' : '' }}">
            <i class="fa fa-key"></i><span>Role</span>
        </a>
        @endcan
    </div>

    {{-- MAIN CONTENT --}}
    <div class="main-content" id="mainContent">
        {{-- NAVBAR --}}
        <nav class="navbar navbar-dark navbar-custom fixed-top shadow-sm px-3 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <span class="toggle-btn me-3" id="toggleSidebar">
                    <i class="fa fa-bars"></i>
                </span>
                <h5 class="mb-0">Manajemen Asset</h5>
            </div>

            {{-- Tombol Profil --}}
            <div class="navbar-profile" id="profileButton" style="cursor: pointer;">
                <img src="{{ asset('logoo.jpg') }}" alt="User" class="rounded-circle"
                     style="width:35px; height:35px; object-fit:cover;">
                <span class="text-white ms-2">
                    {{ Auth::user()->getRoleNames()->first() ?? 'Tamu' }}
                </span>
            </div>
        </nav>

        {{-- Kotak Profil (popup sederhana) --}}
        <div id="profileBox" 
             style="display:none; position:fixed; top:80px; right:20px; background:white; 
                    box-shadow:0 4px 10px rgba(0,0,0,0.2); border-radius:10px; 
                    padding:15px; width:220px; z-index:2000; text-align:center;">
            
            <img src="{{ asset('logoo.jpg') }}" 
                 class="rounded-circle mb-2" 
                 style="width:60px; height:60px; object-fit:cover; border:2px solid #ddd;">
                 
            <h6 class="mb-1">{{ Auth::user()->username ?? 'Tamu' }}</h6>
            <p class="text-muted mb-2" style="font-size:14px;">
                Role: {{ Auth::user()->getRoleNames()->first() ?? '-' }}
            </p>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger w-100">Logout</button>
            </form>
        </div>

        {{-- ISI HALAMAN --}}
        <div class="content-wrapper">
            @yield('content')
        </div>
    </div>

    {{-- SCRIPT --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Sidebar Toggle --}}
    <script>
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        });
    </script>

    {{-- SWEETALERT --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            confirmButtonText: 'OK',
            confirmButtonColor: '#3085d6'
        });
    </script>
    @endif

    {{-- Popup Profil --}}
    <script>
        const profileButton = document.getElementById('profileButton');
        const profileBox = document.getElementById('profileBox');

        profileButton.addEventListener('click', () => {
            profileBox.style.display = 
                (profileBox.style.display === 'none' || profileBox.style.display === '') 
                ? 'block' : 'none';
        });

        document.addEventListener('click', (e) => {
            if (!profileButton.contains(e.target) && !profileBox.contains(e.target)) {
                profileBox.style.display = 'none';
            }
        });
    </script>

</body>
</html>
