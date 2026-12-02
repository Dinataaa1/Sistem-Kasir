<nav>
    <div class="nav-inner">
        <a href="{{ route('dashboard') }}" class="brand">Toko Sinar Baru</a>
        @auth
            <ul>
                <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
                <li><a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') && !request()->routeIs('products.restock*') ? 'active' : '' }}">Produk</a></li>
                @if (auth()->user()->role === 'admin')
                    <li><a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">Kategori</a></li>
                    <li><a href="{{ route('products.restock') }}" class="{{ request()->routeIs('products.restock*') ? 'active' : '' }}">Restok</a></li>
                @endif
                <li><a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">Pelanggan</a></li>
                <li><a href="{{ route('transactions.index') }}" class="{{ request()->routeIs('transactions.*') && !request()->routeIs('transactions.report') ? 'active' : '' }}">Transaksi</a></li>
                <li><a href="{{ route('transactions.report') }}" class="{{ request()->routeIs('transactions.report') ? 'active' : '' }}">Laporan</a></li>
                <li><a href="{{ route('profile.show') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">Profil</a></li>
            </ul>
            <div class="navbar-user">
                <span>{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="btn-logout">Keluar</button>
                </form>
            </div>
        @endauth
        @guest
            <a href="{{ route('login') }}" class="nav-guest-link">Login</a>
        @endguest
    </div>
</nav>
