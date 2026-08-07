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
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}"> 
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


         {{-- ASAL PEROLEHAN --}}
        @can('lihat-asal_perolehan')
        <a href="{{ route('asal_perolehan.index') }}" class="{{ request()->is('asal_perolehan*') ? 'active' : '' }}">
            <i class="fa fa-university"></i><span>Asal Perolehan</span>
        </a>
        @endcan

        @canany([
           'lihat-aset_kendaraan',
           'lihat-aset_elektronik',
           'lihat-aset_perabot_kantor'
       ])
       <li class="nav-item">
       
           <a class="nav-link d-flex align-items-center"
              data-bs-toggle="collapse"
              href="#menuDataAset"
              aria-expanded="{{
                   request()->routeIs('aset_kendaraan.*') ||
                   request()->routeIs('aset_elektronik.*') ||
                   request()->routeIs('aset_perabot_kantor.*')
                   ? 'true' : 'false'
              }}">
       
               <i class="fa-solid fa-cube me-2"></i>
               <span>Data Aset</span>
               <i class="fa-solid fa-chevron-down ms-auto small"></i>
           </a>
       
           <div id="menuDataAset"
                class="collapse {{
                   request()->routeIs('aset_kendaraan.*') ||
                   request()->routeIs('aset_elektronik.*') ||
                   request()->routeIs('aset_perabot_kantor.*')
                   ? 'show' : ''
                }}">
       
               <ul class="nav flex-column ms-3">
               
                   {{-- ASET KENDARAAN --}}
                   @can('lihat-aset_kendaraan')
                   <li class="nav-item">
                       <a class="nav-link {{ request()->routeIs('aset_kendaraan.*') ? 'active' : '' }}"
                          href="{{ route('aset_kendaraan.index') }}">
                           <i class="fa fa-car"></i>
                           <span>Aset Kendaraan</span>
                       </a>
                   </li>
                   @endcan
               
                   {{-- ASET ELEKTRONIK --}}
                   @can('lihat-aset_elektronik')
                   <li class="nav-item">
                       <a class="nav-link {{ request()->routeIs('aset_elektronik.*') ? 'active' : '' }}"
                          href="{{ route('aset_elektronik.index') }}">
                           <i class="fa fa-plug"></i>
                           <span>Aset Elektronik</span>
                       </a>
                   </li>
                   @endcan
               
                   {{-- ASET PERABOT KANTOR --}}
                   @can('lihat-aset_perabot_kantor')
                   <li class="nav-item">
                       <a class="nav-link {{ request()->routeIs('aset_perabot_kantor.*') ? 'active' : '' }}"
                          href="{{ route('aset_perabot_kantor.index') }}">
                           <i class="fa fa-chair"></i>
                           <span>Aset Perabot Kantor</span>
                       </a>
                   </li>
                   @endcan
               
               </ul>
           </div>
       
       </li>
       @endcanany
       
        {{-- PEMINJAM --}}
       @can('lihat-peminjam')
        <a href="{{ route('peminjam.index') }}" class="{{ request()->is('peminjam*') ? 'active' : '' }}">
            <i class="fa fa-user-check"></i><span>Peminjam</span>
        </a>
        @endcan

        @canany([
            'lihat-peminjaman_aset',
            'lihat-penempatan_aset',
            'lihat-mutasi_aset',
            'lihat-pemeliharaan_aset',
            'lihat-penghapusan_aset'
        ])
        <li class="nav-item">
        
            <a class="nav-link d-flex align-items-center"
               data-bs-toggle="collapse"
               href="#menuTransaksiAset"
               aria-expanded="{{ 
               request()->routeIs('peminjaman_aset.*') ||
               request()->routeIs('penempatan_aset.*') ||
               request()->routeIs('mutasi_aset.*') || 
               request()->routeIs('pemeliharaan_aset.*') ||
               request()->routeIs('penghapusan_aset.*') 
               ? 'true' : 'false' 
               }}">

                <i class="fa-solid fa-right-left me-2"></i>
                <span>Transaksi Aset</span>
                <i class="fa-solid fa-chevron-down ms-auto small"></i>
            </a>
        
            <div id="menuTransaksiAset"
                 class="collapse {{ 
                 request()->routeIs('peminjaman_aset.*') ||
                 request()->routeIs('penempatan_aset.*') || 
                 request()->routeIs('mutasi_aset.*') || 
                 request()->routeIs('pemeliharaan_aset.*') ||
                 request()->routeIs('penghapusan_aset.*') 
                 ? 'show' : '' 
                 }}">

                <ul class="nav flex-column ms-3">
                
                    {{-- PEMINJAMAN ASET --}}
                    @can('lihat-peminjaman_aset')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('peminjaman_aset.*') ? 'active' : '' }}"
                           href="{{ route('peminjaman_aset.index') }}">
                            <i class="fa fa-handshake"></i>
                            <span>Peminjaman Aset</span>
                        </a>
                    </li>
                    @endcan
                
                    {{-- PENEMPATAN ASET --}}
                    @can('lihat-penempatan_aset')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('penempatan_aset.*') ? 'active' : '' }}"
                           href="{{ route('penempatan_aset.index') }}">
                            <i class="fa fa-map-marker"></i>
                            <span>Penempatan Aset</span>
                        </a>
                    </li>
                    @endcan
                
                    {{-- MUTASI ASET --}}
                    @can('lihat-mutasi_aset')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('mutasi_aset.*') ? 'active' : '' }}"
                           href="{{ route('mutasi_aset.index') }}">
                            <i class="fa fa-exchange-alt"></i>
                            <span>Mutasi Aset</span>
                        </a>
                    </li>
                    @endcan
                
                    {{-- PEMELIHARAAN ASET --}}
                    @can('lihat-pemeliharaan_aset')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pemeliharaan_aset.*') ? 'active' : '' }}"
                           href="{{ route('pemeliharaan_aset.index') }}">
                            <i class="fa fa-tools"></i>
                            <span>Pemeliharaan Aset</span>
                        </a>
                    </li>
                    @endcan
                
                    {{-- PENGHAPUSAN ASET --}}
                    @can('lihat-penghapusan_aset')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('penghapusan_aset.*') ? 'active' : '' }}"
                           href="{{ route('penghapusan_aset.index') }}">
                            <i class="fa fa-trash"></i>
                            <span>Penghapusan Aset</span>
                        </a>
                    </li>
                    @endcan
                
                </ul>
            </div>
        
        </li>
        @endcanany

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

        {{-- ================= LAPORAN ================= --}}
        @canany([
            'lihat-laporan-peminjam',
            'lihat-laporan-aset_elektronik',
            'lihat-laporan-aset_perabot_kantor',
            'lihat-laporan-peminjaman_aset',
            'lihat-laporan-penempatan_aset',
            'lihat-laporan-mutasi_aset',
            'lihat-laporan-pemeliharaan_aset',
            'lihat-laporan-penghapusan_aset'
        ])
        <li class="nav-item">
                
            <a class="nav-link d-flex align-items-center"
               data-bs-toggle="collapse"
               href="#menuLaporan"
               aria-expanded="{{
                    request()->routeIs('laporan-peminjam.*') ||
                    request()->routeIs('laporan-aset_kendaraan.*') ||
                    request()->routeIs('laporan-aset_elektronik.*') ||
                    request()->routeIs('laporan-aset_perabot_kantor.*') ||
                    request()->routeIs('laporan-peminjaman_aset.*') ||   
                    request()->routeIs('laporan-penempatan_aset.*') ||  
                    request()->routeIs('laporan-mutasi_aset.*') || 
                    request()->routeIs('laporan-pemeliharaan_aset.*') || 
                    request()->routeIs('laporan-penghapusan_aset.*')  
                    ? 'true' : 'false'
               }}">
        
                <i class="fa-solid fa-file-lines me-2"></i>
                <span>Laporan</span>
                <i class="fa-solid fa-chevron-down ms-auto small"></i>
            </a>
        
            <div id="menuLaporan"
                 class="collapse {{
                    request()->routeIs('laporan-peminjam.*') ||
                    request()->routeIs('laporan-aset_kendaraan.*') ||
                    request()->routeIs('laporan-aset_elektronik.*') ||
                    request()->routeIs('laporan-aset_perabot_kantor.*') ||
                    request()->routeIs('laporan-peminjaman_aset.*') ||
                    request()->routeIs('laporan-penempatan_aset.*') ||
                    request()->routeIs('laporan-mutasi_aset.*') ||
                    request()->routeIs('laporan-pemeliharaan_aset.*') ||
                    request()->routeIs('laporan-penghapusan_aset.*') 
                    ? 'show' : ''
                 }}">
        
                <ul class="nav flex-column ms-3">
                

                    {{-- LAPORAN ASET KENDARAAN --}}
                    @can('lihat-laporan-aset_kendaraan')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('laporan-aset_kendaraan.*') ? 'active' : '' }}"
                           href="{{ route('laporan-aset_kendaraan.index') }}">
                            <i class="fa fa-car"></i>
                            <span>Laporan Aset Kendaraan</span>
                        </a>
                    </li>
                    @endcan
                
                    {{-- LAPORAN ASET ELEKTRONIK --}}
                    @can('lihat-laporan-aset_elektronik')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('laporan-aset_elektronik.*') ? 'active' : '' }}"
                           href="{{ route('laporan-aset_elektronik.index') }}">
                            <i class="fa fa-plug"></i>
                            <span>Laporan Aset Elektronik</span>
                        </a>
                    </li>
                    @endcan
                
                    {{-- LAPORAN ASET PERABOT KANTOR --}}
                    @can('lihat-laporan-aset_perabot_kantor')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('laporan-aset_perabot_kantor.*') ? 'active' : '' }}"
                           href="{{ route('laporan-aset_perabot_kantor.index') }}">
                            <i class="fa fa-chair"></i>
                            <span>Laporan Aset Perabot Kantor</span>
                        </a>
                    </li>
                    @endcan

                    {{-- LAPORAN  PEMINJAM --}}
                    @can('lihat-laporan-peminjam')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('laporan-peminjam.*') ? 'active' : '' }}"
                           href="{{ route('laporan-peminjam.index') }}">
                            <i class="fa fa-user-check"></i>
                            <span>Laporan Peminjam</span>
                        </a>
                    </li>
                    @endcan

                    {{-- LAPORAN PEMINJAMAN ASET --}}
                    @can('lihat-laporan-peminjaman_aset')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('laporan-peminjaman_aset.*') ? 'active' : '' }}"
                           href="{{ route('laporan-peminjaman_aset.index') }}">
                            <i class="fa fa-handshake"></i>
                            <span>Laporan Peminjaman Aset</span>
                        </a>
                    </li>
                    @endcan
                    
                    {{-- LAPORAN PENEMPATAN ASET --}}
                    @can('lihat-laporan-penempatan_aset')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('laporan-penempatan_aset.*') ? 'active' : '' }}"
                           href="{{ route('laporan-penempatan_aset.index') }}">
                            <i class="fa fa-map-marker"></i>
                            <span>Laporan Penempatan Aset</span>
                        </a>
                    </li>
                    @endcan

                    {{-- LAPORAN MUTASI ASET --}}
                    @can('lihat-laporan-mutasi_aset')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('laporan-mutasi_aset.*') ? 'active' : '' }}"
                           href="{{ route('laporan-mutasi_aset.index') }}">
                            <i class="fa fa-exchange-alt"></i>
                            <span>Laporan Mutasi Aset</span>
                        </a>
                    </li>
                    @endcan

                    {{-- LAPORAN PEMELIHARAAN ASET --}}
                    @can('lihat-laporan-pemeliharaan_aset')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('laporan-pemeliharaan_aset.*') ? 'active' : '' }}"
                           href="{{ route('laporan-pemeliharaan_aset.index') }}">
                            <i class="fa fa-tools"></i>
                            <span>Laporan Pemeliharaan Aset</span>
                        </a>
                    </li>
                    @endcan

                    {{-- LAPORAN PENGHAPUSAN ASET --}}
                    @can('lihat-laporan-penghapusan_aset')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('laporan-penghapusan_aset.*') ? 'active' : '' }}"
                           href="{{ route('laporan-penghapusan_aset.index') }}">
                            <i class="fa fa-trash"></i>
                            <span>Laporan Penghapusan Aset</span>
                        </a>
                    </li>
                    @endcan

                </ul>
            </div>
        
        </li>
        @endcanany

    </div>

    {{-- MAIN CONTENT --}}
    <div class="main-content" id="mainContent">
        {{-- NAVBAR --}}
        <nav class="navbar navbar-dark navbar-custom fixed-top shadow-sm px-3 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <span class="toggle-btn me-3" id="toggleSidebar">
                    <i class="fa fa-bars"></i>
                </span>
                <h5 class="mb-0">Manajemen Aset</h5>
            </div>

            {{-- Tombol Profil --}}
            <div class="navbar-profile" id="profileButton" style="cursor: pointer;">
                <img src="{{ asset('logoo.jpg') }}" alt="User" class="rounded-circle"
                     style="width:35px; height:35px; object-fit:cover;">
                <span class="text-white ms-2">
                    {{ Auth::user()->username ?? 'Tamu' }}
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
