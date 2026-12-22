<!-- ======= Sidebar SIENTA ======= -->
<aside id="sidebar" class="sidebar shadow-sm">
  <ul class="sidebar-nav" id="sidebar-nav">
    <li class="sidebar-mobile-logo d-xl-none"><a href="{{ route('sienta.create') }}" style="width: auto" aria-label="Beranda SIENTA">@include('sienta._brand')</a></li>

    <li class="nav-item"><a class="nav-link collapsed" href="{{ route('portal') }}"><i class="bi bi-arrow-left"></i><span>Pusat Layanan Digital</span></a></li>

    <li class="nav-heading text-secondary my-3 small fw-bold">Pengguna</li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('sienta.create') ? 'active' : 'collapsed' }}" href="{{ route('sienta.create') }}"><i class="bi bi-cart-plus"></i><span>Buat Permintaan</span></a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('sienta.history', 'sienta.show') ? 'active' : 'collapsed' }}" href="{{ route('sienta.history') }}"><i class="bi bi-clock-history"></i><span>Riwayat Permintaan</span></a></li>

    @if(auth()->user()->is_jarkom == 1 || auth()->user()->is_umum == 1)
      <li class="nav-heading text-secondary my-3 small fw-bold">Tim Umum</li>
      @foreach ([
        ['dashboard', 'Dashboard Persediaan', 'bi-speedometer2'],
        ['requests', 'Permintaan Barang', 'bi-clipboard-check'],
        ['items', 'Data Barang', 'bi-box-seam'],
        ['incoming', 'Barang Masuk', 'bi-box-arrow-in-down'],
        ['procurement', 'Pengadaan', 'bi-bag-check'],
        ['reports', 'Laporan & Kartu Kendali', 'bi-file-earmark-bar-graph'],
      ] as [$r, $label, $icon])
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('umum.sienta.'.$r, 'umum.sienta.'.$r.'.*') ? 'active' : 'collapsed' }}" href="{{ route('umum.sienta.'.$r) }}"><i class="bi {{ $icon }}"></i><span>{{ $label }}</span></a></li>
      @endforeach
    @endif
  </ul>
</aside><!-- End Sidebar SIENTA -->
