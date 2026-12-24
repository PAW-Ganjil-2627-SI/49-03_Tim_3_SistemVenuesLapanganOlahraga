@php
    $currentUser = auth()->user();
    $isAdmin = $currentUser?->is_admin ?? false;
    $isViewer = $currentUser?->role === 'viewer';
@endphp

<nav class="site-nav" aria-label="Navigasi utama">
    <div class="site-nav-inner">
        <a class="site-nav-brand" href="{{ route('alat.index') }}">Rental Alat Olahraga</a>

        <div class="site-nav-main">
            <div class="site-nav-links">
                @if ($isAdmin || $isViewer)
                    <a class="site-nav-link" href="{{ route('lapangan.index') }}"
                       @if (request()->routeIs('lapangan.*')) aria-current="page" @endif>
                        Lapangan &amp; Area
                    </a>
                @endif

                <a class="site-nav-link" href="{{ route('alat.index') }}"
                   @if (request()->routeIs('alat.*')) aria-current="page" @endif>
                    Perlengkapan
                </a>

                @if (! $isViewer)
                    <a class="site-nav-link" href="{{ route('sewa.create') }}"
                       @if (request()->routeIs('sewa.*')) aria-current="page" @endif>
                        Sewa Baru
                    </a>
                @endif

                @if ($isAdmin || $isViewer)
                    <a class="site-nav-link" href="{{ route('booking.index') }}"
                       @if (request()->routeIs('booking.*')) aria-current="page" @endif>
                        Penyewaan
                    </a>
                    <a class="site-nav-link" href="{{ route('instruktur.index') }}"
                       @if (request()->routeIs('instruktur.*')) aria-current="page" @endif>
                        Instruktur
                    </a>
                @endif
            </div>

            <div class="site-nav-account">
                @if ($isAdmin || $isViewer)
                    <div class="site-nav-user">
                        <span>{{ $currentUser->name }}</span>
                        <span class="site-nav-role">{{ $isAdmin ? 'Admin' : 'Viewer' }}</span>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button class="site-nav-logout" type="submit">Keluar</button>
                    </form>
                @elseif ($currentUser)
                    <span class="site-nav-user">{{ $currentUser->name }}</span>
                @else
                    <a class="site-nav-link" href="{{ route('admin.login') }}">Masuk</a>
                @endif
            </div>
        </div>
    </div>
</nav>