<!-- Buat tampilan dashboard -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kunyit Co.') - Panel Admin</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <div class="app-container">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="brand">
                <h2>Kunyit Co.</h2>
                <p>PANEL ADMIN</p>
            </div>

            <nav class="sidebar-menu">

                <a href="{{ url('/dashboard') }}"
                    class="{{ request()->is('dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>

                <div class="menu-label">DATA MASTER</div>

                <a href="{{ url('/barang') }}"
                    class="{{ request()->is('barang*') ? 'active' : '' }}">
                    Barang
                </a>

                <a href="{{ url('/satuan') }}"
                    class="{{ request()->is('satuan*') ? 'active' : '' }}">
                    Satuan
                </a>

                <a href="{{ url('/vendor') }}"
                    class="{{ request()->is('vendor*') ? 'active' : '' }}">
                    Vendor
                </a>

                <a href="{{ url('/user') }}"
                    class="{{ request()->is('user*') ? 'active' : '' }}">
                    User
                </a>

                <a href="{{ url('/role') }}"
                    class="{{ request()->is('role*') ? 'active' : '' }}">
                    Role
                </a>

                <a href="{{ url('/margin') }}"
                    class="{{ request()->is('margin*') ? 'active' : '' }}">
                    Margin Penjualan
                </a>

                <div class="menu-label">PENGELOLAAN</div>

                <a href="{{ url('/pengadaan') }}"
                    class="{{ request()->is('pengadaan*') ? 'active' : '' }}">
                    Pengadaan
                </a>

                <a href="{{ url('/penerimaan') }}"
                    class="{{ request()->is('penerimaan*') ? 'active' : '' }}">
                    Penerimaan
                </a>

                <a href="{{ url('/penjualan') }}"
                class="{{ request()->is('penjualan*') ? 'active' : '' }}">
                    Penjualan
                    </a>

                <a href="{{ url('/kartu-stok') }}"
                    class="{{ request()->is('kartu-stok*') ? 'active' : '' }}">
                    Kartu Stok
                </a>

            <div class="sidebar-footer">
                <strong>Admin Kunyit Co.</strong>
                <p>Pengelola Toko</p>
            </div>

        </aside>

        <!-- KONTEN UTAMA -->
        <main class="main-content">

            <header class="topbar">
                <span>Panel Admin</span>
            </header>

            <section class="content">
                @yield('content')
            </section>

        </main>

    </div>

</body>
</html>
