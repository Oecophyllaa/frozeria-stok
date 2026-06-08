<div class="header collapse d-lg-flex p-0" id="headerMenuCollapse">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-3 order-lg-first">
                <a class="header-brand">Frozeria Stok</a>
            </div>

            <div class="col-lg ml-auto">
                <ul class="nav nav-tabs border-0 flex-column flex-lg-row">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}"
                            class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('categories.index') }}"
                            class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                            Kategori
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('help') }}"
                            class="nav-link {{ request()->routeIs('help') ? 'active' : '' }}">
                            Bantuan
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Logout di sisi kanan --}}
            <div class="col-lg-auto">
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fa fa-sign-out mr-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
