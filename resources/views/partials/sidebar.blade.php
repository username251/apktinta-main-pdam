{{--
  Partial Sidebar
  ================
  Dipakai di semua halaman lewat:
      @include('partials.sidebar', ['active' => 'Dashboard'])

  Nilai "active" harus sama dengan nama route menu yang sedang aktif, contoh:
  Dashboard, Data-Barang, Barang-Masuk, Penggunaan-Tinta, Stock-Opname,
  Divisi, Pengguna, Laporan, Pengaturan

  Kalau mau nambah/ubah/hapus menu, cukup ubah di file ini saja —
  semua halaman otomatis ikut berubah, tidak perlu edit satu-satu.

  Logo "Inventory Tinta" ada langsung di file ini (bagian "LOGO SIDEBAR").
  Ikonnya pakai SVG pena/edit langsung ditulis di kode (bukan icon font),
  supaya tetap muncul walau Boxicons CDN belum/gagal ke-load, dan supaya
  sama persis dengan logo di halaman login.
--}}
@php
  $active = $active ?? null;
  $role = auth()->user()->role ?? null;

  $mainMenu = [
    ['route' => 'Dashboard', 'icon' => 'bx-grid-alt', 'label' => 'Dashboard'],
    ['route' => 'Data-Barang', 'icon' => 'bx-box', 'label' => 'Data Barang'],
    ['route' => 'Barang-Masuk', 'icon' => 'bx-import', 'label' => 'Barang Masuk'],
    ['route' => 'Penggunaan-Tinta', 'icon' => 'bx-droplet', 'label' => 'Penggunaan Tinta'],
    ['route' => 'Stock-Opname', 'icon' => 'bx-clipboard', 'label' => 'Stock Opname'],
  ];

  $management = [
    ['route' => 'Divisi', 'icon' => 'bx-sitemap', 'label' => 'Divisi'],
    ['route' => 'Pengguna', 'icon' => 'bx-user', 'label' => 'Pengguna', 'super_admin_only' => true],
  ];

  // buang item yang butuh super_admin kalau role user bukan super_admin
  $management = array_filter($management, function ($item) use ($role) {
      if (!empty($item['super_admin_only'])) {
          return $role === 'super_admin';
      }
      return true;
  });

  $system = [
    ['route' => 'Laporan', 'icon' => 'bx-bar-chart-alt-2', 'label' => 'Laporan'],
    ['route' => 'Pengaturan', 'icon' => 'bx-cog', 'label' => 'Pengaturan'],
  ];
@endphp

<!-- SIDEBAR -->
<aside id="sidebar" class="w-64 bg-[#0b1220] text-slate-300 flex flex-col fixed h-screen z-40 lg:z-20">

  <!-- LOGO SIDEBAR -->
  <div class="flex items-center gap-3 px-5 py-5 border-b border-white/10">
    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white shrink-0 shadow-lg"
         style="background: linear-gradient(135deg, #4a7cd4 0%, #1a4fa0 100%); box-shadow: 0 8px 18px rgba(26,79,160,0.45);">
      <!-- SVG pencil/edit icon (inline, tidak butuh Boxicons CDN) -->
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4.5 h-4.5" style="width:18px;height:18px;">
        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
        <path d="M15 5l4 4"/>
      </svg>
    </div>
    <div class="sidebar-brand-text min-w-0">
      <div class="text-white font-semibold text-sm leading-tight truncate">Inventory Tinta</div>
      <div class="text-[11px] text-slate-500 leading-tight truncate">Sistem Manajemen Inventaris</div>
    </div>
  </div>

  <nav class="flex-1 overflow-y-auto overflow-x-hidden px-3 py-4 space-y-1">
    <div class="sidebar-label px-3 pt-1 pb-1.5 text-[10px] font-semibold tracking-wider text-slate-500 uppercase select-none">Main Menu</div>
    @foreach ($mainMenu as $item)
      <a href="{{ route($item['route']) }}"
         class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition text-sm {{ $active === $item['route'] ? 'bg-blue-600 text-white shadow-sm shadow-blue-900/40' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}"
         title="{{ $item['label'] }}">
        <i class='bx {{ $item['icon'] }} text-lg shrink-0'></i>
        <span class="sidebar-label">{{ $item['label'] }}</span>
      </a>
    @endforeach

    <div class="sidebar-label px-3 pt-3 pb-1.5 text-[10px] font-semibold tracking-wider text-slate-500 uppercase select-none">Management</div>
    @foreach ($management as $item)
      <a href="{{ route($item['route']) }}"
         class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition text-sm {{ $active === $item['route'] ? 'bg-blue-600 text-white shadow-sm shadow-blue-900/40' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}"
         title="{{ $item['label'] }}">
        <i class='bx {{ $item['icon'] }} text-lg shrink-0'></i>
        <span class="sidebar-label">{{ $item['label'] }}</span>
      </a>
    @endforeach

    <div class="sidebar-label px-3 pt-3 pb-1.5 text-[10px] font-semibold tracking-wider text-slate-500 uppercase select-none">System</div>
    @foreach ($system as $item)
      <a href="{{ route($item['route']) }}"
         class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition text-sm {{ $active === $item['route'] ? 'bg-blue-600 text-white shadow-sm shadow-blue-900/40' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}"
         title="{{ $item['label'] }}">
        <i class='bx {{ $item['icon'] }} text-lg shrink-0'></i>
        <span class="sidebar-label">{{ $item['label'] }}</span>
      </a>
    @endforeach
  </nav>

  <div class="p-3 border-t border-white/10">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit"
            class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-white/5 hover:text-white text-sm transition" title="Keluar">
            <i class='bx bx-log-out text-lg shrink-0'></i>
            <span class="sidebar-label">Keluar</span>
        </button>
    </form>
  </div>
</aside>