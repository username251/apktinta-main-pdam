<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Barang - Inventory Tinta</title>
<link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  tailwind.config = {
    darkMode: 'class',
    theme: { extend: { screens: { 'xs': '375px' } } }
  }
  if (localStorage.getItem('darkMode') === '1') {
    document.documentElement.classList.add('dark');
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

  @include('partials.sidebar', ['active' => 'Data-Barang'])

  <!-- MOBILE OVERLAY -->
  <div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden" onclick="closeMobileSidebar()"></div>

  <!-- MAIN -->
  <div id="mainWrap" class="ml-64 flex-1 flex flex-col min-h-screen">

    <!-- TOPBAR -->
    @include('partials.topbar', ['searchRoute' => 'Data-Barang', 'searchPlaceholder' => 'Cari kode/nama barang...'])


    <!-- MOBILE SEARCH ROW -->
    <div id="mobileSearchRow" class="hidden lg:hidden bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-2.5 xs:px-4 py-2.5">
      <div class="relative">
        <i class='bx bx-search text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 text-sm'></i>
        <input type="text" placeholder="Cari kode / nama barang..." class="w-full bg-slate-100 dark:bg-slate-800 dark:text-slate-200 rounded-lg pl-9 pr-3 py-2 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
    </div>

    <main class="flex-1 p-2.5 xs:p-4 sm:p-6">
      <!-- ============ DATA BARANG ============ -->
      <section id="page-databarang" class="page-content">

        @if(session('success'))
        <div class="mb-4 bg-green-50 dark:bg-green-500/10 border border-green-200 dark:border-green-500/20 text-green-700 dark:text-green-400 text-sm rounded-lg px-4 py-2.5">
          {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="mb-4 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-600 dark:text-red-400 text-sm rounded-lg px-4 py-2.5">
          {{ session('error') }}
        </div>
        @endif

        @if($errors->any())
        <div class="mb-4 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-600 dark:text-red-400 text-sm rounded-lg px-4 py-2.5 space-y-1">
          @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
        @endif

        <div class="flex items-start justify-between mb-4 xs:mb-6 gap-3 flex-wrap">
          <div>
            <h1 class="text-lg xs:text-2xl font-bold text-slate-800 dark:text-white">Data Barang</h1>
            <p class="text-slate-500 dark:text-slate-400 text-xs xs:text-sm mt-1">Kelola master data tinta, cartridge, dan toner yang tersedia di gudang.</p>
          </div>
          <div class="flex gap-2 shrink-0">
            <button onclick="openAddKategoriModal()" class="bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 text-xs xs:text-sm px-3 xs:px-4 py-2 xs:py-2.5 rounded-lg flex items-center gap-2 font-medium shadow-sm">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path d="M12 5v14M5 12h14"/></svg>Tambah Kategori
            </button>
            <button onclick="openAddModal()" class="bg-blue-600 text-white text-xs xs:text-sm px-3 xs:px-4 py-2 xs:py-2.5 rounded-lg flex items-center gap-2 font-medium shadow-sm">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path d="M12 5v14M5 12h14"/></svg>Tambah Barang
            </button>
          </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 xs:gap-4 mb-4 xs:mb-6">
          <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-3 xs:p-4"><p class="text-slate-400 text-[11px] xs:text-xs">Total Item</p><p class="text-xl xs:text-2xl font-bold text-slate-800 dark:text-white mt-1">{{ $totalItem }}</p></div>
          <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-3 xs:p-4"><p class="text-emerald-600 dark:text-emerald-400 text-[11px] xs:text-xs font-medium">Stok Aman</p><p class="text-xl xs:text-2xl font-bold text-slate-800 dark:text-white mt-1">{{ $stokAman }}</p></div>
          <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-3 xs:p-4"><p class="text-orange-600 dark:text-orange-400 text-[11px] xs:text-xs font-medium">Stok Minim</p><p class="text-xl xs:text-2xl font-bold text-slate-800 dark:text-white mt-1">{{ $stokMinim }}</p></div>
          <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-3 xs:p-4"><p class="text-red-600 dark:text-red-400 text-[11px] xs:text-xs font-medium">Habis</p><p class="text-xl xs:text-2xl font-bold text-slate-800 dark:text-white mt-1">{{ $stokHabis }}</p></div>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5">
          <form id="bulkDeleteForm" action="{{ route('data-barang.bulk-destroy') }}" method="POST">
            @csrf
            @method('DELETE')
          </form>
          <div id="bulkActionBar" class="hidden items-center justify-between gap-3 flex-wrap mb-4 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-700 dark:text-red-400 px-4 py-2.5 rounded-lg text-xs sm:text-sm">
            <span><strong id="selectedCount">0</strong> barang dipilih</span>
            <button type="button" id="btnBulkDelete" class="bg-red-600 hover:bg-red-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-medium transition">
              Hapus Terpilih
            </button>
          </div>
          <form method="GET" action="{{ route('Data-Barang') }}" class="flex items-center gap-3 mb-4 flex-wrap">
            <div class="relative flex-1 min-w-[200px]">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
              <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari kode atau nama barang..." class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border border-slate-200 dark:border-slate-700 rounded-lg pl-9 pr-3 py-2 text-sm placeholder:text-slate-400">
            </div>
            <select name="kategori_id" onchange="this.form.submit()" class="border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm text-slate-500">
              <option value="">Semua Kategori</option>
              @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}" {{ (string) request('kategori_id') === (string) $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
              @endforeach
            </select>
            <select name="status" onchange="this.form.submit()" class="border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm text-slate-500">
              @foreach([10, 25, 50, 100] as $limit)
                <option value="{{ $limit }}" {{ (int) request('per_page', 10) === $limit ? 'selected' : '' }}>
                  {{ $limit }} / halaman
                </option>
              @endforeach
              <option value="">Semua Status</option>
              <option value="aman" {{ request('status') === 'aman' ? 'selected' : '' }}>Aman</option>
              <option value="minim" {{ request('status') === 'minim' ? 'selected' : '' }}>Minim</option>
              <option value="habis" {{ request('status') === 'habis' ? 'selected' : '' }}>Habis</option>
            </select>
          </form>

          <!-- ===== DESKTOP / TABLET: TABLE VIEW ===== -->
          <div class="hidden sm:block overflow-x-auto">
          <table class="w-full text-sm min-w-[760px]">
            <thead>
              <tr class="text-left text-slate-400 text-xs border-b border-slate-100 dark:border-slate-800"><tr class="text-left text-slate-400 text-xs border-b border-slate-100 dark:border-slate-800">
              <th class="pb-3 pr-2 font-medium w-8">
                <input type="checkbox" id="selectAllDesktop" class="rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-0 cursor-pointer">
              </th>
              <th class="pb-3 font-medium">Kode</th>
              <th class="pb-3 font-medium">Nama Barang</th>
              <th class="pb-3 font-medium">Kategori</th>
              <th class="pb-3 font-medium">Merk</th>
              <th class="pb-3 font-medium">Stok</th>
              <th class="pb-3 font-medium">Satuan</th>
              <th class="pb-3 font-medium">Status</th>
              <th class="pb-3 font-medium">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
              @forelse($barangs as $barang)
                @php
                  $statusLabel = 'Aman';
                  $statusClass = 'bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400';
                  if ($barang->stok <= $batasHabis) {
                      $statusLabel = 'Habis';
                      $statusClass = 'bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400';
                  } elseif ($barang->stok <= $batasMinim) {
                      $statusLabel = 'Minim';
                      $statusClass = 'bg-orange-100 dark:bg-orange-500/20 text-orange-700 dark:text-orange-400';
                  }
                @endphp
                <tr>
                  <td class="py-3 pr-2">
                    <input type="checkbox" name="ids[]" value="{{ $barang->id }}" form="bulkDeleteForm" class="bulk-checkbox rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-0 cursor-pointer">
                  </td>
                  <td class="py-3 text-slate-500 dark:text-slate-400">{{ $barang->kode_barang }}</td>
                  <td class="py-3 font-medium text-slate-700 dark:text-slate-200">{{ $barang->nama_barang }}</td>
                  <td class="py-3 text-slate-700 dark:text-slate-300">{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                  <td class="py-3 text-slate-700 dark:text-slate-300">{{ $barang->merk ?? '-' }}</td>
                  <td class="py-3 text-slate-700 dark:text-slate-300">{{ $barang->stok }}</td>
                  <td class="py-3 text-slate-700 dark:text-slate-300">pcs</td>
                  <td class="py-3"><span class="{{ $statusClass }} text-xs px-2 py-0.5 rounded-full font-medium">{{ $statusLabel }}</span></td>
                  <td class="py-3">
                    <div class="flex gap-2 text-slate-400">
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 hover:text-blue-600 cursor-pointer"
                        onclick="openViewModal(this)"
                        data-id="{{ $barang->id }}"
                        data-kode="{{ $barang->kode_barang }}"
                        data-nama="{{ $barang->nama_barang }}"
                        data-kategori="{{ $barang->kategori->nama_kategori ?? '-' }}"
                        data-merk="{{ $barang->merk ?? '-' }}"
                        data-satuan="pcs"
                        data-stok="{{ $barang->stok }}"
                      ><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 hover:text-blue-600 cursor-pointer"
                        onclick="openEditModal(this)"
                        data-id="{{ $barang->id }}"
                        data-kode="{{ $barang->kode_barang }}"
                        data-nama="{{ $barang->nama_barang }}"
                        data-kategori-id="{{ $barang->kategori_id }}"
                        data-merk="{{ $barang->merk }}"
                        data-satuan="pcs"
                        data-stok="{{ $barang->stok }}"
                      ><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                      <form id="form-hapus-{{ $barang->id }}" action="{{ route('data-barang.destroy', $barang->id) }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                      </form>
                      <button type="button" class="btn-hapus-barang" data-id="{{ $barang->id }}" data-nama="{{ $barang->nama_barang }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 hover:text-red-500 cursor-pointer"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0-1 14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2L4 6"/></svg>
                      </button>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="py-6 text-center text-slate-400">Belum ada data barang.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
          </div>

          <!-- ===== MOBILE: CARD VIEW ===== -->
          <div class="sm:hidden space-y-3">
            <div class="flex items-center gap-2 pb-1 text-xs text-slate-500 dark:text-slate-400">
              <input type="checkbox" id="selectAllMobile" class="rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-0 cursor-pointer">
              <label for="selectAllMobile" class="cursor-pointer">Pilih semua di halaman ini</label>
            </div>
            @forelse($barangs as $barang)
              @php
                $statusLabel = 'Aman';
                $statusClass = 'bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400';
                if ($barang->stok <= $batasHabis) {
                    $statusLabel = 'Habis';
                    $statusClass = 'bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400';
                } elseif ($barang->stok <= $batasMinim) {
                    $statusLabel = 'Minim';
                    $statusClass = 'bg-orange-100 dark:bg-orange-500/20 text-orange-700 dark:text-orange-400';
                }
              @endphp
              <div class="border border-slate-200 dark:border-slate-800 rounded-xl p-3.5">
                <div class="flex items-start justify-between gap-3">
                  <div class="flex items-start gap-2.5 min-w-0">
                    <input type="checkbox" name="ids[]" value="{{ $barang->id }}" form="bulkDeleteForm" class="bulk-checkbox mt-1 rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-0 cursor-pointer">
                    <div class="min-w-0">
                      <p class="font-medium text-slate-700 dark:text-slate-200 break-words">{{ $barang->nama_barang }}</p>
                      <p class="text-xs text-slate-400 mt-0.5">{{ $barang->kode_barang }}</p>
                    </div>
                  </div>
                  <div class="min-w-0">
                    <p class="font-medium text-slate-700 dark:text-slate-200 break-words">{{ $barang->nama_barang }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $barang->kode_barang }}</p>
                  </div>
                  <span class="{{ $statusClass }} shrink-0 text-xs px-2 py-0.5 rounded-full font-medium">{{ $statusLabel }}</span>
                </div>

                <div class="grid grid-cols-2 gap-x-3 gap-y-1.5 mt-3 text-xs">
                  <div><span class="text-slate-400">Kategori</span><p class="text-slate-700 dark:text-slate-300">{{ $barang->kategori->nama_kategori ?? '-' }}</p></div>
                  <div><span class="text-slate-400">Merk</span><p class="text-slate-700 dark:text-slate-300">{{ $barang->merk ?? '-' }}</p></div>
                  <div><span class="text-slate-400">Stok</span><p class="text-slate-700 dark:text-slate-300">{{ $barang->stok }}</p></div>
                  <div><span class="text-slate-400">Satuan</span><p class="text-slate-700 dark:text-slate-300">pcs</p></div>
                </div>

                <div class="flex gap-4 text-slate-400 mt-3 pt-3 border-t border-slate-100 dark:border-slate-800">
                  <button type="button" class="flex items-center gap-1.5 text-xs hover:text-blue-600"
                    onclick="openViewModal(this)"
                    data-id="{{ $barang->id }}"
                    data-kode="{{ $barang->kode_barang }}"
                    data-nama="{{ $barang->nama_barang }}"
                    data-kategori="{{ $barang->kategori->nama_kategori ?? '-' }}"
                    data-merk="{{ $barang->merk ?? '-' }}"
                    data-satuan="pcs"
                    data-stok="{{ $barang->stok }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    Detail
                  </button>
                  <button type="button" class="flex items-center gap-1.5 text-xs hover:text-blue-600"
                    onclick="openEditModal(this)"
                    data-id="{{ $barang->id }}"
                    data-kode="{{ $barang->kode_barang }}"
                    data-nama="{{ $barang->nama_barang }}"
                    data-kategori-id="{{ $barang->kategori_id }}"
                    data-merk="{{ $barang->merk }}"
                    data-satuan="pcs"
                    data-stok="{{ $barang->stok }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edit
                  </button>
                  <form id="form-hapus-{{ $barang->id }}" action="{{ route('data-barang.destroy', $barang->id) }}" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="flex items-center gap-1.5 text-xs hover:text-red-500">
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0-1 14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2L4 6"/></svg>
                      Hapus
                    </button>
                  </form>
                </div>
              </div>
            @empty
              <p class="py-6 text-center text-slate-400 text-sm">Belum ada data barang.</p>
            @endforelse
          </div>

          <div class="flex items-center justify-between mt-4 text-sm text-slate-500 dark:text-slate-400 flex-wrap gap-3">
            <span>Menampilkan {{ $barangs->firstItem() ?? 0 }} - {{ $barangs->lastItem() ?? 0 }} dari {{ $barangs->total() }} data</span>
            <div class="flex gap-1">
              <a href="{{ $barangs->onFirstPage() ? '#' : $barangs->previousPageUrl() }}" class="w-8 h-8 rounded-lg border border-slate-200 dark:border-slate-700 flex items-center justify-center hover:bg-slate-50 dark:hover:bg-slate-800 {{ $barangs->onFirstPage() ? 'opacity-50 pointer-events-none' : '' }}">‹</a>
              @for($page = 1; $page <= $barangs->lastPage(); $page++)
                <a href="{{ $barangs->url($page) }}" class="w-8 h-8 rounded-lg flex items-center justify-center {{ $page == $barangs->currentPage() ? 'bg-blue-600 text-white' : 'border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800' }}">{{ $page }}</a>
              @endfor
              <a href="{{ $barangs->hasMorePages() ? $barangs->nextPageUrl() : '#' }}" class="w-8 h-8 rounded-lg border border-slate-200 dark:border-slate-700 flex items-center justify-center hover:bg-slate-50 dark:hover:bg-slate-800 {{ !$barangs->hasMorePages() ? 'opacity-50 pointer-events-none' : '' }}">›</a>
            </div>
          </div>
        </div>
      </section>
    </main>

  </div>

</div>

<!-- MODAL TAMBAH -->
<div id="addModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-md p-5 xs:p-6">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-semibold text-slate-800 dark:text-white">Tambah Barang</h3>
      <button type="button" onclick="closeAddModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-white text-xl leading-none">&times;</button>
    </div>
    <form action="{{ route('data-barang.store') }}" method="POST" class="space-y-3">
      @csrf
      <input type="text" name="kode_barang" placeholder="Kode Barang" class="w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm" required>
      <input type="text" name="nama_barang" placeholder="Nama Barang" class="w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm" required>
      <select name="kategori_id" class="w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm" required>
        <option value="">-- Pilih Kategori --</option>
        @foreach($kategoris as $kategori)
          <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
        @endforeach
      </select>
      <input type="text" name="merk" placeholder="Merk (opsional)" class="w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm">
      <input type="number" name="stok" placeholder="Stok" class="w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm" required>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="closeAddModal()" class="px-4 py-2 text-sm rounded-lg border dark:border-slate-700 dark:text-slate-300">Batal</button>
        <button type="submit" class="px-4 py-2 text-sm rounded-lg bg-blue-600 text-white">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL TAMBAH KATEGORI -->
<div id="addKategoriModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-md p-5 xs:p-6">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-semibold text-slate-800 dark:text-white">Tambah Kategori</h3>
      <button type="button" onclick="closeAddKategoriModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-white text-xl leading-none">&times;</button>
    </div>

    <form action="{{ route('data-kategori.store') }}" method="POST" class="space-y-3">
      @csrf
      <input type="text" name="nama_kategori" placeholder="Nama Kategori" class="w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm" required autofocus>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="closeAddKategoriModal()" class="px-4 py-2 text-sm rounded-lg border dark:border-slate-700 dark:text-slate-300">Batal</button>
        <button type="submit" class="px-4 py-2 text-sm rounded-lg bg-blue-600 text-white">Simpan</button>
      </div>
    </form>

    <!-- Daftar Kategori -->
    <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800">
      <p class="text-xs font-medium text-slate-400 mb-2">Daftar Kategori</p>
      <div class="max-h-52 overflow-y-auto space-y-1.5 pr-1">
        @forelse($kategoris as $kategori)
        <div class="flex items-center justify-between gap-2 bg-slate-50 dark:bg-slate-800 rounded-lg px-3 py-2">
          <span class="text-sm text-slate-700 dark:text-slate-200 truncate">{{ $kategori->nama_kategori }}</span>
          <div class="flex items-center gap-2 shrink-0">
            <button type="button"
              onclick="openEditKategoriModal(this)"
              data-id="{{ $kategori->id }}"
              data-nama="{{ $kategori->nama_kategori }}"
              class="text-slate-400 hover:text-blue-500 transition"
              title="Edit Kategori">
              <i class='bx bx-edit text-base'></i>
            </button>
            <form action="{{ route('data-kategori.destroy', $kategori->id) }}" method="POST" onsubmit="return confirm('Yakin hapus kategori {{ $kategori->nama_kategori }}?')" class="inline-flex">
              @csrf
              @method('DELETE')
              <button type="submit" class="text-slate-400 hover:text-red-500 transition" title="Hapus Kategori">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0-1 14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2L4 6"/></svg>
              </button> 
            </form>
          </div>
        </div>
        @empty
          <p class="text-xs text-slate-400 text-center py-2">Belum ada kategori.</p>
        @endforelse
      </div>
    </div>
  </div>
</div>

<!-- MODAL EDIT KATEGORI -->
<div id="editKategoriModal" class="hidden fixed inset-0 bg-black/40 z-[60] flex items-center justify-center p-4">
  <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-md p-5 xs:p-6">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-semibold text-slate-800 dark:text-white">Edit Kategori</h3>
      <button type="button" onclick="closeEditKategoriModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-white text-xl leading-none">&times;</button>
    </div>

    <form id="editKategoriForm" method="POST" class="space-y-3">
      @csrf
      @method('PUT')
      <input type="text" id="edit_nama_kategori" name="nama_kategori" placeholder="Nama Kategori" class="w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm" required>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="closeEditKategoriModal()" class="px-4 py-2 text-sm rounded-lg border dark:border-slate-700 dark:text-slate-300">Batal</button>
        <button type="submit" class="px-4 py-2 text-sm rounded-lg bg-blue-600 text-white">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL EDIT -->
<div id="editModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-md p-5 xs:p-6">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-semibold text-slate-800 dark:text-white">Edit Barang</h3>
      <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-white text-xl leading-none">&times;</button>
    </div>
    <form id="editForm" method="POST" class="space-y-3">
      @csrf
      @method('PUT')
      <input type="text" id="edit_kode_barang" name="kode_barang" placeholder="Kode Barang" class="w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm" required>
      <input type="text" id="edit_nama_barang" name="nama_barang" placeholder="Nama Barang" class="w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm" required>
      <select id="edit_kategori_id" name="kategori_id" class="w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm" required>
        <option value="">-- Pilih Kategori --</option>
        @foreach($kategoris as $kategori)
          <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
        @endforeach
      </select>
      <input type="text" id="edit_merk" name="merk" placeholder="Merk (opsional)" class="w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm">
      <input type="number" id="edit_stok" name="stok" min="0" placeholder="Stok" class="w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm" required>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-sm rounded-lg border dark:border-slate-700 dark:text-slate-300">Batal</button>
        <button type="submit" class="px-4 py-2 text-sm rounded-lg bg-blue-600 text-white">Update</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL DETAIL -->
<div id="viewModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-md p-5 xs:p-6">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-semibold text-slate-800 dark:text-white">Detail Barang</h3>
      <button type="button" onclick="closeViewModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-white text-xl leading-none">&times;</button>
    </div>
    <div class="space-y-2 text-sm">
      <div class="flex justify-between"><span class="text-slate-400">Kode</span><span id="view_kode" class="text-slate-700 dark:text-slate-200 font-medium"></span></div>
      <div class="flex justify-between"><span class="text-slate-400">Nama Barang</span><span id="view_nama" class="text-slate-700 dark:text-slate-200 font-medium"></span></div>
      <div class="flex justify-between"><span class="text-slate-400">Kategori</span><span id="view_kategori" class="text-slate-700 dark:text-slate-200 font-medium"></span></div>
      <div class="flex justify-between"><span class="text-slate-400">Merk</span><span id="view_merk" class="text-slate-700 dark:text-slate-200 font-medium"></span></div>
      <div class="flex justify-between"><span class="text-slate-400">Satuan</span><span id="view_satuan" class="text-slate-700 dark:text-slate-200 font-medium"></span></div>
      <div class="flex justify-between"><span class="text-slate-400">Stok</span><span id="view_stok" class="text-slate-700 dark:text-slate-200 font-medium"></span></div>
    </div>
    <div class="flex justify-end pt-4">
      <button type="button" onclick="closeViewModal()" class="px-4 py-2 text-sm rounded-lg border dark:border-slate-700 dark:text-slate-300">Tutup</button>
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
  applyDarkMode(document.documentElement.classList.contains('dark'));

  // Modal: Tambah Barang
  function openAddModal(){ document.getElementById('addModal').classList.remove('hidden'); }
  function closeAddModal(){ document.getElementById('addModal').classList.add('hidden'); }

  // Modal: Tambah Kategori
  function openAddKategoriModal(){ document.getElementById('addKategoriModal').classList.remove('hidden'); }
  function closeAddKategoriModal(){ document.getElementById('addKategoriModal').classList.add('hidden'); }

  // Modal: Edit Barang
  function openEditModal(el){
    document.getElementById('edit_kode_barang').value = el.dataset.kode;
    document.getElementById('edit_nama_barang').value = el.dataset.nama;
    document.getElementById('edit_kategori_id').value = el.dataset.kategoriId;
    document.getElementById('edit_merk').value = el.dataset.merk;
    document.getElementById('edit_stok').value = el.dataset.stok ?? 0;
    document.getElementById('editForm').action = '/data-barang/' + el.dataset.id;
    document.getElementById('editModal').classList.remove('hidden');
  }
  function closeEditModal(){ document.getElementById('editModal').classList.add('hidden'); }

  // Modal: Detail Barang
  function openViewModal(el){
    document.getElementById('view_kode').textContent = el.dataset.kode;
    document.getElementById('view_nama').textContent = el.dataset.nama;
    document.getElementById('view_kategori').textContent = el.dataset.kategori;
    document.getElementById('view_merk').textContent = el.dataset.merk;
    document.getElementById('view_satuan').textContent = el.dataset.satuan;
    document.getElementById('view_stok').textContent = el.dataset.stok;
    document.getElementById('viewModal').classList.remove('hidden');
  }
  document.querySelectorAll('.btn-hapus-barang').forEach(btn => {
    btn.addEventListener('click', function () {
      const id = this.dataset.id;
      const nama = this.dataset.nama;

      Swal.fire({
        title: 'Yakin ingin menghapus barang ini?',
        html: `Barang <b>"${nama}"</b> beserta seluruh riwayat terkait (barang masuk, penggunaan, dan stock opname) akan dihapus secara permanen dan tidak dapat dikembalikan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById('form-hapus-' + id).submit();
        }
      });
    });
  });

  function openEditKategoriModal(el) {
    document.getElementById('edit_nama_kategori').value = el.dataset.nama;
    document.getElementById('editKategoriForm').action = '/data-kategori/' + el.dataset.id;
    document.getElementById('editKategoriModal').classList.remove('hidden');
    document.getElementById('edit_nama_kategori').focus();
  }

  function closeEditKategoriModal() {
    document.getElementById('editKategoriModal').classList.add('hidden');
  }

  function closeViewModal(){ document.getElementById('viewModal').classList.add('hidden'); }

  (function () {
    const bulkBar = document.getElementById('bulkActionBar');
    const selectedCountEl = document.getElementById('selectedCount');
    const btnBulkDelete = document.getElementById('btnBulkDelete');
    const bulkForm = document.getElementById('bulkDeleteForm');
    const selectAllDesktop = document.getElementById('selectAllDesktop');
    const selectAllMobile = document.getElementById('selectAllMobile');

    function getCheckedIds() {
      const ids = new Set();
      document.querySelectorAll('.bulk-checkbox:checked').forEach((cb) => ids.add(cb.value));
      return Array.from(ids);
    }

    function syncUI() {
      const checkedIds = getCheckedIds();
      const count = checkedIds.length;

      if (selectedCountEl) selectedCountEl.textContent = count;
      if (bulkBar) {
        bulkBar.classList.toggle('hidden', count === 0);
        bulkBar.classList.toggle('flex', count > 0);
      }

      const allBoxes = Array.from(document.querySelectorAll('.bulk-checkbox'));
      const allChecked = allBoxes.length > 0 && allBoxes.every((cb) => cb.checked);

      [selectAllDesktop, selectAllMobile].forEach((master) => {
        if (master) master.checked = allChecked;
      });
    }

    function toggleAll(checked) {
      document.querySelectorAll('.bulk-checkbox').forEach((cb) => {
        cb.checked = checked;
      });
      syncUI();
    }

    if (selectAllDesktop) {
      selectAllDesktop.addEventListener('change', () => toggleAll(selectAllDesktop.checked));
    }
    if (selectAllMobile) {
      selectAllMobile.addEventListener('change', () => toggleAll(selectAllMobile.checked));
    }

    document.querySelectorAll('.bulk-checkbox').forEach((cb) => {
      cb.addEventListener('change', () => {
        document.querySelectorAll(`.bulk-checkbox[value="${cb.value}"]`).forEach((peer) => {
          peer.checked = cb.checked;
        });
        syncUI();
      });
    });

    if (btnBulkDelete && bulkForm) {
      btnBulkDelete.addEventListener('click', function () {
        const ids = getCheckedIds();
        if (ids.length === 0) return;

        Swal.fire({
          title: `Hapus ${ids.length} barang terpilih?`,
          html: `Sebanyak <b>${ids.length} barang</b> beserta seluruh riwayat terkait (barang masuk, penggunaan, dan stock opname) akan dihapus secara permanen dan tidak dapat dikembalikan.`,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#dc2626',
          cancelButtonColor: '#64748b',
          confirmButtonText: 'Ya, hapus semua',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            bulkForm.querySelectorAll('input[name="ids[]"]').forEach((el) => el.remove());
            ids.forEach((id) => {
              const input = document.createElement('input');
              input.type = 'hidden';
              input.name = 'ids[]';
              input.value = id;
              bulkForm.appendChild(input);
            });
            bulkForm.submit();
          }
        });
      });
    }
  })();
</script>

</body>
</html>
