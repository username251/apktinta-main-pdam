<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Stock Opname - Inventory Tinta</title>
<link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    darkMode: 'class',
    theme: { extend: { screens: { 'xs': '375px' } } }
  }
</script>
<style>
  body { font-family: 'Segoe UI', ui-sans-serif, system-ui, sans-serif; overflow-x: hidden; }
  ::-webkit-scrollbar { width: 8px; height: 8px; }
  ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
  .dark ::-webkit-scrollbar-thumb { background: #334155; }

  /* Sidebar collapse */
  #sidebar { transition: width .25s ease, transform .25s ease; }
  #sidebar.collapsed { width: 5rem; }
  #sidebar.collapsed .sidebar-label,
  #sidebar.collapsed .sidebar-brand-text { display: none; }
  #sidebar.collapsed .nav-item { justify-content: center; }
  #mainWrap { transition: margin-left .25s ease; max-width: 100vw; }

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

  @include('partials.sidebar', ['active' => 'Stock-Opname'])

  <div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden" onclick="closeMobileSidebar()"></div>

  <div id="mainWrap" class="ml-64 flex-1 flex flex-col min-h-screen min-w-0">

    @include('partials.topbar')


    <!-- MOBILE SEARCH ROW -->
    <div id="mobileSearchRow" class="hidden lg:hidden bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-2.5 xs:px-4 py-2.5">
      <div class="relative">
        <i class='bx bx-search text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 text-sm'></i>
        <input type="text" placeholder="Cari barang, printer, divisi..." class="w-full bg-slate-100 dark:bg-slate-800 dark:text-slate-200 rounded-lg pl-9 pr-3 py-2 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
    </div>

    <main class="flex-1 p-2.5 xs:p-4 sm:p-6 min-w-0">
      <!-- ============ STOCK OPNAME ============ -->
      <section id="page-stockopname" class="page-content">

        @if (session('success'))
          <div class="mb-4 xs:mb-6 rounded-lg border border-emerald-200 dark:border-emerald-500/20 bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 text-xs xs:text-sm px-3.5 xs:px-4 py-2.5 xs:py-3">
            {{ session('success') }}
          </div>
        @endif
        @if (session('error'))
          <div class="mb-4 xs:mb-6 rounded-lg border border-red-200 dark:border-red-500/20 bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400 text-xs xs:text-sm px-3.5 xs:px-4 py-2.5 xs:py-3">
            {{ session('error') }}
          </div>
        @endif

        <div class="flex items-start justify-between mb-4 xs:mb-6 gap-3 flex-wrap">
          <div class="min-w-0">
            <h1 class="text-lg xs:text-2xl font-bold text-slate-800 dark:text-white">Stock Opname</h1>
            <p class="text-slate-500 dark:text-slate-400 text-xs xs:text-sm mt-1">Pencocokan stok sistem dengan stok fisik di gudang.</p>
          </div>

          @if (!$sesiAktif)
            <form action="{{ route('stok-opname.store') }}" method="POST">
              @csrf
              <button type="submit" class="bg-blue-600 text-white text-xs xs:text-sm px-3 xs:px-4 py-2 xs:py-2.5 rounded-lg flex items-center gap-2 font-medium shadow-sm shrink-0"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg><span class="hidden xs:inline">Mulai Opname Baru</span><span class="xs:hidden">Opname Baru</span></button>
            </form>
          @else
            <div class="flex items-center gap-2 shrink-0">
              <form action="{{ route('stok-opname.batal', $sesiAktif) }}" method="POST" onsubmit="return confirm('Batalkan sesi opname ini? Semua input pengecekan pada sesi ini akan dihapus.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-50 dark:bg-red-500/10 hover:bg-red-100 dark:hover:bg-red-500/20 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-500/30 text-xs xs:text-sm px-3 xs:px-4 py-2 xs:py-2.5 rounded-lg flex items-center gap-1.5 font-medium transition shrink-0">
                  <i class='bx bx-x-circle text-base'></i>
                  <span class="hidden xs:inline">Batalkan Sesi</span>
                  <span class="xs:hidden">Batal</span>
                </button>
              </form>

              <form action="{{ route('stok-opname.selesai', $sesiAktif) }}" method="POST" onsubmit="return confirm('Selesaikan sesi opname ini?');">
                @csrf
                @method('PUT')
                <button type="submit" class="bg-slate-800 dark:bg-white/10 text-white text-xs xs:text-sm px-3 xs:px-4 py-2 xs:py-2.5 rounded-lg flex items-center gap-2 font-medium shadow-sm shrink-0">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                  <span class="hidden xs:inline">Selesaikan Sesi</span>
                  <span class="xs:hidden">Selesai</span>
                </button>
              </form>
            </div>
          @endif
        </div>

        <div class="grid grid-cols-3 gap-2.5 xs:gap-4 mb-4 xs:mb-6">
          <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-3 xs:p-4"><p class="text-slate-400 text-[11px] xs:text-xs">Item Sudah Dicek</p><p class="text-xl xs:text-2xl font-bold text-slate-800 dark:text-white mt-1">{{ $sudahDicek }} / {{ $totalItem }}</p></div>
          <div class="bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-100 dark:border-emerald-500/20 rounded-xl p-3 xs:p-4"><p class="text-emerald-700 dark:text-emerald-400 text-[11px] xs:text-xs font-medium">Sesuai</p><p class="text-xl xs:text-2xl font-bold text-slate-800 dark:text-white mt-1">{{ $totalSesuai }}</p></div>
          <div class="bg-red-50 dark:bg-red-500/10 border border-red-100 dark:border-red-500/20 rounded-xl p-3 xs:p-4"><p class="text-red-700 dark:text-red-400 text-[11px] xs:text-xs font-medium">Selisih Ditemukan</p><p class="text-xl xs:text-2xl font-bold text-slate-800 dark:text-white mt-1">{{ $totalSelisih }}</p></div>
        </div>

        @if ($sesiAktif)
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5">
          <div class="flex items-center justify-between mb-4 gap-2 flex-wrap">
            <h3 class="font-semibold text-slate-800 dark:text-white">Sesi Opname — {{ $sesiAktif->tanggal->translatedFormat('d F Y') }}</h3>
            <span class="bg-blue-100 dark:bg-blue-500/20 text-blue-700 dark:text-blue-400 text-xs px-2.5 py-1 rounded-full font-medium">Sedang Berlangsung</span>
          </div>

          <form id="formOpname" action="{{ route('stok-opname.detail.updateBulk', $sesiAktif) }}" method="POST">
            @csrf
            @method('PUT')
            @if (request('sort'))
              <input type="hidden" name="sort" value="{{ request('sort') }}">
            @endif
            @if (request('dir'))
              <input type="hidden" name="dir" value="{{ request('dir') }}">
            @endif

            <!-- DESKTOP/TABLET TABLE (md and up) -->
            <div id="opnameDesktopView" class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm min-w-[640px]">
              @php
                $currentSort = request('sort');
                $currentDir = request('dir') === 'desc' ? 'desc' : 'asc';

                $sortLink = function (string $col) use ($currentSort, $currentDir) {
                    $nextDir = ($currentSort === $col && $currentDir === 'asc') ? 'desc' : 'asc';
                    return request()->fullUrlWithQuery(['sort' => $col, 'dir' => $nextDir]);
                };

                $sortIcon = function (string $col) use ($currentSort, $currentDir) {
                    if ($currentSort !== $col) {
                        return "<i class='bx bx-sort text-slate-500 text-sm'></i>";
                    }
                    return $currentDir === 'asc'
                        ? "<i class='bx bx-up-arrow-alt text-blue-500 text-sm'></i>"
                        : "<i class='bx bx-down-arrow-alt text-blue-500 text-sm'></i>";
                };
              @endphp
              <thead>
                <tr class="text-left text-slate-400 text-xs border-b border-slate-100 dark:border-slate-800">
                  <th class="pb-3 font-medium">
                    <a href="{{ $sortLink('kode') }}" class="inline-flex items-center gap-1 hover:text-slate-200 transition">
                      Kode {!! $sortIcon('kode') !!}
                    </a>
                  </th>
                  <th class="pb-3 font-medium">
                    <a href="{{ $sortLink('nama') }}" class="inline-flex items-center gap-1 hover:text-slate-200 transition">
                      Nama Barang {!! $sortIcon('nama') !!}
                    </a>
                  </th>
                  <th class="pb-3 font-medium">
                    <a href="{{ $sortLink('stok_sistem') }}" class="inline-flex items-center gap-1 hover:text-slate-200 transition">
                      Stok Sistem {!! $sortIcon('stok_sistem') !!}
                    </a>
                  </th>
                  <th class="pb-3 font-medium">
                    <a href="{{ $sortLink('stok_fisik') }}" class="inline-flex items-center gap-1 hover:text-slate-200 transition">
                      Stok Fisik {!! $sortIcon('stok_fisik') !!}
                    </a>
                  </th>
                  <th class="pb-3 font-medium">
                    <a href="{{ $sortLink('selisih') }}" class="inline-flex items-center gap-1 hover:text-slate-200 transition">
                      Selisih {!! $sortIcon('selisih') !!}
                    </a>
                  </th>
                  <th class="pb-3 font-medium">
                    <a href="{{ $sortLink('petugas') }}" class="inline-flex items-center gap-1 hover:text-slate-200 transition">
                      Petugas {!! $sortIcon('petugas') !!}
                    </a>
                  </th>
                  <th class="pb-3 font-medium">
                    <a href="{{ $sortLink('status') }}" class="inline-flex items-center gap-1 hover:text-slate-200 transition">
                      Status {!! $sortIcon('status') !!}
                    </a>
                  </th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach ($sesiAktif->detail as $d)
                <tr>
                  <td class="py-3 text-slate-500 dark:text-slate-400">{{ $d->barang->kode_barang }}</td>
                  <td class="py-3 font-medium text-slate-700 dark:text-slate-200">{{ $d->barang->nama_barang }}</td>
                  <td class="py-3 text-slate-700 dark:text-slate-300">{{ $d->stok_sistem }}</td>
                  @if ($d->status === 'Belum Dicek')
                    <td class="py-3" colspan="4">
                      <div class="flex items-center gap-2 flex-wrap">
                        <input type="number" name="stok_fisik[{{ $d->id }}]" min="0" placeholder="Stok fisik" class="w-24 xs:w-28 bg-slate-100 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-2.5 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <span class="bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-xs px-2 py-0.5 rounded-full font-medium">Belum Dicek</span>
                      </div>
                    </td>
                  @else
                    <td class="py-3 text-slate-700 dark:text-slate-300">{{ $d->stok_fisik }}</td>
                    <td class="py-3 {{ $d->selisih == 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-500' }}">{{ $d->selisih > 0 ? '+' : '' }}{{ $d->selisih }}</td>
                    <td class="py-3 text-slate-700 dark:text-slate-300">{{ $d->petugas->nama ?? '-' }}</td>
                    <td class="py-3">
                      @if ($d->status === 'Sesuai')
                        <span class="bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 text-xs px-2 py-0.5 rounded-full font-medium">Sesuai</span>
                      @else
                        <span class="bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400 text-xs px-2 py-0.5 rounded-full font-medium">Selisih</span>
                      @endif
                    </td>
                  @endif
                </tr>
                @endforeach
              </tbody>
            </table>
            </div>

            <!-- MOBILE CARD LIST (below md) -->
            <div id="opnameMobileView" class="md:hidden divide-y divide-slate-100 dark:divide-slate-800">
              @foreach ($sesiAktif->detail as $d)
                <div class="py-3.5">
                  <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                      <p class="font-medium text-slate-700 dark:text-slate-200">{{ $d->barang->nama_barang }}</p>
                      <p class="text-xs text-slate-400">{{ $d->barang->kode_barang }}</p>
                    </div>
                    @if ($d->status === 'Belum Dicek')
                      <span class="bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[11px] px-2 py-0.5 rounded-full font-medium shrink-0">Belum Dicek</span>
                    @elseif ($d->status === 'Sesuai')
                      <span class="bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 text-[11px] px-2 py-0.5 rounded-full font-medium shrink-0">Sesuai</span>
                    @else
                      <span class="bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400 text-[11px] px-2 py-0.5 rounded-full font-medium shrink-0">Selisih</span>
                    @endif
                  </div>

                  <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5">Stok sistem: <span class="text-slate-700 dark:text-slate-300 font-medium">{{ $d->stok_sistem }}</span></p>

                  @if ($d->status === 'Belum Dicek')
                    <input type="number" name="stok_fisik[{{ $d->id }}]" min="0" placeholder="Stok fisik" class="w-full bg-slate-100 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-2.5 py-1.5 text-xs mt-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                  @else
                    <div class="grid grid-cols-2 gap-x-3 gap-y-1 mt-2 text-xs">
                      <p class="text-slate-400">Stok fisik <span class="text-slate-700 dark:text-slate-300 block font-medium">{{ $d->stok_fisik }}</span></p>
                      <p class="text-slate-400">Selisih <span class="block font-medium {{ $d->selisih == 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-500' }}">{{ $d->selisih > 0 ? '+' : '' }}{{ $d->selisih }}</span></p>
                      <p class="text-slate-400 col-span-2">Petugas <span class="text-slate-700 dark:text-slate-300 font-medium">{{ $d->petugas->nama ?? '-' }}</span></p>
                    </div>
                  @endif
                </div>
              @endforeach
            </div>

            @if ($sesiAktif->detail->where('status', 'Belum Dicek')->count() > 0)
              <div class="mt-4 flex justify-end">
                <button type="submit" class="bg-blue-600 text-white text-xs xs:text-sm px-4 py-2 rounded-lg font-medium shadow-sm">Simpan Semua</button>
              </div>
            @endif
          </form>
        </div>
        @else
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-8 xs:p-10 text-center">
          <i class='bx bx-package text-3xl xs:text-4xl text-slate-300 dark:text-slate-700'></i>
          <p class="text-slate-500 dark:text-slate-400 text-xs xs:text-sm mt-3">Belum ada sesi opname yang berjalan. Klik "Mulai Opname Baru" untuk memulai.</p>
        </div>
        @endif

        <!-- ============ RIWAYAT SESI OPNAME ============ -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5 mt-4 xs:mt-6">
          <h3 class="font-semibold text-slate-800 dark:text-white mb-4">Riwayat Sesi Opname</h3>

          <!-- DESKTOP/TABLET TABLE (md and up) -->
          <div class="hidden md:block overflow-x-auto">
          <table class="w-full text-sm min-w-[620px]">
            @php
              $rSort = request('riwayat_sort');
              $rDir = request('riwayat_dir') === 'desc' ? 'desc' : 'asc';

              $riwayatSortLink = function (string $col) use ($rSort, $rDir) {
                  $nextDir = ($rSort === $col && $rDir === 'asc') ? 'desc' : 'asc';
                  return request()->fullUrlWithQuery(['riwayat_sort' => $col, 'riwayat_dir' => $nextDir]);
              };

              $riwayatSortIcon = function (string $col) use ($rSort, $rDir) {
                  if ($rSort !== $col) {
                      return "<i class='bx bx-sort text-slate-500 text-sm'></i>";
                  }
                  return $rDir === 'asc'
                      ? "<i class='bx bx-up-arrow-alt text-blue-500 text-sm'></i>"
                      : "<i class='bx bx-down-arrow-alt text-blue-500 text-sm'></i>";
              };
            @endphp 
          <thead>
            <tr class="text-left text-slate-400 text-xs border-b border-slate-100 dark:border-slate-800">
              <th class="pb-3 font-medium">
                <a href="{{ $riwayatSortLink('tanggal') }}" class="inline-flex items-center gap-1 hover:text-slate-200 transition">
                  Tanggal {!! $riwayatSortIcon('tanggal') !!}
                </a>
              </th>
              <th class="pb-3 font-medium">
                <a href="{{ $riwayatSortLink('jumlah_item') }}" class="inline-flex items-center gap-1 hover:text-slate-200 transition">
                  Jumlah Item {!! $riwayatSortIcon('jumlah_item') !!}
                </a>
              </th>
              <th class="pb-3 font-medium">
                <a href="{{ $riwayatSortLink('sesuai') }}" class="inline-flex items-center gap-1 hover:text-slate-200 transition">
                  Sesuai {!! $riwayatSortIcon('sesuai') !!}
                </a>
              </th>
              <th class="pb-3 font-medium">
                <a href="{{ $riwayatSortLink('selisih') }}" class="inline-flex items-center gap-1 hover:text-slate-200 transition">
                  Selisih {!! $riwayatSortIcon('selisih') !!}
                </a>
              </th>
              <th class="pb-3 font-medium">Status</th>
              <th class="pb-3 font-medium text-right">Aksi</th>
            </tr>
          </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
              @forelse ($riwayatSesi as $sesi)
                <tr>
                  <td class="py-3 text-slate-700 dark:text-slate-300">{{ $sesi->tanggal->translatedFormat('d F Y') }}</td>
                  <td class="py-3 text-slate-700 dark:text-slate-300">{{ $sesi->detail->count() }}</td>
                  <td class="py-3 text-emerald-600 dark:text-emerald-400">{{ $sesi->detail->where('status', 'Sesuai')->count() }}</td>
                  <td class="py-3 {{ $sesi->detail->where('status', 'Selisih')->count() > 0 ? 'text-red-500' : 'text-slate-500 dark:text-slate-400' }}">{{ $sesi->detail->where('status', 'Selisih')->count() }}</td>
                  <td class="py-3"><span class="bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-xs px-2 py-0.5 rounded-full font-medium">Selesai</span></td>
                  <td class="py-3 text-right">
                    <button type="button" onclick="openOpnameDetail({{ $sesi->id }}, '{{ $sesi->tanggal->translatedFormat('d F Y') }}')" class="inline-flex items-center gap-1.5 bg-blue-50 dark:bg-blue-500/10 hover:bg-blue-100 dark:hover:bg-blue-500/20 active:scale-95 text-blue-600 dark:text-blue-400 text-xs font-medium px-3 py-1.5 rounded-lg transition-all">
                      Detail
                    </button>
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" class="py-6 text-center text-slate-400">Belum ada riwayat sesi opname yang selesai.</td></tr>
              @endforelse
            </tbody>
          </table>
          </div>

          <!-- MOBILE CARD LIST (below md) -->
          <div class="md:hidden divide-y divide-slate-100 dark:divide-slate-800">
            @forelse ($riwayatSesi as $sesi)
              <div class="py-3.5">
                <div class="flex items-center justify-between gap-2">
                  <p class="font-medium text-slate-700 dark:text-slate-200">{{ $sesi->tanggal->translatedFormat('d F Y') }}</p>
                  <span class="bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[11px] px-2 py-0.5 rounded-full font-medium shrink-0">Selesai</span>
                </div>
                <div class="grid grid-cols-3 gap-2 mt-2 text-xs">
                  <p class="text-slate-400">Item <span class="block text-slate-700 dark:text-slate-300 font-medium">{{ $sesi->detail->count() }}</span></p>
                  <p class="text-slate-400">Sesuai <span class="block text-emerald-600 dark:text-emerald-400 font-medium">{{ $sesi->detail->where('status', 'Sesuai')->count() }}</span></p>
                  <p class="text-slate-400">Selisih <span class="block font-medium {{ $sesi->detail->where('status', 'Selisih')->count() > 0 ? 'text-red-500' : 'text-slate-500 dark:text-slate-400' }}">{{ $sesi->detail->where('status', 'Selisih')->count() }}</span></p>
                </div>
                <button type="button" onclick="openOpnameDetail({{ $sesi->id }}, '{{ $sesi->tanggal->translatedFormat('d F Y') }}')" class="mt-2.5 w-full inline-flex items-center justify-center gap-1.5 bg-blue-50 dark:bg-blue-500/10 hover:bg-blue-100 dark:hover:bg-blue-500/20 active:scale-95 text-blue-600 dark:text-blue-400 text-xs font-medium py-2 rounded-lg transition-all">
                  Lihat Detail
                </button>
              </div>
            @empty
              <p class="py-6 text-center text-slate-400 text-sm">Belum ada riwayat sesi opname yang selesai.</p>
            @endforelse
          </div>

          <div class="mt-4 overflow-x-auto">
            {{ $riwayatSesi->links() }}
          </div>
        </div>

        <!-- Data JSON per sesi, dipakai modal Detail -->
        @foreach ($riwayatSesi as $sesi)
          <script type="application/json" id="opname-json-{{ $sesi->id }}">
            {!! $sesi->detail->map(fn ($d) => [
                'kode'        => $d->barang->kode_barang ?? '-',
                'nama'        => $d->barang->nama_barang ?? '-',
                'stok_sistem' => $d->stok_sistem,
                'stok_fisik'  => $d->stok_fisik,
                'selisih'     => $d->selisih,
                'petugas'     => $d->petugas->nama ?? null,
                'status'      => $d->status,
            ])->toJson() !!}
          </script>
        @endforeach
      </section>
    </main>

  </div>

</div>

<!-- ============ MODAL DETAIL SESI OPNAME ============ -->
<div id="opnameDetailModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
  <div class="absolute inset-0 bg-black/50" onclick="closeOpnameDetail()"></div>
  <div class="relative bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl w-full max-w-4xl max-h-[88vh] flex flex-col shadow-xl">
    <div class="flex items-center justify-between px-5 xs:px-6 py-4 border-b border-slate-100 dark:border-slate-800 shrink-0">
      <div>
        <h3 class="font-semibold text-base xs:text-lg text-slate-800 dark:text-white">Detail Sesi Opname</h3>
        <p id="opnameDetailTanggal" class="text-xs xs:text-sm text-slate-500 dark:text-slate-400 mt-0.5"></p>
      </div>
      <button type="button" onclick="closeOpnameDetail()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
        <i class='bx bx-x text-2xl'></i>
      </button>
    </div>
    <div class="p-5 xs:p-6 overflow-y-auto flex-1">
      <div class="hidden sm:block overflow-x-auto">
        <table class="w-full text-sm min-w-[560px]">
          <thead>
            <tr class="text-left text-slate-400 text-xs border-b border-slate-100 dark:border-slate-800">
              <th class="pb-3 font-medium">Kode</th>
              <th class="pb-3 font-medium">Nama Barang</th>
              <th class="pb-3 font-medium">Stok Sistem</th>
              <th class="pb-3 font-medium">Stok Fisik</th>
              <th class="pb-3 font-medium">Selisih</th>
              <th class="pb-3 font-medium">Petugas</th>
              <th class="pb-3 font-medium">Status</th>
            </tr>
          </thead>
          <tbody id="opnameDetailTableBody" class="divide-y divide-slate-100 dark:divide-slate-800"></tbody>
        </table>
      </div>
      <div id="opnameDetailCardList" class="sm:hidden divide-y divide-slate-100 dark:divide-slate-800"></div>
    </div>

    <!-- FOOTER PAGINATION -->
    <div class="flex items-center justify-between gap-3 px-5 xs:px-6 py-3.5 border-t border-slate-100 dark:border-slate-800 shrink-0">
      <p id="opnameDetailPageInfo" class="text-xs text-slate-500 dark:text-slate-400"></p>
      <div class="flex items-center gap-2">
        <button type="button" id="opnameDetailPrevBtn" onclick="changeOpnameDetailPage(-1)" class="flex items-center gap-1 text-xs font-medium px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 disabled:opacity-40 disabled:cursor-not-allowed">
          <i class='bx bx-chevron-left'></i> Sebelumnya
        </button>
        <button type="button" id="opnameDetailNextBtn" onclick="changeOpnameDetailPage(1)" class="flex items-center gap-1 text-xs font-medium px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 disabled:opacity-40 disabled:cursor-not-allowed">
          Selanjutnya <i class='bx bx-chevron-right'></i>
        </button>
      </div>
    </div>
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

  // restore sidebar collapse state (desktop only)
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

  // Profile dropdown
  const profileDropdown = document.getElementById('profileDropdown');
  function toggleProfileDropdown() {
    profileDropdown.classList.toggle('hidden');
  }
  document.addEventListener('click', (e) => {
    if (!e.target.closest('#profileBtn') && !e.target.closest('#profileDropdown')) {
      profileDropdown.classList.add('hidden');
    }
  });

  // Dark mode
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

  // Stock Opname: desktop table & mobile card list punya input stok_fisik
  // dengan name yang sama (untuk barang yang sama), tapi cuma salah satu yang
  // kelihatan sesuai lebar layar. Sebelum submit, disable input dari sisi yang
  // sedang tersembunyi supaya tidak ikut terkirim dan menimpa nilai yang diisi.
  const formOpname = document.getElementById('formOpname');
  if (formOpname) {
    formOpname.addEventListener('submit', () => {
      const isDesktop = window.matchMedia('(min-width: 768px)').matches;
      const desktopView = document.getElementById('opnameDesktopView');
      const mobileView = document.getElementById('opnameMobileView');
      const hiddenView = isDesktop ? mobileView : desktopView;
      if (hiddenView) {
        hiddenView.querySelectorAll('input[name^="stok_fisik"]').forEach((el) => {
          el.disabled = true;
        });
      }
    });
  }

  // ============ Modal Detail Sesi Opname (riwayat), dengan pagination client-side ============
  const OPNAME_DETAIL_PAGE_SIZE = 6;
  let opnameDetailItems = [];
  let opnameDetailPage = 1;

  function badgeStatus(status) {
    if (status === 'Sesuai') return '<span class="bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 text-xs px-2 py-0.5 rounded-full font-medium">Sesuai</span>';
    if (status === 'Selisih') return '<span class="bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400 text-xs px-2 py-0.5 rounded-full font-medium">Selisih</span>';
    return '<span class="bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-xs px-2 py-0.5 rounded-full font-medium">' + status + '</span>';
  }
  function selisihClass(s) {
    return (s === null || s === undefined) ? 'text-slate-500 dark:text-slate-400' : (s == 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-500');
  }
  function selisihText(s) {
    if (s === null || s === undefined) return '-';
    return (s > 0 ? '+' : '') + s;
  }

  function openOpnameDetail(sesiId, tanggal) {
    const dataEl = document.getElementById('opname-json-' + sesiId);
    if (!dataEl) return;

    opnameDetailItems = JSON.parse(dataEl.textContent);
    opnameDetailPage = 1;

    document.getElementById('opnameDetailTanggal').textContent = tanggal;
    document.getElementById('opnameDetailModal').classList.remove('hidden');

    renderOpnameDetailPage();
  }

  function renderOpnameDetailPage() {
    const totalItems = opnameDetailItems.length;
    const totalPages = Math.max(1, Math.ceil(totalItems / OPNAME_DETAIL_PAGE_SIZE));
    if (opnameDetailPage > totalPages) opnameDetailPage = totalPages;
    if (opnameDetailPage < 1) opnameDetailPage = 1;

    const start = (opnameDetailPage - 1) * OPNAME_DETAIL_PAGE_SIZE;
    const pageItems = opnameDetailItems.slice(start, start + OPNAME_DETAIL_PAGE_SIZE);

    document.getElementById('opnameDetailTableBody').innerHTML = pageItems.map(d => `
      <tr>
        <td class="py-3 text-slate-500 dark:text-slate-400">${d.kode}</td>
        <td class="py-3 font-medium text-slate-700 dark:text-slate-200">${d.nama}</td>
        <td class="py-3 text-slate-700 dark:text-slate-300">${d.stok_sistem}</td>
        <td class="py-3 text-slate-700 dark:text-slate-300">${d.stok_fisik ?? '-'}</td>
        <td class="py-3 ${selisihClass(d.selisih)}">${selisihText(d.selisih)}</td>
        <td class="py-3 text-slate-700 dark:text-slate-300">${d.petugas ?? '-'}</td>
        <td class="py-3">${badgeStatus(d.status)}</td>
      </tr>
    `).join('');

    document.getElementById('opnameDetailCardList').innerHTML = pageItems.map(d => `
      <div class="py-3">
        <div class="flex items-start justify-between gap-2">
          <div class="min-w-0">
            <p class="font-medium text-slate-700 dark:text-slate-200">${d.nama}</p>
            <p class="text-xs text-slate-400">${d.kode}</p>
          </div>
          ${badgeStatus(d.status)}
        </div>
        <div class="grid grid-cols-2 gap-x-3 gap-y-1 mt-2 text-xs">
          <p class="text-slate-400">Stok sistem <span class="text-slate-700 dark:text-slate-300 block font-medium">${d.stok_sistem}</span></p>
          <p class="text-slate-400">Stok fisik <span class="text-slate-700 dark:text-slate-300 block font-medium">${d.stok_fisik ?? '-'}</span></p>
          <p class="text-slate-400">Selisih <span class="block font-medium ${selisihClass(d.selisih)}">${selisihText(d.selisih)}</span></p>
          <p class="text-slate-400">Petugas <span class="text-slate-700 dark:text-slate-300 block font-medium">${d.petugas ?? '-'}</span></p>
        </div>
      </div>
    `).join('');

    const rangeStart = totalItems === 0 ? 0 : start + 1;
    const rangeEnd = Math.min(start + OPNAME_DETAIL_PAGE_SIZE, totalItems);
    document.getElementById('opnameDetailPageInfo').textContent =
      totalItems === 0 ? 'Tidak ada item' : `Menampilkan ${rangeStart}-${rangeEnd} dari ${totalItems} item · Halaman ${opnameDetailPage}/${totalPages}`;

    document.getElementById('opnameDetailPrevBtn').disabled = opnameDetailPage <= 1;
    document.getElementById('opnameDetailNextBtn').disabled = opnameDetailPage >= totalPages;
  }

  function changeOpnameDetailPage(delta) {
    opnameDetailPage += delta;
    renderOpnameDetailPage();
  }

  function closeOpnameDetail() {
    document.getElementById('opnameDetailModal').classList.add('hidden');
  }
</script>

</body>
</html>