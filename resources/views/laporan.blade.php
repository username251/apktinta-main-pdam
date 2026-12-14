<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan - Inventory Tinta</title>
<link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    darkMode: 'class',
    theme: { extend: { screens: { 'xs': '375px' } } }
  }
  // Set class dark SEBELUM render supaya gak ada flicker/flash putih
  if (localStorage.getItem('darkMode') === '1') {
    document.documentElement.classList.add('dark');
  }
</script>
<style>
  body { font-family: 'Segoe UI', ui-sans-serif, system-ui, sans-serif; }
  ::-webkit-scrollbar { width: 8px; height: 8px; }
  ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
  .dark ::-webkit-scrollbar-thumb { background: #334155; }

  /* Sidebar collapse */
  #sidebar { transition: width .25s ease, transform .25s ease; }
  #sidebar.collapsed { width: 5rem; }
  #sidebar.collapsed .sidebar-label,
  #sidebar.collapsed .sidebar-brand-text { display: none; }
  #sidebar.collapsed .nav-item { justify-content: center; }
  #mainWrap { transition: margin-left .25s ease; }

  /* Mobile sidebar */
  @media (max-width: 1023px) {
    #sidebar { transform: translateX(-100%); position: fixed; width: 16rem !important; }
    #sidebar.mobile-open { transform: translateX(0); }
    #sidebar.collapsed .sidebar-label,
    #sidebar.collapsed .sidebar-brand-text { display: block; }
    #sidebar.collapsed { width: 16rem !important; }
    #mainWrap { margin-left: 0 !important; }
  }

  #overlay { transition: opacity .2s ease; }
</style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 transition-colors">
<div class="flex min-h-screen">

  @include('partials.sidebar', ['active' => 'Laporan'])

  <div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden" onclick="closeMobileSidebar()"></div>

  <div id="mainWrap" class="ml-64 flex-1 flex flex-col min-h-screen">

    @include('partials.topbar')


    <!-- MOBILE SEARCH ROW -->
    <div id="mobileSearchRow" class="hidden lg:hidden bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-2.5 xs:px-4 py-2.5">
      <div class="relative">
        <i class='bx bx-search text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 text-sm'></i>
        <input type="text" placeholder="Cari dalam laporan..." class="w-full bg-slate-100 dark:bg-slate-800 dark:text-slate-200 rounded-lg pl-9 pr-3 py-2 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
    </div>

    <!-- CONTENT -->
    <main class="flex-1 p-2.5 xs:p-4 sm:p-6">
      <!-- ============ LAPORAN ============ -->
      <section id="page-laporan" class="page-content">

        <!-- PAGE HEADER -->
        <div class="flex items-start justify-between mb-4 xs:mb-6 gap-3 flex-wrap">
          <div>
            <h1 class="text-lg xs:text-2xl font-bold text-slate-800 dark:text-white">Laporan</h1>
            <p class="text-slate-500 dark:text-slate-400 text-xs xs:text-sm mt-1">Rekapitulasi data penggunaan, barang masuk, dan stok tinta.</p>
          </div>

          <!-- EXPORT -->
          <div class="flex gap-2 shrink-0">
            <a href="{{ route('Laporan.export', [
                  'divisi_id' => $divisiId ?? 'all',
                  'tanggal_mulai' => $tanggalMulai->format('Y-m-d'),
                  'tanggal_selesai' => $tanggalSelesai->format('Y-m-d'),
               ]) }}"
               class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-3 xs:px-4 py-2 xs:py-2.5 text-xs xs:text-sm font-medium transition">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <path d="M7 10l5 5 5-5"/>
                <path d="M12 15V3"/>
              </svg>
              <span class="hidden xs:inline">Export</span> Excel
            </a>
          </div>
        </div>

        <!-- FILTER (form GET -> reload lewat LaporanController@index) -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5 mb-4 xs:mb-6">
          <form method="GET" action="{{ route('Laporan') }}" class="flex items-center gap-3 flex-wrap">

            <!-- FILTER DIVISI -->
            <select name="divisi_id" class="border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm text-slate-500">
              <option value="all" @selected(is_null($divisiId))>Semua Divisi</option>
              @foreach($divisiList as $d)
                <option value="{{ $d->id }}" @selected($divisiId == $d->id)>{{ $d->nama_divisi }}</option>
              @endforeach
            </select>

            <!-- FILTER TANGGAL -->
            <div class="relative w-full xs:w-auto">
              <button type="button" id="filterDateBtn" onclick="toggleDatePopover()" class="flex items-center gap-2 border border-slate-200 dark:border-slate-700 dark:bg-slate-800 rounded-lg px-3 py-2 text-sm text-slate-500 dark:text-slate-300 w-full xs:w-auto">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 shrink-0">
                  <rect x="3" y="4" width="18" height="18" rx="2"/>
                  <path d="M16 2v4M8 2v4M3 10h18"/>
                </svg>
                <span id="filterDateLabel" class="truncate">{{ $tanggalMulai->translatedFormat('d M Y') }} - {{ $tanggalSelesai->translatedFormat('d M Y') }}</span>
              </button>

              <!-- DATE POPOVER (sibling dari button, bukan nested di dalamnya -->
              <!-- input di dalam button itu invalid HTML & sering bikin date picker gak kebuka di Safari iOS) -->
              <div id="datePopover" class="hidden absolute left-0 top-full mt-2 w-64 max-w-[calc(100vw-2rem)] bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl shadow-lg p-3 z-20 cursor-default" onclick="event.stopPropagation()">
                <label class="block text-xs text-slate-400 mb-1">Dari</label>
                <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai->format('Y-m-d') }}" class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-2 py-1.5 text-sm mb-2">
                <label class="block text-xs text-slate-400 mb-1">Sampai</label>
                <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai->format('Y-m-d') }}" class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-2 py-1.5 text-sm">
              </div>
            </div>

            <!-- APPLY FILTER -->
            <button type="submit" class="w-full flex items-center justify-center sm:w-auto sm:flex-none sm:ml-auto bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-lg font-medium transition">Terapkan Filter</button>
          </form>
        </div>

        <!-- SUMMARY CARDS -->
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-2.5 xs:gap-4 mb-4 xs:mb-6">
          <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-3 xs:p-4">
            <p class="text-slate-400 text-[11px] xs:text-xs">Total Penggunaan</p>
            <p class="text-xl xs:text-2xl font-bold text-slate-800 dark:text-white mt-1">{{ number_format($totalPenggunaan) }} pcs</p>
          </div>
          <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-3 xs:p-4">
            <p class="text-slate-400 text-[11px] xs:text-xs">Total Barang Masuk</p>
            <p class="text-xl xs:text-2xl font-bold text-slate-800 dark:text-white mt-1">{{ number_format($totalBarangMasuk) }} pcs</p>
          </div>
          <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-3 xs:p-4 col-span-2 lg:col-span-1">
            <p class="text-slate-400 text-[11px] xs:text-xs">Divisi Pengguna Tinta Paling Banyak</p>
            <p class="text-base xs:text-lg font-bold text-slate-800 dark:text-white mt-1.5">{{ $divisiPalingBanyak->divisi->nama_divisi ?? '-' }}</p>
          </div>
        </div>

        <!-- REKAP PENGGUNAAN -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5 mb-4 xs:mb-6">
          <h3 class="font-semibold text-slate-800 dark:text-white mb-4">
            Rekap Penggunaan per Divisi — {{ $tanggalMulai->translatedFormat('d M Y') }} s/d {{ $tanggalSelesai->translatedFormat('d M Y') }}
          </h3>

          <!-- ===== DESKTOP / TABLET: TABLE VIEW ===== -->
          <div class="hidden sm:block overflow-x-auto">
            <table class="w-full text-sm min-w-[420px]">
              <thead>
                <tr class="text-left text-slate-400 text-xs border-b border-slate-100 dark:border-slate-800">
                  <th class="pb-3 font-medium w-1/2">Divisi</th>
                  <th class="pb-3 font-medium text-center w-1/2">Total Pemakaian</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($rekapPenggunaan as $d)
                  <tr>
                    <td class="py-3 font-medium text-slate-700 dark:text-slate-200">{{ $d->nama_divisi }}</td>
                    <td class="py-3 text-center text-slate-700 dark:text-slate-300 font-medium">{{ $d->total_pemakaian ?? 0 }} pcs</td>
                  </tr>
                @empty
                  {{-- fallback, harusnya jarang kepakai karena forelse di bawah yang nangani empty state utama --}}
                @endforelse
              </tbody>
            </table>
            @if($rekapPenggunaan->isEmpty())
              <p class="text-center text-slate-400 text-sm py-6">Tidak ada data untuk divisi ini.</p>
            @endif
          </div>

          <!-- ===== MOBILE: LIST VIEW ===== -->
          <div class="sm:hidden divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($rekapPenggunaan as $d)
              <div class="flex items-center justify-between py-2.5 text-sm gap-3">
                <span class="font-medium text-slate-700 dark:text-slate-200 break-words">{{ $d->nama_divisi }}</span>
                <span class="shrink-0 text-slate-700 dark:text-slate-300 font-medium">{{ $d->total_pemakaian ?? 0 }} pcs</span>
              </div>
            @empty
              <p class="text-center text-slate-400 text-sm py-6">Tidak ada data untuk divisi ini.</p>
            @endforelse
          </div>
        </div>

        <!-- REKAP STATUS STOK -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5">
          <h3 class="font-semibold text-slate-800 dark:text-white mb-4">Rekap Status Stok — Per {{ now()->translatedFormat('d M Y') }}</h3>

          <!-- ===== DESKTOP / TABLET: TABLE VIEW ===== -->
          <div class="hidden sm:block overflow-x-auto">
            <table class="w-full text-sm min-w-[520px]">
              <thead>
                <tr class="text-left text-slate-400 text-xs border-b border-slate-100 dark:border-slate-800">
                  <th class="pb-3 font-medium">Kategori</th>
                  <th class="pb-3 font-medium">Jumlah Item</th>
                  <th class="pb-3 font-medium">Stok Aman</th>
                  <th class="pb-3 font-medium">Stok Minim</th>
                  <th class="pb-3 font-medium">Habis</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($rekapStok as $k)
                  <tr>
                    <td class="py-3 font-medium text-slate-700 dark:text-slate-200">{{ $k->nama_kategori }}</td>
                    <td class="py-3 text-slate-700 dark:text-slate-300">{{ $k->jumlah_item }}</td>
                    <td class="py-3 text-emerald-600 dark:text-emerald-400">{{ $k->stok_aman }}</td>
                    <td class="py-3 text-orange-600 dark:text-orange-400">{{ $k->stok_minim }}</td>
                    <td class="py-3 text-red-600 dark:text-red-400">{{ $k->stok_habis }}</td>
                  </tr>
                @empty
                  <tr><td colspan="5" class="text-center text-slate-400 text-sm py-6">Belum ada kategori barang.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <!-- ===== MOBILE: CARD VIEW ===== -->
          <div class="sm:hidden space-y-3">
            @forelse($rekapStok as $k)
              <div class="border border-slate-200 dark:border-slate-800 rounded-xl p-3.5">
                <div class="flex items-center justify-between gap-3">
                  <p class="font-medium text-slate-700 dark:text-slate-200 break-words">{{ $k->nama_kategori }}</p>
                  <span class="shrink-0 text-xs text-slate-400">{{ $k->jumlah_item }} item</span>
                </div>
                <div class="grid grid-cols-3 gap-2 mt-3 text-center text-xs">
                  <div class="bg-emerald-50 dark:bg-emerald-500/10 rounded-lg py-2">
                    <p class="text-emerald-600 dark:text-emerald-400 font-semibold">{{ $k->stok_aman }}</p>
                    <p class="text-slate-400 mt-0.5">Aman</p>
                  </div>
                  <div class="bg-orange-50 dark:bg-orange-500/10 rounded-lg py-2">
                    <p class="text-orange-600 dark:text-orange-400 font-semibold">{{ $k->stok_minim }}</p>
                    <p class="text-slate-400 mt-0.5">Minim</p>
                  </div>
                  <div class="bg-red-50 dark:bg-red-500/10 rounded-lg py-2">
                    <p class="text-red-600 dark:text-red-400 font-semibold">{{ $k->stok_habis }}</p>
                    <p class="text-slate-400 mt-0.5">Habis</p>
                  </div>
                </div>
              </div>
            @empty
              <p class="text-center text-slate-400 text-sm py-6">Belum ada kategori barang.</p>
            @endforelse
          </div>
        </div>

      </section>
    </main>

  </div>

</div>

<script>
  /* ================= SIDEBAR ================= */
  const sidebar = document.getElementById('sidebar');
  const mainWrap = document.getElementById('mainWrap');
  const overlay = document.getElementById('overlay');
  const toggleBtn = document.getElementById('sidebarToggleBtn');

  function isMobile() { return window.innerWidth < 1024; }

  function openMobileSidebar() {
    sidebar.classList.add('mobile-open');
    overlay.classList.remove('hidden');
  }
  function closeMobileSidebar() {
    sidebar.classList.remove('mobile-open');
    overlay.classList.add('hidden');
  }

  toggleBtn.addEventListener('click', () => {
    if (isMobile()) {
      sidebar.classList.contains('mobile-open') ? closeMobileSidebar() : openMobileSidebar();
    } else {
      const collapsed = sidebar.classList.toggle('collapsed');
      mainWrap.classList.toggle('lg:ml-20', collapsed);
      mainWrap.classList.toggle('lg:ml-64', !collapsed);
      localStorage.setItem('sidebarCollapsed', collapsed ? '1' : '0');
    }
  });

  // Restore sidebar collapse state
  if (!isMobile() && localStorage.getItem('sidebarCollapsed') === '1') {
    sidebar.classList.add('collapsed');
    mainWrap.classList.add('lg:ml-20');
  } else {
    mainWrap.classList.add('lg:ml-64');
  }
  mainWrap.classList.remove('ml-64');

  window.addEventListener('resize', () => {
    if (!isMobile()) closeMobileSidebar();
  });

  /* ================= PROFILE DROPDOWN ================= */
  const profileDropdown = document.getElementById('profileDropdown');
  function toggleProfileDropdown() {
    profileDropdown.classList.toggle('hidden');
  }
  document.addEventListener('click', (e) => {
    if (!e.target.closest('#profileBtn') && !e.target.closest('#profileDropdown')) {
      profileDropdown.classList.add('hidden');
    }
  });

  /* ================= DARK MODE ================= */
  const knob = document.getElementById('darkModeKnob');
  function applyDarkMode(dark) {
    document.documentElement.classList.toggle('dark', dark);
    knob.style.transform = dark ? 'translateX(1.1rem)' : 'translateX(0)';
  }
  function toggleDarkMode(e) {
    e.stopPropagation();
    const dark = !document.documentElement.classList.contains('dark');
    applyDarkMode(dark);
    localStorage.setItem('darkMode', dark ? '1' : '0');
  }
  applyDarkMode(document.documentElement.classList.contains('dark'));

  /* ================= DATE RANGE POPOVER ================= */
  const datePopover = document.getElementById('datePopover');
  function toggleDatePopover() {
    datePopover.classList.toggle('hidden');
  }
  document.addEventListener('click', (e) => {
    if (!e.target.closest('#filterDateBtn')) {
      datePopover.classList.add('hidden');
    }
  });
</script>

</body>
</html>
