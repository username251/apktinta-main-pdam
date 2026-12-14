<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Barang Masuk - Inventory Tinta</title>
<link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    darkMode: 'class',
    theme: { extend: { screens: { 'xs': '375px' } } }
  }
  if (localStorage.getItem('darkMode') === '1') {
    document.documentElement.classList.add('dark');
  }
</script>
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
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

  /* Tom Select (dropdown pencarian barang) */
  .ts-control {
    background-color: #fff;
    border-color: #e2e8f0;
    border-radius: 0.5rem;
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
  }
  .ts-control input { font-size: 0.875rem; }
  .ts-dropdown { font-size: 0.875rem; border-radius: 0.5rem; overflow: hidden; }
  .dark .ts-control {
    background-color: #1e293b;
    border-color: #334155;
    color: #e2e8f0;
  }
  .dark .ts-control input { color: #e2e8f0; }
  .dark .ts-control input::placeholder { color: #64748b; }
  .dark .ts-dropdown {
    background-color: #1e293b;
    border-color: #334155;
    color: #e2e8f0;
  }
  .dark .ts-dropdown .option { color: #e2e8f0; }
  .dark .ts-dropdown .option.active,
  .dark .ts-dropdown .option:hover { background-color: #334155; }
  .dark .ts-dropdown .no-results { color: #64748b; }
</style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 transition-colors">

<div class="flex min-h-screen">

  @include('partials.sidebar', ['active' => 'Barang-Masuk'])

  <!-- MOBILE OVERLAY -->
  <div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden" onclick="closeMobileSidebar()"></div>

  <!-- MAIN -->
  <div id="mainWrap" class="ml-64 flex-1 flex flex-col min-h-screen">

    <!-- TOPBAR -->
    @include('partials.topbar', ['searchRoute' => 'Barang-Masuk', 'searchPlaceholder' => 'Cari barang, printer, divisi...'])


    <!-- MOBILE SEARCH ROW -->
    <div id="mobileSearchRow" class="hidden lg:hidden bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-2.5 xs:px-4 py-2.5">
      <div class="relative">
        <i class='bx bx-search text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 text-sm'></i>
        <input type="text" placeholder="Cari no. faktur atau nama barang..." class="w-full bg-slate-100 dark:bg-slate-800 dark:text-slate-200 rounded-lg pl-9 pr-3 py-2 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
    </div>

    <main class="flex-1 p-2.5 xs:p-4 sm:p-6">
      <!-- ============ BARANG MASUK ============ -->
      <section id="page-barangmasuk" class="page-content">

        @if(session('success'))
        <div class="mb-4 bg-green-50 dark:bg-green-500/10 border border-green-200 dark:border-green-500/20 text-green-700 dark:text-green-400 text-sm rounded-lg px-4 py-2.5">
          {{ session('success') }}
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
            <h1 class="text-lg xs:text-2xl font-bold text-slate-800 dark:text-white">Barang Masuk</h1>
            <p class="text-slate-500 dark:text-slate-400 text-xs xs:text-sm mt-1">Catatan penerimaan tinta dan cartridge baru dari supplier.</p>
          </div>
          <div class="flex gap-2 shrink-0">
            <button onclick="openAddModal()" type="button" class="flex items-center gap-2 bg-blue-600 text-white rounded-lg px-3 xs:px-4 py-2 xs:py-2.5 text-xs xs:text-sm font-medium"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path d="M12 5v14M5 12h14"/></svg><span class="hidden xs:inline">Catat</span> Barang Masuk</button>
          </div>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5">
          <form method="GET" action="{{ route('Barang-Masuk') }}" class="flex items-center gap-3 mb-4 flex-wrap relative">
            <div class="relative flex-1 min-w-[200px]"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg><input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari no. faktur atau nama barang..." class="w-full bg-slate-50 dark:bg-slate-800 dark:text-slate-200 border border-slate-200 dark:border-slate-700 rounded-lg pl-9 pr-3 py-2 text-sm placeholder:text-slate-400"></div>

            <div class="relative">
              <button type="button" onclick="toggleDateFilter()" class="flex items-center gap-2 border border-slate-200 dark:border-slate-700 dark:bg-slate-800 rounded-lg px-3 py-2 text-sm text-slate-500 dark:text-slate-300"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                @if(request('dari_tanggal') || request('sampai_tanggal'))
                  {{ request('dari_tanggal') ?: '...' }} s/d {{ request('sampai_tanggal') ?: '...' }}
                @else
                  Semua Tanggal
                @endif
              </button>
              <div id="dateFilterPanel" class="hidden absolute right-0 mt-2 w-64 max-w-[calc(100vw-2rem)] bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl shadow-lg p-4 z-30 space-y-3">
                <div>
                  <label class="text-xs text-slate-400">Dari Tanggal</label>
                  <input type="date" name="dari_tanggal" value="{{ request('dari_tanggal') }}" class="w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-2 py-1.5 text-sm mt-1">
                </div>
                <div>
                  <label class="text-xs text-slate-400">Sampai Tanggal</label>
                  <input type="date" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}" class="w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-2 py-1.5 text-sm mt-1">
                </div>
                <div class="flex justify-between gap-2 pt-1">
                  <a href="{{ route('Barang-Masuk') }}" class="text-xs text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 self-center">Reset</a>
                  <button type="submit" class="bg-blue-600 text-white text-xs px-3 py-1.5 rounded-lg">Terapkan</button>
                </div>
              </div>
            </div>
          </form>

          <!-- ===== DESKTOP / TABLET: TABLE VIEW ===== -->
          <div class="hidden sm:block overflow-x-auto">
            <table class="w-full text-sm min-w-[500px]">
                <thead>
                    <tr class="text-left text-slate-400 text-xs border-b border-slate-100 dark:border-slate-800">
                        <th class="pb-3 font-medium">Tanggal</th>
                        <th class="pb-3 font-medium">Nama Barang</th>
                        <th class="pb-3 font-medium">Jumlah</th>
                        <th class="pb-3 font-medium">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">

                    @forelse($barangMasuks as $bm)

                        <tr>

                            <td class="py-3 text-slate-500 dark:text-slate-400">
                                {{ $bm->tanggal->translatedFormat('d M Y') }}
                            </td>

                            <td class="py-3 font-medium text-slate-700 dark:text-slate-200">
                                {{ $bm->barang->nama_barang ?? '-' }}
                            </td>

                            <td class="py-3 text-slate-700 dark:text-slate-300">
                                {{ $bm->jumlah }}
                                pcs
                            </td>

                            <td class="py-3">

                              <div class="flex gap-2 text-slate-400">

                                  <!-- DETAIL -->
                                  <svg
                                      xmlns="http://www.w3.org/2000/svg"
                                      viewBox="0 0 24 24"
                                      fill="none"
                                      stroke="currentColor"
                                      stroke-width="2"
                                      class="w-4 h-4 hover:text-blue-600 cursor-pointer"
                                      onclick="openViewModal(this)"
                                      title="Detail"

                                      data-tanggal="{{ $bm->tanggal->format('Y-m-d') }}"
                                      data-barang-nama="{{ $bm->barang->nama_barang ?? '-' }}"
                                      data-jumlah="{{ $bm->jumlah }}"
                                  >

                                      <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                      <circle cx="12" cy="12" r="3"/>

                                  </svg>


                                  <!-- EDIT -->
                                  <svg
                                      xmlns="http://www.w3.org/2000/svg"
                                      viewBox="0 0 24 24"
                                      fill="none"
                                      stroke="currentColor"
                                      stroke-width="2"
                                      class="w-4 h-4 hover:text-blue-600 cursor-pointer"
                                      onclick="openEditModal(this)"
                                      title="Edit"

                                      data-id="{{ $bm->id }}"
                                      data-tanggal="{{ $bm->tanggal->format('Y-m-d') }}"
                                      data-barang-id="{{ $bm->barang_id }}"
                                      data-jumlah="{{ $bm->jumlah }}">

                                      <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                      <path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>

                                  </svg>


                                  <!-- DELETE -->
                                  <form
                                      action="{{ route('barang-masuk.destroy', $bm->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus data barang masuk ini? Stok barang akan dikurangi kembali.')"
                                      class="inline">

                                      @csrf
                                      @method('DELETE')

                                      <button type="submit">

                                          <svg
                                              xmlns="http://www.w3.org/2000/svg"
                                              viewBox="0 0 24 24"
                                              fill="none"
                                              stroke="currentColor"
                                              stroke-width="2"
                                              class="w-4 h-4 hover:text-red-500 cursor-pointer"
                                              title="Hapus">

                                              <path d="M3 6h18"/>
                                              <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                              <path d="M21 6l-1 14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2L3 6"/>

                                          </svg>

                                      </button>

                                  </form>

                              </div>

                          </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="py-6 text-center text-slate-400">
                                Belum ada data barang masuk.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
          </div>

          <!-- ===== MOBILE: CARD VIEW ===== -->
          <div class="sm:hidden space-y-3">
            @forelse($barangMasuks as $bm)
              <div class="border border-slate-200 dark:border-slate-800 rounded-xl p-3.5">
                <div class="flex items-start justify-between gap-3">
                  <div class="min-w-0">
                    <p class="font-medium text-slate-700 dark:text-slate-200 break-words">{{ $bm->barang->nama_barang ?? '-' }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $bm->tanggal->translatedFormat('d M Y') }}</p>
                  </div>
                  <span class="shrink-0 text-sm font-medium text-slate-700 dark:text-slate-300">{{ $bm->jumlah }} {{ $bm->barang->satuan ?? '' }}</span>
                </div>

                <div class="flex gap-4 text-slate-400 mt-3 pt-3 border-t border-slate-100 dark:border-slate-800">

                  <!-- DETAIL -->
                  <button type="button" class="flex items-center gap-1.5 text-xs hover:text-blue-600"
                    onclick="openViewModal(this)"
                    data-tanggal="{{ $bm->tanggal->format('Y-m-d') }}"
                    data-barang-nama="{{ $bm->barang->nama_barang ?? '-' }}"
                    data-jumlah="{{ $bm->jumlah }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    Detail
                  </button>

                  <!-- EDIT -->
                  <button type="button" class="flex items-center gap-1.5 text-xs hover:text-blue-600"
                    onclick="openEditModal(this)"
                    data-id="{{ $bm->id }}"
                    data-tanggal="{{ $bm->tanggal->format('Y-m-d') }}"
                    data-barang-id="{{ $bm->barang_id }}"
                    data-jumlah="{{ $bm->jumlah }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edit
                  </button>

                  <!-- DELETE -->
                  <form action="{{ route('barang-masuk.destroy', $bm->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data barang masuk ini? Stok barang akan dikurangi kembali.')" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="flex items-center gap-1.5 text-xs hover:text-red-500">
                      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M21 6l-1 14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2L3 6"/></svg>
                      Hapus
                    </button>
                  </form>

                </div>
              </div>
            @empty
              <p class="py-6 text-center text-slate-400 text-sm">Belum ada data barang masuk.</p>
            @endforelse
          </div>

          <div class="flex items-center justify-between mt-4 text-sm text-slate-500 dark:text-slate-400 flex-wrap gap-3">
            <span>Menampilkan {{ $barangMasuks->firstItem() ?? 0 }} - {{ $barangMasuks->lastItem() ?? 0 }} dari {{ $barangMasuks->total() }} data</span>
            <div class="flex gap-1">
              <a href="{{ $barangMasuks->onFirstPage() ? '#' : $barangMasuks->previousPageUrl() }}" class="w-8 h-8 rounded-lg border border-slate-200 dark:border-slate-700 flex items-center justify-center hover:bg-slate-50 dark:hover:bg-slate-800 {{ $barangMasuks->onFirstPage() ? 'opacity-50 pointer-events-none' : '' }}">‹</a>
              @for($page = 1; $page <= $barangMasuks->lastPage(); $page++)
                <a href="{{ $barangMasuks->url($page) }}" class="w-8 h-8 rounded-lg flex items-center justify-center {{ $page == $barangMasuks->currentPage() ? 'bg-blue-600 text-white' : 'border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800' }}">{{ $page }}</a>
              @endfor
              <a href="{{ $barangMasuks->hasMorePages() ? $barangMasuks->nextPageUrl() : '#' }}" class="w-8 h-8 rounded-lg border border-slate-200 dark:border-slate-700 flex items-center justify-center hover:bg-slate-50 dark:hover:bg-slate-800 {{ !$barangMasuks->hasMorePages() ? 'opacity-50 pointer-events-none' : '' }}">›</a>
            </div>
          </div>
        </div>
      </section>
    </main>

  </div>

</div>


<!-- MODAL TAMBAH (MULTI ITEM) -->
  <div id="addModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
      <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-lg p-5 xs:p-6 max-h-[90vh] overflow-y-auto">

          <div class="flex items-center justify-between mb-4">
              <h3 class="font-semibold text-slate-800 dark:text-white">
                  Catat Barang Masuk
              </h3>

              <button
                  type="button"
                  onclick="closeAddModal()"
                  class="text-slate-400 hover:text-slate-600 dark:hover:text-white text-xl leading-none">
                  &times;
              </button>
          </div>

          <form
              action="{{ route('barang-masuk.store') }}"
              method="POST"
              class="space-y-3"
              onsubmit="this.querySelector('button[type=submit]').disabled = true">

              @csrf

              <!-- Tanggal (berlaku untuk semua baris barang) -->
              <div>
                  <label class="block text-sm text-slate-600 dark:text-slate-300 mb-1">
                      Tanggal
                  </label>

                  <input
                      type="date"
                      name="tanggal"
                      value="{{ date('Y-m-d') }}"
                      class="w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm"
                      required>
              </div>

              <!-- Daftar baris barang -->
              <div>
                  <label class="block text-sm text-slate-600 dark:text-slate-300 mb-1">
                      Barang
                  </label>

                  <div id="itemRows" class="space-y-2">
                      <div class="item-row flex gap-2 items-start">
                          <select
                              name="barang_id[]"
                              class="barang-select flex-1 min-w-0 border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm"
                              required>

                              <option value="">-- Pilih Barang --</option>

                              @foreach($barangs as $barang)
                                  <option value="{{ $barang->id }}">
                                      {{ $barang->kode_barang }} - {{ $barang->nama_barang }}
                                  </option>
                              @endforeach

                          </select>

                          <input
                              type="number"
                              name="jumlah[]"
                              placeholder="Jumlah"
                              min="1"
                              class="w-20 xs:w-24 shrink-0 border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm"
                              required>

                          <button
                              type="button"
                              onclick="removeItemRow(this)"
                              class="text-slate-400 hover:text-red-500 px-2 py-2 shrink-0"
                              title="Hapus baris ini">
                              <i class='bx bx-trash text-lg'></i>
                          </button>
                      </div>
                  </div>

                  <!-- Template baris (mentah, tidak pernah ikut ter-render / ter-inisialisasi Tom Select) -->
                  <template id="itemRowTemplate">
                      <div class="item-row flex gap-2 items-start">
                          <select
                              name="barang_id[]"
                              class="barang-select flex-1 min-w-0 border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm"
                              required>

                              <option value="">-- Pilih Barang --</option>

                              @foreach($barangs as $barang)
                                  <option value="{{ $barang->id }}">
                                      {{ $barang->kode_barang }} - {{ $barang->nama_barang }}
                                  </option>
                              @endforeach

                          </select>

                          <input
                              type="number"
                              name="jumlah[]"
                              placeholder="Jumlah"
                              min="1"
                              class="w-20 xs:w-24 shrink-0 border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm"
                              required>

                          <button
                              type="button"
                              onclick="removeItemRow(this)"
                              class="text-slate-400 hover:text-red-500 px-2 py-2 shrink-0"
                              title="Hapus baris ini">
                              <i class='bx bx-trash text-lg'></i>
                          </button>
                      </div>
                  </template>

                  <button
                      type="button"
                      onclick="addItemRow()"
                      class="mt-2 text-sm text-blue-600 hover:underline flex items-center gap-1">
                      <i class='bx bx-plus'></i> Tambah Barang Lain
                  </button>
              </div>

              <div class="flex justify-end gap-2 pt-2">

                  <button
                      type="button"
                      onclick="closeAddModal()"
                      class="px-4 py-2 text-sm rounded-lg border dark:border-slate-700 dark:text-slate-300">
                      Batal
                  </button>

                  <button
                      type="submit"
                      class="px-4 py-2 text-sm rounded-lg bg-blue-600 text-white">
                      Simpan
                  </button>

              </div>

          </form>
      </div>
  </div>

  <!-- MODAL EDIT (tetap 1 barang per baris data) -->
  <div id="editModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
      <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-md p-5 xs:p-6">

          <div class="flex items-center justify-between mb-4">
              <h3 class="font-semibold text-slate-800 dark:text-white">
                  Edit Barang Masuk
              </h3>

              <button
                  type="button"
                  onclick="closeEditModal()"
                  class="text-slate-400 hover:text-slate-600 dark:hover:text-white text-xl leading-none">
                  &times;
              </button>
          </div>

          <form id="editForm" method="POST" class="space-y-3">

              @csrf
              @method('PUT')

              <!-- Tanggal -->
              <div>
                  <label class="block text-sm text-slate-600 dark:text-slate-300 mb-1">
                      Tanggal
                  </label>

                  <input
                      type="date"
                      id="edit_tanggal"
                      name="tanggal"
                      class="w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm"
                      required>
              </div>

              <!-- Pilih Barang -->
              <div>
                  <label class="block text-sm text-slate-600 dark:text-slate-300 mb-1">
                      Pilih Barang
                  </label>

                  <select
                      id="edit_barang_id"
                      name="barang_id"
                      class="barang-select w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm"
                      required>

                      <option value="">-- Pilih Barang --</option>

                      @foreach($barangs as $barang)
                          <option value="{{ $barang->id }}">
                              {{ $barang->kode_barang }} - {{ $barang->nama_barang }}
                          </option>
                      @endforeach

                  </select>
              </div>

              <!-- Jumlah -->
              <div>
                  <label class="block text-sm text-slate-600 dark:text-slate-300 mb-1">
                      Jumlah
                  </label>

                  <input
                      type="number"
                      id="edit_jumlah"
                      name="jumlah"
                      placeholder="Masukkan jumlah"
                      min="1"
                      class="w-full border dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm"
                      required>
              </div>

              <div class="flex justify-end gap-2 pt-2">

                  <button
                      type="button"
                      onclick="closeEditModal()"
                      class="px-4 py-2 text-sm rounded-lg border dark:border-slate-700 dark:text-slate-300">
                      Batal
                  </button>

                  <button
                      type="submit"
                      class="px-4 py-2 text-sm rounded-lg bg-blue-600 text-white">
                      Update
                  </button>

              </div>

          </form>
      </div>
  </div>

<!-- MODAL DETAIL -->
<div id="viewModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-md p-5 xs:p-6">
    <div class="flex items-center justify-between mb-4">
      <h3 class="font-semibold text-slate-800 dark:text-white">Detail Barang Masuk</h3>
      <button type="button" onclick="closeViewModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-white text-xl leading-none">&times;</button>
    </div>
    <div class="space-y-2 text-sm">
      <div class="flex justify-between"><span class="text-slate-400">Tanggal</span><span id="view_tanggal" class="text-slate-700 dark:text-slate-200 font-medium"></span></div>
      <div class="flex justify-between"><span class="text-slate-400">Nama Barang</span><span id="view_barang" class="text-slate-700 dark:text-slate-200 font-medium"></span></div>
      <div class="flex justify-between"><span class="text-slate-400">Jumlah</span><span id="view_jumlah" class="text-slate-700 dark:text-slate-200 font-medium"></span></div>
    </div>
    <div class="flex justify-end pt-4">
      <button type="button" onclick="closeViewModal()" class="px-4 py-2 text-sm rounded-lg bg-blue-600 text-white">Tutup</button>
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
    if (!e.target.closest('#dateFilterPanel') && !e.target.closest('[onclick="toggleDateFilter()"]')) {
      document.getElementById('dateFilterPanel')?.classList.add('hidden');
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

  // Date filter panel
  function toggleDateFilter(){
    document.getElementById('dateFilterPanel').classList.toggle('hidden');
  }

  // Modal: Tambah (multi item)
  function openAddModal(){ document.getElementById('addModal').classList.remove('hidden'); }
  function closeAddModal(){
    document.getElementById('addModal').classList.add('hidden');
    resetAddModal();
  }

  // Tom Select (dropdown pencarian barang)
  function initTomSelect(selectEl) {
    if (!selectEl || selectEl.tomselect) return;
    new TomSelect(selectEl, {
      create: false,
      placeholder: 'Cari barang...',
      maxOptions: null,
      searchField: ['text']
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.barang-select').forEach(initTomSelect);
  });

  function resetAddModal() {
    const container = document.getElementById('itemRows');
    // sisakan 1 baris kosong, hapus sisanya
    while (container.children.length > 1) {
      const last = container.lastElementChild;
      const select = last.querySelector('.barang-select');
      if (select && select.tomselect) select.tomselect.destroy();
      container.removeChild(last);
    }
    const firstSelect = container.querySelector('.barang-select');
    if (firstSelect && firstSelect.tomselect) {
      firstSelect.tomselect.clear();
    }
    container.querySelectorAll('input[type=number]').forEach(el => el.value = '');
  }

  function addItemRow() {
    const template = document.getElementById('itemRowTemplate');
    const clone = template.content.cloneNode(true);
    const row = clone.querySelector('.item-row');
    document.getElementById('itemRows').appendChild(row);
    initTomSelect(row.querySelector('.barang-select'));
  }

  function removeItemRow(btn) {
    const container = document.getElementById('itemRows');
    if (container.children.length > 1) {
      const row = btn.closest('.item-row');
      const select = row.querySelector('.barang-select');
      if (select && select.tomselect) select.tomselect.destroy();
      row.remove();
    }
  }

  // Modal: Edit
  function openEditModal(el) {
      document.getElementById('edit_tanggal').value = el.dataset.tanggal;
      const editSelect = document.getElementById('edit_barang_id');
      if (editSelect.tomselect) {
        editSelect.tomselect.setValue(el.dataset.barangId);
      } else {
        editSelect.value = el.dataset.barangId;
      }
      document.getElementById('edit_jumlah').value = el.dataset.jumlah;
      document.getElementById('editForm').action = '/barang-masuk/' + el.dataset.id;
      document.getElementById('editModal').classList.remove('hidden');
  }
  function closeEditModal() {
      document.getElementById('editModal').classList.add('hidden');}

  // Modal: Detail (murni tampilan)
  function openViewModal(el){
    document.getElementById('view_tanggal').textContent = el.dataset.tanggal;
    document.getElementById('view_barang').textContent = el.dataset.barangNama;
    document.getElementById('view_jumlah').textContent = el.dataset.jumlah;
    document.getElementById('viewModal').classList.remove('hidden');
  }
  function closeViewModal(){ document.getElementById('viewModal').classList.add('hidden'); }
</script>

</body>
</html>
