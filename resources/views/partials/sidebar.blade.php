<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <!--begin::Brand Link-->
        <a href="#" class="brand-link">
            <img src="{{ asset('uploads/images/avatar.png') }}" alt="AdminLTE Logo" class="brand-image opacity-75 shadow">
            <span class="brand-text">SIMPUS BATUATAS</span>
        </a>
        <!--end::Brand Link-->
    </div>
    <!--end::Sidebar Brand-->
    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
        <!--begin::Sidebar Menu-->
        <ul
            class="nav sidebar-menu flex-column"
            data-lte-toggle="treeview"
            role="navigation"
            aria-label="Main navigation"
            data-accordion="false"
            id="navigation"
        >
            <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ Route::is('dashboard') ? 'active' : '' }}">
                <i class="nav-icon bi bi-speedometer"></i>
                <p>Dashboard</p>
            </a>
            </li>
            @if(auth()->user()->level == "siswa")
            <li class="nav-item">
                <a href="{{ route('pinjaman-siswa') }}" class="nav-link ">
                    <i class="nav-icon fa  fa-shopping-cart fa-reguler"></i>
                    <p>Data Pinjamanku</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('denda-pinjaman-siswa') }}" class="nav-link">
                    <i class="nav-icon fa fa-usd fa-reguler"></i>
                    <p>Data Dendaku</p>
                </a>
            </li>
            @endif
            @if(auth()->user()->level == "admin")
            <li class="nav-item">
                <a href="{{ route('pengaturan') }}" class="nav-link ">
                    <i class="nav-icon fa fa-solid fa-gear"></i>
                    <p>Pengaturan Umum</p>
                </a>
            </li>

            <li class="nav-item ">
                <a href="#" class="nav-link">
                    <i class="nav-icon bi bi-clipboard-fill"></i>
                    <p>
                    Master Data
                    <i class="nav-arrow bi bi-chevron-right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('kategori_buku') }}" class="nav-link">
                            <i class="nav-icon fa fa-chevron-right fa-reguler"></i>
                            <p>Kategori Buku</p>
                        </a>
                        </li>
                    <li class="nav-item">
                    <a href="{{ route('kelas') }}" class="nav-link">
                        <i class="nav-icon fa fa-chevron-right fa-reguler"></i>
                        <p>Kelas</p>
                    </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('mapel') }}" class="nav-link">
                            <i class="nav-icon fa fa-chevron-right fa-reguler"></i>
                            <p>Mata Pelajaran</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('rak') }}" class="nav-link">
                            <i class="nav-icon fa fa-chevron-right fa-reguler"></i>
                            <p>Rak</p>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="nav-item">
                <a href="{{ route('kelas_group') }}" class="nav-link">
                    <i class="nav-icon fa fa-tags fa-reguler"></i>
                    <p>Kelas Group</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pegawai') }}" class="nav-link">
                    <i class="nav-icon fa fa-user fa-reguler"></i>
                    <p>Pegawai</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('siswa') }}" class="nav-link">
                    <i class="nav-icon fa fa-users fa-reguler"></i>
                    <p>Siswa</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('buku') }}" class="nav-link">
                    <i class="nav-icon fa fa-book fa-reguler"></i>
                    <p>Buku</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pinjaman-admin') }}" class="nav-link">
                    <i class="nav-icon fa fa-shopping-cart fa-reguler"></i>
                    <p>Pinjaman</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('denda-pinjaman') }}" class="nav-link">
                    <i class="nav-icon fa fa-usd fa-reguler"></i>
                    <p>Pelunasan Denda</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('user') }}" class="nav-link">
                    <i class="nav-icon fa fa-user fa-reguler"></i>
                    <p>User Login</p>
                </a>
            </li>
            @endif
            @if(auth()->user()->level == "pegawai")
            <li class="nav-item">
                <a href="{{ route('pegawai') }}" class="nav-link">
                    <i class="nav-icon fa fa-user fa-reguler"></i>
                    <p>Data Pegawai</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('siswa') }}" class="nav-link">
                    <i class="nav-icon fa fa-users fa-reguler"></i>
                    <p>Data Siswa</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('buku') }}" class="nav-link">
                    <i class="nav-icon fa fa-book fa-reguler"></i>
                    <p>Data Buku</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pinjaman-admin') }}" class="nav-link">
                    <i class="nav-icon fa fa-shopping-cart fa-reguler"></i>
                    <p>Monitoring Pinjaman</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('denda-pinjaman') }}" class="nav-link">
                    <i class="nav-icon fa fa-usd fa-reguler"></i>
                    <p>Monitoring Pelunasan Denda</p>
                </a>
            </li>
            @endif
        </ul>
        <!--end::Sidebar Menu-->
        </nav>
    </div>
    <!--end::Sidebar Wrapper-->
    </aside>