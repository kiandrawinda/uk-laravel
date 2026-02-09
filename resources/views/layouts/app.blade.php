<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EduSystem')</title>
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    <style>
        :root {
            --primary: #4F46E5;
            --primary-hover: #4338ca;
            --bg-body: #F1F5F9;
            --bg-sidebar: #FFFFFF;
            --text-main: #1E293B;
            --text-muted: #64748B;
            --border-color: #E2E8F0;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            --radius-lg: 16px;
            --radius-md: 10px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.05);
            --transition: all 0.25s ease;
        }

        * { box-sizing: border-box; outline: none; }
        body{ margin:0; font-family:'Segoe UI', sans-serif; background:var(--bg-body); color:var(--text-main); overflow-x: hidden; }

        /* Sidebar */
        .sidebar{
            width:260px; height:100vh; background:var(--bg-sidebar); position:fixed;
            top: 0; left: 0; border-right:1px solid var(--border-color); z-index: 50;
            display: flex; flex-direction: column; transition: var(--transition);
        }
        .logo{ padding: 24px; font-size: 22px; font-weight:800; color:var(--primary); display: flex; align-items: center; gap: 10px; border-bottom:1px solid var(--border-color); }
        
        .nav-list { list-style: none; padding: 20px 16px; margin: 0; flex: 1; }
        .nav-item{
            display:flex; align-items: center; padding:12px 16px; color:var(--text-muted); text-decoration:none;
            border-radius:var(--radius-md); margin-bottom: 4px; font-weight: 500; gap: 12px; transition: var(--transition);
        }
        .nav-item i { font-size: 20px; }
        .nav-item:hover, .nav-item.active{ background:#EEF2FF; color:var(--primary); }

        .user-box{ padding: 20px; border-top:1px solid var(--border-color); background: #F8FAFC; display: flex; align-items: center; gap: 12px; }
        .avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid white; }
        .user-info h4 { margin: 0; font-size: 14px; color: var(--text-main); }
        .user-info span { font-size: 12px; color: var(--text-muted); text-transform: capitalize; }

        /* Main Content */
        .main{ margin-left:260px; min-height:100vh; display: flex; flex-direction: column; transition: var(--transition); }
        header{
            height:70px; background:var(--bg-sidebar); border-bottom:1px solid var(--border-color);
            display:flex; align-items:center; justify-content: space-between; padding:0 30px;
            position: sticky; top: 0; z-index: 40;
        }
        .header-left h2 { margin: 0; font-size: 18px; font-weight: 700; }
        
        .content{ padding:30px; flex: 1; animation: fadeIn 0.4s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* Components */
        .card {
            background:var(--bg-card); padding:24px; border-radius:var(--radius-lg);
            box-shadow:var(--shadow-sm); border:1px solid var(--border-color); transition: var(--transition);
        }
        .card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); }
        .card h3 { margin:0 0 8px 0; font-size:14px; color:var(--text-muted); font-weight: 600; }
        .card .value { margin:0; font-size:28px; font-weight:800; color:var(--text-main); }
        .cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:24px; margin-bottom:30px; }
        
        .table-container { background: white; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); overflow: hidden; border: 1px solid var(--border-color); }
        .table-header { padding: 20px 24px; border-bottom: 1px solid var(--border-color); font-weight: bold; }
        table { width:100%; border-collapse:collapse; }
        th { background:#F8FAFC; color:var(--text-muted); text-align:left; padding:16px 24px; font-size:12px; text-transform: uppercase; }
        td { padding:16px 24px; border-bottom:1px solid var(--border-color); font-size: 14px; }
        tr:last-child td{ border-bottom:none; }
        tr:hover td { background-color: #F8FAFC; }

        .status { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .status.success { background: #DCFCE7; color: #166534; }
        .status.warning { background: #FEF3C7; color: #92400E; }
        .status.danger { background: #FEE2E2; color: #991B1B; }

        /* Mobile */
        .menu-toggle { display: none; font-size: 24px; cursor: pointer; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); box-shadow: 0 0 20px rgba(0,0,0,0.2); }
            .main { margin-left: 0; }
            .menu-toggle { display: block; margin-right: 15px; }
        }
    </style>
</head>
<body>

{{-- Sidebar --}}
<aside class="sidebar" id="sidebar">
    <div class="logo"><i class="ph ph-graduation-cap"></i> EduSystem</div>

<ul class="nav-list">
    {{-- ADMIN MENU --}}
    @if(auth()->user()->role === 'admin')
        <li>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="ph ph-house"></i> Dashboard
            </a>
        </li>

        <li>
            <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="ph ph-users"></i> Manajemen User
            </a>
        </li>

        <li>
            <a href="{{ route('admin.mapel.index') }}" class="nav-item {{ request()->routeIs('admin.mapel.*') ? 'active' : '' }}">
                <i class="ph ph-book"></i> Manajemen Mapel
            </a>
        </li>

        <li>
            <a href="{{ route('admin.pengampu.index') }}" class="nav-item {{ request()->routeIs('admin.pengampu.*') ? 'active' : '' }}">
                <i class="ph ph-chalkboard-teacher"></i> Manajemen Pengampu
            </a>
        </li>
@elseif(auth()->user()->role === 'guru')
    {{-- GURU MENU --}}
    <li>
        <a href="{{ route('guru.dashboard') }}" class="nav-item {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
            <i class="ph ph-squares-four"></i> Dashboard
        </a>
    </li>
    <li>
        <a href="{{ route('guru.input-nilai') }}" class="nav-item {{ request()->routeIs('guru.input-nilai') ? 'active' : '' }}">
            <i class="ph ph-pencil-simple"></i> Input Nilai
        </a>
    </li>
    <li>
       
@else

        {{-- SISWA MENU --}}
        <li>
            <a href="{{ route('user.dashboard') }}" class="nav-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <i class="ph ph-squares-four"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="#" class="nav-item">
                <i class="ph ph-book"></i> Mata Pelajaran
            </a>
        </li>
        <li>
            <a href="#" class="nav-item">
                <i class="ph ph-chart-bar"></i> Transkrip Nilai
            </a>
        </li>
    @endif
</ul>


    <div class="user-box">
        {{-- Avatar placeholder --}}
        <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=4F46E5&color=fff" class="avatar" alt="User">
        <div class="user-info">
            <h4>{{ auth()->user()->name }}</h4>
            <span>{{ auth()->user()->role }}</span>
        </div>
    </div>
</aside>

<div class="main">
    <header>
        <div class="header-left" style="display: flex; align-items: center;">
            <i class="ph ph-list menu-toggle" onclick="toggleSidebar()"></i>
            <h2>@yield('header-title', 'Dashboard')</h2>
        </div>
        <div>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-item" style="display:inline-flex; padding:8px; margin:0;">
                <i class="ph ph-sign-out" style="font-size:24px;"></i>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </header>

    <div class="content">
        @yield('content')
    </div>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
    }
</script>

</body>
</html>