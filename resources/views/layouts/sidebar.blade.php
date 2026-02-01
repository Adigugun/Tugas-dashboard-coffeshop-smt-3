        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-light sidebar sidebar-light accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
                <div class="sidebar-brand-icon rotate-n-15">
                   <i class="bi bi-cup-hot"></i>
                </div>
                <div class="sidebar-brand-text mx-3">RAYJADS </div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                MENU ADMIN
            </div>
            <!-- Nav Item - Charts -->
            <li class="nav-item {{ $menuAdminUser ?? '' }}">
                <a class="nav-link" href="{{ route('user') }}">
                    <i class="fas fa-user"></i>
                    <span>DATA USER</span></a>
            </li>

            <!-- Nav Item - Tables -->
            <li class="nav-item {{ $menuAdminMenu ?? '' }}">
                <a class="nav-link" href="{{ route('menu')}}">
                    <i class="fas fa-tasks"></i>
                    <span>MENU</span></a>
            </li>
                        <!-- Nav Item - Tables -->
            <li class="nav-item {{ $menuAdminjobdesk ?? '' }}">
                <a class="nav-link" href="{{ route('jobdesk') }}">
                    <i class="fas fa-tasks"></i>
                    <span>JOBDESK</span></a>
            </li>
            
            <!-- Divider -->
            <hr class="sidebar-divider">
                       <!-- Heading -->
            <div class="sidebar-heading">
                MENU KARYAWAN
            </div>


            <!-- Nav Item - Tables -->
            <li class="nav-item {{ $menuKaryawan ?? '' }}">
                <a class="nav-link" href="{{ route('menuKaryawan')}}">
                    <i class="fas fa-tasks"></i>
                    <span>MENU</span></a>
            </li>
            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->