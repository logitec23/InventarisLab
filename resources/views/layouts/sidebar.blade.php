<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="#" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ asset('image/erecord.png') }}" width="60px" alt="">
            </span>
            <span class="app-brand-text demo menu-text fw-bold" style="font-size: 0.75rem; line-height: 1.3;">
                Sistem Inventaris Lab
            </span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="ti menu-toggle-icon d-none d-xl-block align-middle"></i>
            <i class="ti ti-x d-block d-xl-none ti-md align-middle"></i>
        </a>
    </div>
    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        @if(Auth::guard('admin')->check())
            <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-dashboard"></i>
                    <div data-i18n="Dashboard">Dashboard</div>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin.barang.*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons ti ti-package"></i>
                    <div data-i18n="Barang">Kelola Barang</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ route('admin.barang.index') }}" class="menu-link">Daftar Barang</a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('admin.kategori.index') }}" class="menu-link">Kategori Barang</a>
                    </li>
                </ul>
            </li>
            <li class="menu-item {{ request()->routeIs('admin.user.*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons ti ti-users"></i>
                    <div data-i18n="User">Kelola Pengguna</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ route('admin.user.index') }}" class="menu-link">Daftar Pengguna</a>
                    </li>
                </ul>
            </li>
            <li class="menu-item {{ request()->routeIs('admin.peminjaman.*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons ti ti-bookmark"></i>
                    <div data-i18n="Peminjaman">Kelola Peminjaman</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ route('admin.peminjaman.index') }}" class="menu-link">Daftar Peminjaman</a>
                    </li>
                </ul>
            </li>
            <li class="menu-item {{ request()->routeIs('admin.pengembalian.*') ? 'active' : '' }}">
                <a href="{{ route('admin.pengembalian.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-rotate-clockwise"></i>
                    <div data-i18n="Pengembalian">Kelola Pengembalian</div>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('admin.profil.show') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-user-circle"></i>
                    <div data-i18n="Profile">Profile Saya</div>
                </a>
            </li>
        @elseif(Auth::guard('web')->check())
            <li class="menu-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <a href="{{ route('user.dashboard') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-dashboard"></i>
                    <div data-i18n="Dashboard">Dashboard</div>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('user.peminjaman.*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons ti ti-bookmark"></i>
                    <div data-i18n="Peminjaman">Peminjaman</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ route('user.peminjaman.index') }}" class="menu-link">Riwayat Peminjaman</a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('user.peminjaman.create') }}" class="menu-link">Ajukan Peminjaman</a>
                    </li>
                </ul>
            </li>
            <li class="menu-item">
                <a href="{{ route('user.profil.show') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-user-circle"></i>
                    <div data-i18n="Profile">Profile Saya</div>
                </a>
            </li>
        @endif
    </ul>
</aside>