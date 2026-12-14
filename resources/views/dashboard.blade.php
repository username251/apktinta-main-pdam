<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Inventory Tinta</title>
<link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    darkMode: 'class',
    theme: { extend: { screens: { 'xs': '375px' } } }
  }
</script>
<style>
  body { font-family: 'Segoe UI', ui-sans-serif, system-ui, sans-serif; }
  ::-webkit-scrollbar { width: 8px; height: 8px; }
  ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
  .dark ::-webkit-scrollbar-thumb { background: #334155; }

  #sidebar { transition: width .25s ease, transform .25s ease; }
  #sidebar.collapsed { width: 5rem; }
  #sidebar.collapsed .sidebar-label,
  #sidebar.collapsed .sidebar-brand-text { display: none; }
  #sidebar.collapsed .nav-item { justify-content: center; }
  #mainWrap { transition: margin-left .25s ease; }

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

  @include('partials.sidebar', ['active' => 'Dashboard'])

  <div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden" onclick="closeMobileSidebar()"></div>

  <div id="mainWrap" class="ml-64 flex-1 flex flex-col min-h-screen">

    @include('partials.topbar')


    <div id="mobileSearchRow" class="hidden lg:hidden bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-2.5 xs:px-4 py-2.5">
      <div class="relative">
        <i class='bx bx-search text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 text-sm'></i>
        <input type="text" placeholder="Cari barang, printer, divisi..." class="w-full bg-slate-100 dark:bg-slate-800 dark:text-slate-200 rounded-lg pl-9 pr-3 py-2 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
    </div>

    <main class="flex-1 p-2.5 xs:p-4 sm:p-6">
      <section id="page-dashboard" class="page-content active">
        <div class="flex items-start justify-between mb-4 xs:mb-6 gap-3 flex-wrap">
          <div>
            <h1 class="text-lg xs:text-2xl font-bold text-slate-800 dark:text-white">Dashboard</h1>
            <p class="text-slate-500 dark:text-slate-400 text-xs xs:text-sm mt-1">Selamat datang di Sistem Inventaris Tinta. Berikut ringkasan data inventaris dan penggunaan tinta.</p>
          </div>
        </div>

        <!-- Stat cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 xs:gap-4 mb-4 xs:mb-6">
          <div class="bg-blue-50 dark:bg-blue-500/10 border border-blue-100 dark:border-blue-500/20 rounded-xl p-3 xs:p-5 flex items-center justify-between gap-2">
            <div class="min-w-0">
              <p class="text-blue-700 dark:text-blue-400 font-medium text-xs xs:text-sm">Total Item</p>
              <p class="text-xl xs:text-3xl font-bold text-slate-800 dark:text-white mt-1">{{ $totalItem }}</p>
              <p class="text-[11px] xs:text-xs text-slate-500 dark:text-slate-400 mt-1 hidden xs:block">Jenis tinta / cartridge</p>
            </div>
            <div class="flex flex-col items-end gap-3 xs:gap-6 shrink-0">
              <div class="w-9 h-9 xs:w-11 xs:h-11 rounded-lg xs:rounded-xl bg-blue-600 flex items-center justify-center text-white"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 xs:w-5 xs:h-5"><path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/></svg></div>
            </div>
          </div>
          <div class="bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-100 dark:border-emerald-500/20 rounded-xl p-3 xs:p-5 flex items-center justify-between gap-2">
            <div class="min-w-0">
              <p class="text-emerald-700 dark:text-emerald-400 font-medium text-xs xs:text-sm">Stok Aman</p>
              <p class="text-xl xs:text-3xl font-bold text-slate-800 dark:text-white mt-1">{{ $stokAman }}</p>
              <p class="text-[11px] xs:text-xs text-slate-500 dark:text-slate-400 mt-1 hidden xs:block">{{ $totalItem ? round($stokAman / $totalItem * 100, 1) : 0 }}% dari total</p>
            </div>
            <div class="flex flex-col items-end gap-3 xs:gap-6 shrink-0">
              <div class="w-9 h-9 xs:w-11 xs:h-11 rounded-lg xs:rounded-xl bg-emerald-600 flex items-center justify-center text-white"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 xs:w-5 xs:h-5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
            </div>
          </div>
          <div class="bg-orange-50 dark:bg-orange-500/10 border border-orange-100 dark:border-orange-500/20 rounded-xl p-3 xs:p-5 flex items-center justify-between gap-2">
            <div class="min-w-0">
              <p class="text-orange-700 dark:text-orange-400 font-medium text-xs xs:text-sm">Stok Minim</p>
              <p class="text-xl xs:text-3xl font-bold text-slate-800 dark:text-white mt-1">{{ $stokMinim }}</p>
              <p class="text-[11px] xs:text-xs text-slate-500 dark:text-slate-400 mt-1 hidden xs:block">{{ $totalItem ? round($stokMinim / $totalItem * 100, 1) : 0 }}% dari total</p>
            </div>
            <div class="flex flex-col items-end gap-3 xs:gap-6 shrink-0">
              <div class="w-9 h-9 xs:w-11 xs:h-11 rounded-lg xs:rounded-xl bg-orange-500 flex items-center justify-center text-white"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 xs:w-5 xs:h-5"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><path d="M12 9v4M12 17h.01"/></svg></div>
            </div>
          </div>
          <div class="bg-red-50 dark:bg-red-500/10 border border-red-100 dark:border-red-500/20 rounded-xl p-3 xs:p-5 flex items-center justify-between gap-2">
            <div class="min-w-0">
              <p class="text-red-700 dark:text-red-400 font-medium text-xs xs:text-sm">Habis</p>
              <p class="text-xl xs:text-3xl font-bold text-slate-800 dark:text-white mt-1">{{ $stokHabis }}</p>
              <p class="text-[11px] xs:text-xs text-slate-500 dark:text-slate-400 mt-1 hidden xs:block">{{ $totalItem ? round($stokHabis / $totalItem * 100, 1) : 0 }}% dari total</p>
            </div>
            <div class="flex flex-col items-end gap-3 xs:gap-6 shrink-0">
              <div class="w-9 h-9 xs:w-11 xs:h-11 rounded-lg xs:rounded-xl bg-red-500 flex items-center justify-center text-white"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 xs:w-5 xs:h-5"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><path d="M12 9v4M12 17h.01"/></svg></div>
            </div>
          </div>
        </div>

        <!-- Charts row -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4 xs:mb-6">
          <div class="lg:col-span-1 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5">
            <div class="flex items-center justify-between mb-4 gap-2">
              <h3 class="font-semibold text-sm xs:text-base text-slate-800 dark:text-white">Grafik Pemakaian Tinta</h3>
              <div class="flex items-center gap-1.5 shrink-0">
                <span class="text-xs border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 rounded-lg px-2 py-1.5 text-slate-500">
                  7 Hari Terakhir
                </span>
                <button onclick="bukaModalGrafikBulanan()"
                  class="flex items-center gap-1 text-xs border border-slate-200 dark:border-slate-700 rounded-lg px-2 py-1.5 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                  <i class='bx bx-expand'></i> Detail
                </button>
              </div>
            </div>
            <div class="h-44 xs:h-52">
              <canvas id="chartPemakaian"></canvas>
            </div>
          </div>

          <div class="lg:col-span-1 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5">
            <h3 class="font-semibold text-sm xs:text-base text-slate-800 dark:text-white mb-4">Pemakaian per Divisi</h3>
            <div class="flex items-center justify-center mb-4">
              <div class="w-32 h-32 xs:w-36 xs:h-36">
                <canvas id="chartDivisi"></canvas>
              </div>
            </div>
            <div class="space-y-2 text-xs xs:text-[13px]">
              @php
                $warnaDivisi = ['#2563eb', '#10b981', '#f97316', '#8b5cf6', '#06b6d4', '#cbd5e1'];
              @endphp
              @forelse($pemakaianDivisi as $i => $d)
                <div class="flex items-center justify-between">
                  <span class="flex items-center gap-2 text-slate-600 dark:text-slate-300">
                    <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background:{{ $warnaDivisi[$i] ?? '#cbd5e1' }}"></span>
                    {{ $d->divisi->nama_divisi ?? '-' }}
                  </span>
                  <span class="text-slate-500 dark:text-slate-400">
                    {{ $d->total }} ({{ $totalPemakaianDivisi ? round($d->total / $totalPemakaianDivisi * 100, 1) : 0 }}%)
                  </span>
                </div>
              @empty
                <p class="text-slate-400 text-center py-4">Belum ada data pemakaian</p>
              @endforelse
            </div>
          </div>

          <div class="lg:col-span-1 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5">
            <div class="flex items-center justify-between mb-4 gap-2 flex-wrap">
              <h3 class="font-semibold text-sm xs:text-base text-slate-800 dark:text-white">Top 5 Tinta Paling Banyak Digunakan</h3>
              <button onclick="bukaModalSemuaTinta()"
                class="text-blue-600 dark:text-blue-400 text-xs xs:text-sm font-medium flex items-center gap-1 shrink-0 hover:underline">
                Lihat Semua <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-3.5 h-3.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </button>
            </div>
            <div class="space-y-3.5">
              @php
                $warnaTop = ['bg-blue-500', 'bg-emerald-500', 'bg-orange-500', 'bg-violet-500', 'bg-red-500'];
              @endphp
              @forelse($topTinta as $i => $t)
                <button type="button" onclick="bukaModalSemuaTinta()" class="block w-full text-left hover:opacity-80 transition">
                  <div class="flex justify-between text-xs xs:text-[13px] mb-1">
                    <span class="text-slate-600 dark:text-slate-300 truncate pr-2">{{ $t->nama_barang ?? '-' }}</span>
                    <span class="font-medium text-slate-700 dark:text-slate-200 shrink-0">{{ $t->total }}</span>
                  </div>
                  <div class="h-2 bg-slate-100 dark:bg-slate-800 rounded-full">
                    <div class="h-2 {{ $warnaTop[$i] ?? 'bg-slate-400' }} rounded-full" style="width:{{ round($t->total / $maxTopTinta * 100) }}%"></div>
                  </div>
                </button>
              @empty
                <p class="text-slate-400 text-center py-4">Belum ada data pemakaian</p>
              @endforelse
            </div>
          </div>
        </div>

        <!-- Restock + activity -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4 xs:mb-6">
          <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5">
            <div class="flex items-center justify-between mb-4 gap-2 flex-wrap">
              <h3 class="font-semibold text-sm xs:text-base text-slate-800 dark:text-white flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" class="w-4 h-4 shrink-0"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><path d="M12 9v4M12 17h.01"/></svg><span class="truncate">Barang yang Perlu Restock</span></h3>
              <a href="{{ route('Data-Barang') }}" class="text-blue-600 dark:text-blue-400 text-xs xs:text-sm font-medium flex items-center gap-1 shrink-0">Lihat Semua <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-3.5 h-3.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
            </div>
            <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[480px]">
              <thead><tr class="text-left text-slate-400 text-xs border-b border-slate-100 dark:border-slate-800"><th class="pb-2 font-medium">Kode</th><th class="pb-2 font-medium">Nama Barang</th><th class="pb-2 font-medium">Stok</th><th class="pb-2 font-medium">Min</th><th class="pb-2 font-medium">Status</th></tr></thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($perluRestock as $b)
                  <tr>
                    <td class="py-2.5 text-slate-500 dark:text-slate-400">{{ $b->kode_barang }}</td>
                    <td class="py-2.5 text-slate-700 dark:text-slate-300">{{ $b->nama_barang }}</td>
                    <td class="py-2.5 text-red-500 font-medium">{{ $b->stok }}</td>
                    <td class="py-2.5 text-slate-400">{{ $batasMinim }}</td>
                    <td class="py-2.5">
                      <span class="{{ $b->status_label === 'Habis' ? 'bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400' : 'bg-orange-100 dark:bg-orange-500/20 text-orange-700 dark:text-orange-400' }} text-xs px-2 py-0.5 rounded-full font-medium">
                        {{ $b->status_label }}
                      </span>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="5" class="py-6 text-center text-slate-400">Tidak ada barang yang perlu restock</td></tr>
                @endforelse
              </tbody>
            </table>
            </div>
          </div>

          <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5">
            <div class="flex items-center justify-between mb-4 gap-2 flex-wrap">
              <h3 class="font-semibold text-sm xs:text-base text-slate-800 dark:text-white flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" class="w-4 h-4 shrink-0"><path d="M12 8v4l3 3"/><circle cx="12" cy="12" r="10"/></svg><span class="truncate">Aktivitas Terakhir</span></h3>
              <a href="{{ route('Penggunaan-Tinta') }}" class="text-blue-600 dark:text-blue-400 text-xs xs:text-sm font-medium flex items-center gap-1 shrink-0">Lihat Semua <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-3.5 h-3.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
            </div>
            <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[480px]">
              <thead><tr class="text-left text-slate-400 text-xs border-b border-slate-100 dark:border-slate-800"><th class="pb-2 font-medium">Tanggal</th><th class="pb-2 font-medium">Jenis</th><th class="pb-2 font-medium">Barang</th><th class="pb-2 font-medium">Jml</th><th class="pb-2 font-medium">Pemakai</th></tr></thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($aktivitasTerbaru as $a)
                  <tr>
                    <td class="py-2.5 text-slate-500 dark:text-slate-400">{{ \Carbon\Carbon::parse($a->tanggal)->translatedFormat('d M') }}</td>
                    <td class="py-2.5">
                      <span class="{{ $a->jenis === 'Penggunaan' ? 'bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400' : 'bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400' }} text-xs px-2 py-0.5 rounded-full font-medium">
                        {{ $a->jenis }}
                      </span>
                    </td>
                    <td class="py-2.5 text-slate-700 dark:text-slate-300">{{ $a->barang }}</td>
                    <td class="py-2.5 text-slate-700 dark:text-slate-300">{{ $a->jumlah }}</td>
                    <td class="py-2.5 text-slate-700 dark:text-slate-300">{{ $a->pihak }}</td>
                  </tr>
                @empty
                  <tr><td colspan="5" class="py-6 text-center text-slate-400">Belum ada aktivitas</td></tr>
                @endforelse
              </tbody>
            </table>
            </div>
          </div>
        </div>

      </section>
    </main>

  </div>

</div>

<!-- ===================== MODAL DETAIL GRAFIK 1 BULAN ===================== -->
<div id="modalGrafikBulanan" class="hidden fixed inset-0 bg-black/50 z-40 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-2xl p-5 border border-slate-200 dark:border-slate-800">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-semibold text-slate-800 dark:text-white">Grafik Pemakaian Tinta — 1 Bulan Terakhir</h3>
      <button onclick="document.getElementById('modalGrafikBulanan').classList.add('hidden')"
        class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
        <i class='bx bx-x text-2xl'></i>
      </button>
    </div>
    <div class="h-64 xs:h-80">
      <canvas id="chartPemakaianBulanan"></canvas>
    </div>
  </div>
</div>

<!-- ===================== MODAL SEMUA TINTA PALING BANYAK DIGUNAKAN ===================== -->
<div id="modalSemuaTinta" class="hidden fixed inset-0 bg-black/50 z-40 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-lg p-5 border border-slate-200 dark:border-slate-800 max-h-[85vh] flex flex-col">
    <div class="flex items-center justify-between mb-4 shrink-0">
      <h3 class="font-semibold text-slate-800 dark:text-white">Semua Tinta Paling Banyak Digunakan</h3>
      <button onclick="document.getElementById('modalSemuaTinta').classList.add('hidden')"
        class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
        <i class='bx bx-x text-2xl'></i>
      </button>
    </div>
    <div id="semuaTintaList" class="space-y-3.5 overflow-y-auto pr-1">
      @php
        $warnaSemua = ['bg-blue-500', 'bg-emerald-500', 'bg-orange-500', 'bg-violet-500', 'bg-red-500', 'bg-cyan-500', 'bg-pink-500', 'bg-amber-500'];
      @endphp
      @forelse($semuaTinta as $i => $t)
        <div class="tinta-item" data-page="{{ intdiv($i, 5) }}">
          <div class="flex justify-between text-xs xs:text-[13px] mb-1">
            <span class="text-slate-600 dark:text-slate-300 truncate pr-2">{{ $t->nama_barang ?? '-' }}</span>
            <span class="font-medium text-slate-700 dark:text-slate-200 shrink-0">{{ $t->total }}</span>
          </div>
          <div class="h-2 bg-slate-100 dark:bg-slate-800 rounded-full">
            <div class="h-2 {{ $warnaSemua[$i % count($warnaSemua)] }} rounded-full" style="width:{{ round($t->total / $maxSemuaTinta * 100) }}%"></div>
          </div>
        </div>
      @empty
        <p class="text-slate-400 text-center py-4">Belum ada data pemakaian</p>
      @endforelse
    </div>
    @if(count($semuaTinta) > 5)
    <div class="flex items-center justify-between pt-3 mt-3 border-t border-slate-100 dark:border-slate-800 shrink-0">
      <button type="button" id="btnPrevTinta" onclick="gantiPageTinta(-1)"
        class="flex items-center gap-1 text-xs font-medium px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-transparent">
        <i class='bx bx-chevron-left'></i> Sebelumnya
      </button>
      <span id="labelPageTinta" class="text-xs text-slate-500 dark:text-slate-400">Halaman 1</span>
      <button type="button" id="btnNextTinta" onclick="gantiPageTinta(1)"
        class="flex items-center gap-1 text-xs font-medium px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-transparent">
        Selanjutnya <i class='bx bx-chevron-right'></i>
      </button>
    </div>
    @endif
  </div>
</div>

<script>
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

  const mobileSearchRow = document.getElementById('mobileSearchRow');
  function toggleMobileSearch() {
    mobileSearchRow.classList.toggle('hidden');
  }

  const profileDropdown = document.getElementById('profileDropdown');
  function toggleProfileDropdown() {
    profileDropdown.classList.toggle('hidden');
  }
  document.addEventListener('click', (e) => {
    if (!e.target.closest('#profileBtn') && !e.target.closest('#profileDropdown')) {
      profileDropdown.classList.add('hidden');
    }
  });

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
  const savedDark = localStorage.getItem('darkMode') === '1' ||
    (localStorage.getItem('darkMode') === null && window.matchMedia('(prefers-color-scheme: dark)').matches);
  applyDarkMode(savedDark);

  // Chart pemakaian 7 hari (fixed, tidak bisa diubah)
  new Chart(document.getElementById('chartPemakaian'), {
    type: 'bar',
    data: {
      labels: @json($labelMingguan),
      datasets: [{
        label: 'Total Pemakaian',
        data: @json($dataMingguan),
        backgroundColor: '#3b82f6',
        borderRadius: 4,
        maxBarThickness: 32,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
  });

  // Chart pemakaian per divisi
  new Chart(document.getElementById('chartDivisi'), {
    type: 'doughnut',
    data: {
      labels: @json($pemakaianDivisi->pluck('divisi.nama_divisi')),
      datasets: [{
        data: @json($pemakaianDivisi->pluck('total')),
        backgroundColor: ['#2563eb', '#10b981', '#f97316', '#8b5cf6', '#06b6d4', '#cbd5e1'],
        borderWidth: 0,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '70%',
      plugins: { legend: { display: false } }
    }
  });

  // Chart pemakaian 1 bulan, di-render lazy saat modal detail dibuka
  let chartBulananInstance = null;
  function bukaModalGrafikBulanan() {
    document.getElementById('modalGrafikBulanan').classList.remove('hidden');
    if (!chartBulananInstance) {
      chartBulananInstance = new Chart(document.getElementById('chartPemakaianBulanan'), {
        type: 'bar',
        data: {
          labels: @json($labelBulanan),
          datasets: [{
            label: 'Total Pemakaian',
            data: @json($dataBulanan),
            backgroundColor: '#3b82f6',
            borderRadius: 4,
            maxBarThickness: 20,
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: {
            y: { beginAtZero: true, ticks: { precision: 0 } },
            x: { ticks: { autoSkip: true, maxRotation: 0, maxTicksLimit: 10 } }
          }
        }
      });
    }
  }

  // Pagination modal "Semua Tinta" — 5 item per halaman, murni di client (tanpa reload)
  let tintaPage = 0;
  function tampilkanPageTinta() {
    const items = document.querySelectorAll('#semuaTintaList .tinta-item');
    const totalPages = Math.max(1, Math.ceil(items.length / 5));
    if (tintaPage >= totalPages) tintaPage = totalPages - 1;
    if (tintaPage < 0) tintaPage = 0;

    items.forEach((el) => {
      const page = parseInt(el.dataset.page, 10);
      el.style.display = (page === tintaPage) ? '' : 'none';
    });

    const label = document.getElementById('labelPageTinta');
    if (label) label.textContent = `Halaman ${tintaPage + 1} dari ${totalPages}`;

    const btnPrev = document.getElementById('btnPrevTinta');
    const btnNext = document.getElementById('btnNextTinta');
    if (btnPrev) btnPrev.disabled = tintaPage === 0;
    if (btnNext) btnNext.disabled = tintaPage >= totalPages - 1;
  }
  function gantiPageTinta(delta) {
    tintaPage += delta;
    tampilkanPageTinta();
  }
  function bukaModalSemuaTinta() {
    document.getElementById('modalSemuaTinta').classList.remove('hidden');
    tintaPage = 0;
    tampilkanPageTinta();
  }
</script>

</body>
</html>