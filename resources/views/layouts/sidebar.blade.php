<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('welcome') }}">
        <div class="sidebar-brand-icon">
            <i class="fas fa-tasks"></i>
        </div>
        <div class="sidebar-brand-text mx-3">M-Tugas</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item  {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    @if (auth()->user()->jabatan == 'Admin')
        <div class="sidebar-heading">
            MENU ADMIN
        </div>

        <!-- Nav Item - Pages Collapse Menu -->
        <li class="nav-item  {{ request()->routeIs('user') ? 'active' : '' }}">
            <a class="nav-link " href="{{ route('user') }}" aria-expanded="true" aria-controls="collapseTwo">
                <i class="fas fa-user"></i>
                <span>Data User</span>
            </a>
        </li>

        <!-- Nav Item - Charts -->
        <li class="nav-item  {{ request()->routeIs('tugas') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('tugas') }}">
                <i class="fas fa-tasks"></i>
                <span>Data Tugas</span></a>
        </li>

        <!-- Divider -->
        <hr class="sidebar-divider d-none d-md-block">

    @else

        <div class="sidebar-heading">
            MENU KARYAWAN
        </div>

        <!-- Nav Item - Pages Collapse Menu -->
        <li class="nav-item  {{ request()->routeIs('tugas') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('tugas') }}">
                <i class="fas fa-tasks"></i>
                <span>Data Tugas</span></a>
        </li>

        <!-- Divider -->
        <hr class="sidebar-divider d-none d-md-block">

    @endif
    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
