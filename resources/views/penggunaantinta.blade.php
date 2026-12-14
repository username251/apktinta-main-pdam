<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Penggunaan Tinta - Inventory Tinta</title>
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

  #sidebar { transition: width .25s ease, transform .25s ease; }
  #sidebar.collapsed { width: 5rem; }
  #sidebar.collapsed .sidebar-label,
  #sidebar.collapsed .sidebar-brand-text { display: none; }
  #sidebar.collapsed .nav-item { justify-content: center; }
  #mainWrap { transition: margin-left .25s ease; max-width: 100vw; }

  @media (max-width: 1023px) {
    #sidebar { transform: translateX(-100%); position: fixed; width: 16rem !important; }
    #sidebar.mobile-open { transform: translateX(0); }
    #sidebar.collapsed .sidebar-label,
    #sidebar.collapsed .sidebar-brand-text { display: block; }
    #sidebar.collapsed { width: 16rem !important; }
    #mainWrap { margin-left: 0 !important; }
  }

  #overlay { transition: opacity .2s ease; }

  /* Opsi barang yang stoknya habis */
  select option:disabled { color: #9ca3af; font-style: italic; }
</style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 transition-colors">

<div class="flex min-h-screen">

  <div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden" onclick="closeMobileSidebar()"></div>

  @include('partials.sidebar', ['active' => 'Penggunaan-Tinta'])

  <div id="mainWrap" class="ml-64 flex-1 flex flex-col min-h-screen min-w-0">

    <!-- TOPBAR -->
    @include('partials.topbar')


    <main class="flex-1 p-2.5 xs:p-4 sm:p-6 min-w-0">
      <!-- ============ PENGGUNAAN TINTA ============ -->
      <section id="page-penggunaan" class="page-content active">

        @if (session('success'))
          <div class="mb-4 bg-green-50 dark:bg-green-500/10 border border-green-200 dark:border-green-500/30 text-green-700 dark:text-green-400 text-sm px-4 py-3 rounded-lg">
            {{ session('success') }}
          </div>
        @endif

        {{-- ===== PESAN ERROR (ditampilkan di luar modal, bukan di dalamnya) ===== --}}
        @if ($errors->any())
          <div class="mb-4 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/30 text-red-700 dark:text-red-400 text-sm px-4 py-3 rounded-lg">
            <div class="flex items-start gap-2">
              <i class='bx bx-error-circle text-base mt-0.5'></i>
              <div class="space-y-1">
                @foreach ($errors->all() as $error)
                  <p>{{ $error }}</p>
                @endforeach
              </div>
            </div>
          </div>
        @endif
        {{-- ===== /PESAN ERROR ===== --}}

        <div class="mb-4 xs:mb-6">
          <h2 class="text-lg xs:text-xl font-bold text-slate-800 dark:text-white">Penggunaan Tinta</h2>
          <p class="text-slate-500 dark:text-slate-400 text-xs xs:text-sm mt-1">Riwayat pemakaian tinta per divisi.</p>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl overflow-hidden transition-colors">
          <div class="flex items-center justify-between px-3 xs:px-5 py-3 xs:py-4 border-b border-slate-100 dark:border-slate-800 flex-wrap gap-2 xs:gap-3">
            <h3 class="font-semibold text-sm xs:text-base text-slate-800 dark:text-white">Penggunaan Tinta</h3>

            <div class="flex items-center gap-1.5 xs:gap-2.5 flex-wrap">

              <!-- ===== FORM SEARCH + FILTER (GET, menyatu, dikirim ke server) ===== -->
              <form method="GET" action="{{ url()->current() }}" id="filterForm" class="flex items-center gap-1.5 xs:gap-2.5 flex-wrap">

                <div class="hidden xs:flex items-center gap-2 bg-slate-100 dark:bg-slate-800 rounded-lg px-3 py-2 text-sm text-slate-500">
                  <i class='bx bx-search'></i>
                  <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari divisi / printer..."
                    class="bg-transparent outline-none text-sm w-28 sm:w-40 placeholder:text-slate-400 text-slate-700 dark:text-slate-200">
                </div>

                <button type="button" onclick="document.getElementById('modalFilter').classList.remove('hidden')"
                  class="flex items-center gap-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg px-2.5 xs:px-3.5 py-1.5 xs:py-2 text-xs xs:text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                  <i class='bx bx-filter-alt'></i> <span class="hidden xs:inline">Filter</span>
                  @if(request()->filled('divisi_id') || request()->filled('printer_id') || request()->filled('tanggal_dari') || request()->filled('tanggal_sampai'))
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                  @endif
                </button>
              </form>
              <!-- ===== /FORM SEARCH ===== -->

              <!-- ===== MODAL FILTER (dipusatkan, jadi tidak kepotong di layar kecil) ===== -->
              <div id="modalFilter" class="hidden fixed inset-0 bg-black/50 z-40 flex items-center justify-center p-4">
                <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-sm p-5 border border-slate-200 dark:border-slate-800">
                  <h3 class="font-semibold text-slate-800 dark:text-white mb-4">Filter Penggunaan Tinta</h3>

                  <form method="GET" action="{{ url()->current() }}" class="space-y-3">
                    <div>
                      <label class="text-xs text-slate-500 dark:text-slate-400">Divisi</label>
                      <select name="divisi_id" class="w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-200 px-3 py-2 text-sm">
                        <option value="">Semua Divisi</option>
                        @foreach ($divisi as $d)
                          <option value="{{ $d->id }}" {{ request('divisi_id') == $d->id ? 'selected' : '' }}>{{ $d->nama_divisi }}</option>
                        @endforeach
                      </select>
                    </div>

                    <div>
                      <label class="text-xs text-slate-500 dark:text-slate-400">Printer</label>
                      <select name="printer_id" class="w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-200 px-3 py-2 text-sm">
                        <option value="">Semua Printer</option>
                        @foreach ($printer as $p)
                          <option value="{{ $p->id }}" {{ request('printer_id') == $p->id ? 'selected' : '' }}>{{ $p->nama_printer }}</option>
                        @endforeach
                      </select>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                      <div>
                        <label class="text-xs text-slate-500 dark:text-slate-400">Dari</label>
                        <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                          class="w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-transparent dark:text-slate-200 px-2 py-2 text-sm">
                      </div>
                      <div>
                        <label class="text-xs text-slate-500 dark:text-slate-400">Sampai</label>
                        <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                          class="w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-transparent dark:text-slate-200 px-2 py-2 text-sm">
                      </div>
                    </div>

                    <!-- kalau ada kata kunci pencarian yang sedang aktif, ikut dibawa supaya tidak hilang -->
                    <input type="hidden" name="search" value="{{ request('search') }}">

                    <div class="flex justify-between gap-2 pt-2">
                      <a href="{{ url()->current() }}"
                        class="px-3.5 py-2 text-sm rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800">
                        Reset
                      </a>
                      <div class="flex gap-2">
                        <button type="button" onclick="document.getElementById('modalFilter').classList.add('hidden')"
                          class="px-3.5 py-2 text-sm rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300">
                          Batal
                        </button>
                        <button type="submit" class="px-3.5 py-2 text-sm rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                          Terapkan
                        </button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
              <!-- ===== /MODAL FILTER ===== -->

              <button type="button" onclick="resetFormCatat(); document.getElementById('modalCatat').classList.remove('hidden')"
                class="flex items-center gap-1.5 bg-blue-600 text-white rounded-lg px-2.5 xs:px-3.5 py-1.5 xs:py-2 text-xs xs:text-sm hover:bg-blue-700 transition shadow-sm shadow-blue-900/20">
                <i class='bx bx-plus'></i> <span class="hidden xs:inline">Catat Penggunaan</span>
              </button>
            </div>
          </div>

          <!-- DESKTOP/TABLET TABLE (md and up) -->
          <div class="hidden md:block overflow-x-auto">
          <table class="w-full text-sm min-w-[820px]">
            <thead><tr>
              <th class="text-left px-5 py-3 bg-slate-50 dark:bg-slate-800/60 text-slate-400 font-semibold text-[11px] uppercase tracking-wider">Tanggal</th>
              <th class="text-left px-5 py-3 bg-slate-50 dark:bg-slate-800/60 text-slate-400 font-semibold text-[11px] uppercase tracking-wider">Divisi / Sub Divisi</th>
              <th class="text-left px-5 py-3 bg-slate-50 dark:bg-slate-800/60 text-slate-400 font-semibold text-[11px] uppercase tracking-wider">Jenis Tinta</th>
              <th class="text-left px-5 py-3 bg-slate-50 dark:bg-slate-800/60 text-slate-400 font-semibold text-[11px] uppercase tracking-wider">Jumlah Terpakai</th>
              <th class="text-left px-5 py-3 bg-slate-50 dark:bg-slate-800/60 text-slate-400 font-semibold text-[11px] uppercase tracking-wider">Printer</th>
              <th class="text-left px-5 py-3 bg-slate-50 dark:bg-slate-800/60 text-slate-400 font-semibold text-[11px] uppercase tracking-wider">Digunakan Oleh</th>
              <th class="text-left px-5 py-3 bg-slate-50 dark:bg-slate-800/60 text-slate-400 font-semibold text-[11px] uppercase tracking-wider">Aksi</th>
            </tr></thead>
            <tbody>
            @forelse ($penggunaan as $item)
            <tr class="hover:bg-slate-50/80 dark:hover:bg-white/5">
              <td class="px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300">{{ $item->tanggal->translatedFormat('d M Y') }}</td>
              <td class="px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300">{{ $item->subDivisi->nama_sub_divisi ?? ($item->divisi->nama_divisi ?? '-') }}</td>
              <td class="px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300">{{ $item->barang->nama_barang ?? '-' }}</td>
              <td class="px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300">{{ rtrim(rtrim(number_format($item->jumlah, 2, ',', '.'), '0'), ',') }} pcs</td>
              <td class="px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300">{{ $item->printer->nama_printer ?? '-' }}</td>
              <td class="px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300">{{ $item->pemakai ?? '-' }}</td>
              <td class="px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300">
               <div class="flex items-center gap-2 text-slate-400">
                <svg onclick='bukaModalView(@json($item))' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 hover:text-blue-600 dark:hover:text-blue-400 cursor-pointer" title="Lihat"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg onclick='bukaModalEdit(@json($item))' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 hover:text-blue-600 dark:hover:text-blue-400 cursor-pointer" title="Edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                <span onclick="document.getElementById('formHapus-{{ $item->id }}').submit()" class="cursor-pointer">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 hover:text-red-500" title="Hapus"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0-1 14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2L4 6"/></svg>
                </span>
                <form id="formHapus-{{ $item->id }}" action="{{ route('penggunaan-tinta.destroy', $item->id) }}" method="POST" class="hidden" onsubmit="return confirm('Yakin ingin menghapus data ini? Stok barang akan dikembalikan.')">
                  @csrf
                  @method('DELETE')
                </form>
              </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="7" class="px-5 py-8 text-center text-slate-400 border-t border-slate-100 dark:border-slate-800">Belum ada data penggunaan tinta.</td>
            </tr>
            @endforelse
            </tbody>
          </table>
          </div>

          <!-- MOBILE CARD LIST (below md) -->
          <div class="md:hidden divide-y divide-slate-100 dark:divide-slate-800">
            @forelse ($penggunaan as $item)
            <div class="px-3.5 xs:px-5 py-3.5">
              <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                  <p class="font-medium text-slate-700 dark:text-slate-200">{{ $item->tanggal->translatedFormat('d M Y') }}</p>
                  <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 truncate">{{ $item->subDivisi->nama_sub_divisi ?? ($item->divisi->nama_divisi ?? '-') }} · {{ $item->barang->nama_barang ?? '-' }}</p>
                </div>
                <div class="flex items-center gap-2 text-slate-400 shrink-0">
                  <svg onclick='bukaModalView(@json($item))' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 cursor-pointer" title="Lihat"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                  <svg onclick='bukaModalEdit(@json($item))' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 cursor-pointer" title="Edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                  <span onclick="document.getElementById('formHapus-{{ $item->id }}').submit()" class="cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4" title="Hapus"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0-1 14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2L4 6"/></svg>
                  </span>
                </div>
              </div>
              <div class="grid grid-cols-2 gap-x-3 gap-y-1.5 mt-2.5 text-xs">
                <p class="text-slate-400">Jumlah <span class="text-slate-600 dark:text-slate-300 block font-medium">{{ rtrim(rtrim(number_format($item->jumlah, 2, ',', '.'), '0'), ',') }} pcs</span></p>
                <p class="text-slate-400">Printer <span class="text-slate-600 dark:text-slate-300 block font-medium truncate">{{ $item->printer->nama_printer ?? '-' }}</span></p>
                <p class="text-slate-400 col-span-2">Digunakan oleh <span class="text-slate-600 dark:text-slate-300 font-medium">{{ $item->pemakai ?? '-' }}</span></p>
              </div>
            </div>
            @empty
            <p class="px-5 py-8 text-center text-slate-400 text-sm">Belum ada data penggunaan tinta.</p>
            @endforelse
          </div>

          <div class="flex items-center justify-between px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 text-sm text-slate-500 dark:text-slate-400 flex-wrap gap-2">
            <span>Menampilkan {{ $penggunaan->firstItem() ?? 0 }}–{{ $penggunaan->lastItem() ?? 0 }} dari {{ $penggunaan->total() }} catatan</span>
            <div class="flex items-center gap-1.5 overflow-x-auto">
              {{ $penggunaan->links() }}
            </div>
          </div>
        </div>
      </section>
    </main>

  </div>

</div>

<!-- ===================== MODAL CATAT (MULTI-BARIS) ===================== -->
<div id="modalCatat" class="hidden fixed inset-0 bg-black/50 z-40 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-3xl p-5 border border-slate-200 dark:border-slate-800 max-h-[90vh] overflow-y-auto">
    <h3 class="font-semibold text-slate-800 dark:text-white mb-1">Catat Penggunaan Tinta</h3>
    <p class="text-xs text-slate-400 mb-4">Satu divisi bisa memakai beberapa jenis tinta sekaligus. Tambah item kalau ada divisi lain.</p>

    <form action="{{ route('penggunaan-tinta.store') }}" method="POST" class="space-y-4" id="formCatat">
      @csrf

      <div>
        <label class="text-xs text-slate-500 dark:text-slate-400">Tanggal</label>
        <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
          class="w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-transparent dark:text-slate-200 px-3 py-2 text-sm">
      </div>

      <div id="rowsWrapper" class="space-y-4">
        <div class="rowItem border border-slate-200 dark:border-slate-700 rounded-lg p-3 relative space-y-3" data-index="0">
          <button type="button" onclick="hapusBaris(this)" class="hapusBarisBtn hidden absolute top-2 right-2 text-slate-400 hover:text-red-500">
            <i class='bx bx-x text-lg'></i>
          </button>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pr-6">
            <div>
              <label class="text-xs text-slate-500 dark:text-slate-400">Divisi</label>
              <select name="items[0][divisi_id]" required onchange="onDivisiChange(this)"
                class="divisiSelect w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-200 px-3 py-2 text-sm">
                <option value="">Pilih Divisi</option>
                @foreach ($divisi as $d)
                  <option value="{{ $d->id }}" {{ old('items.0.divisi_id') == $d->id ? 'selected' : '' }}>{{ $d->nama_divisi }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label class="text-xs text-slate-500 dark:text-slate-400">Sub Divisi <span class="text-slate-400">(opsional)</span></label>
              <select name="items[0][sub_divisi_id]" onchange="onSubDivisiChange(this)"
                class="subDivisiSelect w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-200 px-3 py-2 text-sm">
                <option value="">Pilih Sub Divisi</option>
                @isset($subDivisi)
                  @foreach ($subDivisi->where('divisi_id', old('items.0.divisi_id')) as $sd)
                    <option value="{{ $sd->id }}" {{ old('items.0.sub_divisi_id') == $sd->id ? 'selected' : '' }}>{{ $sd->nama_sub_divisi }}</option>
                  @endforeach
                @endisset
              </select>
            </div>
            <div>
              <label class="text-xs text-slate-500 dark:text-slate-400">Printer</label>
              <select name="items[0][printer_id]" required
                class="printerSelect w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-200 px-3 py-2 text-sm">
                <option value="">Pilih Printer</option>
                @foreach ($printer as $p)
                  <option value="{{ $p->id }}" {{ old('items.0.printer_id') == $p->id ? 'selected' : '' }}>{{ $p->nama_printer }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="border-t border-slate-100 dark:border-slate-800 pt-3">
            <p class="text-xs font-medium text-slate-500 dark:text-slate-400 mb-2">Tinta yang digunakan</p>

            <div class="tintaWrapper space-y-2" data-next-index="1">
              <div class="tintaRow flex items-start gap-2">
                <select name="items[0][tintas][0][barang_id]" required
                  class="flex-1 min-w-0 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-200 px-3 py-2 text-sm">
                  <option value="">Pilih Barang</option>
                  @foreach ($barang as $b)
                    <option value="{{ $b->id }}" {{ old('items.0.tintas.0.barang_id') == $b->id ? 'selected' : '' }} {{ $b->stok <= 0 ? 'disabled' : '' }}>
                      {{ $b->nama_barang }} (Stok: {{ $b->stok }}){{ $b->stok <= 0 ? ' - Habis' : '' }}
                    </option>
                  @endforeach
                </select>
                <input type="number" step="0.01" min="0.01" name="items[0][tintas][0][jumlah]" value="{{ old('items.0.tintas.0.jumlah') }}" required
                  placeholder="Jumlah"
                  class="w-24 shrink-0 rounded-lg border border-slate-200 dark:border-slate-700 bg-transparent dark:text-slate-200 px-3 py-2 text-sm">
                <button type="button" onclick="hapusTinta(this)" class="hapusTintaBtn hidden shrink-0 text-slate-400 hover:text-red-500 mt-2">
                  <i class='bx bx-x text-lg'></i>
                </button>
              </div>
            </div>

            <button type="button" onclick="tambahTinta(this)"
              class="flex items-center gap-1 text-blue-600 dark:text-blue-400 text-xs font-medium hover:text-blue-700 mt-2">
              <i class='bx bx-plus'></i> Tambah Tinta
            </button>
          </div>

          <div>
            <label class="text-xs text-slate-500 dark:text-slate-400">Digunakan Oleh <span class="text-slate-400">(opsional)</span></label>
            <input type="text" name="items[0][pemakai]" value="{{ old('items.0.pemakai') }}" placeholder="Nama pengguna (boleh dikosongkan)"
              class="w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-transparent dark:text-slate-200 px-3 py-2 text-sm">
          </div>
        </div>
      </div>

      <button type="button" onclick="tambahBaris()"
        class="flex items-center gap-1.5 text-blue-600 dark:text-blue-400 text-sm font-medium hover:text-blue-700">
        <i class='bx bx-plus'></i> Tambah Item Penggunaan (Divisi Lain)
      </button>

      <div class="flex justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="document.getElementById('modalCatat').classList.add('hidden')"
          class="px-3.5 py-2 text-sm rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300">
          Batal
        </button>
        <button type="submit" class="px-3.5 py-2 text-sm rounded-lg bg-blue-600 text-white hover:bg-blue-700">
          Simpan Semua
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ===================== MODAL VIEW (DETAIL) ===================== -->
<div id="modalView" class="hidden fixed inset-0 bg-black/50 z-40 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-md p-5 border border-slate-200 dark:border-slate-800">
    <h3 class="font-semibold text-slate-800 dark:text-white mb-4">Detail Penggunaan Tinta</h3>

    <div class="space-y-3 text-sm">
      <div class="flex justify-between gap-4">
        <span class="text-slate-400">Tanggal</span>
        <span id="view_tanggal" class="text-slate-700 dark:text-slate-200 font-medium text-right"></span>
      </div>
      <div class="flex justify-between gap-4">
        <span class="text-slate-400">Divisi</span>
        <span id="view_divisi" class="text-slate-700 dark:text-slate-200 font-medium text-right"></span>
      </div>
      <div class="flex justify-between gap-4">
        <span class="text-slate-400">Jenis Tinta</span>
        <span id="view_barang" class="text-slate-700 dark:text-slate-200 font-medium text-right"></span>
      </div>
      <div class="flex justify-between gap-4">
        <span class="text-slate-400">Jumlah Terpakai</span>
        <span id="view_jumlah" class="text-slate-700 dark:text-slate-200 font-medium text-right"></span>
      </div>
      <div class="flex justify-between gap-4">
        <span class="text-slate-400">Printer</span>
        <span id="view_printer" class="text-slate-700 dark:text-slate-200 font-medium text-right"></span>
      </div>
      <div class="flex justify-between gap-4">
        <span class="text-slate-400">Digunakan Oleh</span>
        <span id="view_pemakai" class="text-slate-700 dark:text-slate-200 font-medium text-right"></span>
      </div>
    </div>

    <div class="flex justify-end gap-2 pt-5">
      <button type="button" onclick="document.getElementById('modalView').classList.add('hidden')"
        class="px-3.5 py-2 text-sm rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300">
        Tutup
      </button>
    </div>
  </div>
</div>

<!-- ===================== MODAL EDIT ===================== -->
<div id="modalEdit" class="hidden fixed inset-0 bg-black/50 z-40 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-2xl p-5 border border-slate-200 dark:border-slate-800 max-h-[90vh] overflow-y-auto">
    <h3 class="font-semibold text-slate-800 dark:text-white mb-4">Edit Penggunaan Tinta</h3>

    <form id="formEdit" method="POST" class="space-y-3">
      @csrf
      @method('PUT')

      <div>
        <label class="text-xs text-slate-500 dark:text-slate-400">Tanggal</label>
        <input type="date" name="tanggal" id="edit_tanggal" required
          class="w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-transparent dark:text-slate-200 px-3 py-2 text-sm">
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div>
          <label class="text-xs text-slate-500 dark:text-slate-400">Divisi</label>
          <select name="divisi_id" id="edit_divisi_id" required onchange="onEditDivisiChange(this)"
            class="w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-200 px-3 py-2 text-sm">
            <option value="">Pilih Divisi</option>
            @foreach ($divisi as $d)
              <option value="{{ $d->id }}">{{ $d->nama_divisi }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="text-xs text-slate-500 dark:text-slate-400">Sub Divisi <span class="text-slate-400">(opsional)</span></label>
          <select name="sub_divisi_id" id="edit_sub_divisi_id" onchange="onEditSubDivisiChange(this)"
            class="w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-200 px-3 py-2 text-sm">
            <option value="">Pilih Sub Divisi</option>
          </select>
        </div>

        <div>
          <label class="text-xs text-slate-500 dark:text-slate-400">Printer</label>
          <select name="printer_id" id="edit_printer_id" required
            class="w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-200 px-3 py-2 text-sm">
            <option value="">Pilih Printer</option>
            @foreach ($printer as $p)
              <option value="{{ $p->id }}">{{ $p->nama_printer }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="border-t border-slate-100 dark:border-slate-800 pt-3">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400 mb-2">Tinta yang digunakan</p>
        <div class="flex items-start gap-2">
          <select name="barang_id" id="edit_barang_id" required
            class="flex-1 min-w-0 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-200 px-3 py-2 text-sm">
            <option value="">Pilih Barang</option>
            @foreach ($barang as $b)
              <option value="{{ $b->id }}" {{ $b->stok <= 0 ? 'disabled' : '' }}>
                {{ $b->nama_barang }} (Stok: {{ $b->stok }}){{ $b->stok <= 0 ? ' - Habis' : '' }}
              </option>
            @endforeach
          </select>
          <input type="number" step="0.01" min="0.01" name="jumlah" id="edit_jumlah" required placeholder="Jumlah"
            class="w-24 shrink-0 rounded-lg border border-slate-200 dark:border-slate-700 bg-transparent dark:text-slate-200 px-3 py-2 text-sm">
        </div>
      </div>

      <div>
        <label class="text-xs text-slate-500 dark:text-slate-400">Digunakan Oleh <span class="text-slate-400">(opsional)</span></label>
        <input type="text" name="pemakai" id="edit_pemakai" placeholder="Nama pengguna (boleh dikosongkan)"
          class="w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-transparent dark:text-slate-200 px-3 py-2 text-sm">
      </div>

      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')"
          class="px-3.5 py-2 text-sm rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300">
          Batal
        </button>
        <button type="submit" class="px-3.5 py-2 text-sm rounded-lg bg-blue-600 text-white hover:bg-blue-700">
          Simpan Perubahan
        </button>
      </div>
    </form>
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
  const savedDark = localStorage.getItem('darkMode') === '1' ||
    (localStorage.getItem('darkMode') === null && window.matchMedia('(prefers-color-scheme: dark)').matches);
  applyDarkMode(savedDark);

  // ==== View (detail) modal handler ====
  function formatTanggalView(tanggal) {
    const tgl = new Date(tanggal.split(' ')[0]);
    if (isNaN(tgl)) return tanggal;
    return tgl.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
  }

  function formatJumlahView(jumlah) {
    const angka = parseFloat(jumlah);
    if (isNaN(angka)) return jumlah;
    return angka.toLocaleString('id-ID', { maximumFractionDigits: 2 });
  }

  function bukaModalView(item) {
    document.getElementById('view_tanggal').textContent = formatTanggalView(item.tanggal);
    document.getElementById('view_divisi').textContent = item.divisi?.nama_divisi ?? '-';
    document.getElementById('view_barang').textContent = item.barang?.nama_barang ?? '-';
    document.getElementById('view_jumlah').textContent = formatJumlahView(item.jumlah) + ' pcs';
    document.getElementById('view_printer').textContent = item.printer?.nama_printer ?? '-';
    document.getElementById('view_pemakai').textContent = item.pemakai ?? '-';

    document.getElementById('modalView').classList.remove('hidden');
  }

  // ==== Edit modal handler ====
  function bukaModalEdit(item) {
    document.getElementById('edit_tanggal').value = item.tanggal.split(' ')[0]; // handle format date+time
    document.getElementById('edit_divisi_id').value = item.divisi_id;

    // Isi Sub Divisi sesuai Divisi item ini, lalu pilih yang sedang tersimpan
    const subSelect = document.getElementById('edit_sub_divisi_id');
    const subList = window.__subDivisiByDivisi[item.divisi_id] || [];
    subSelect.innerHTML = '<option value="">Pilih Sub Divisi</option>' + optionsFromList(subList);
    subSelect.value = item.sub_divisi_id ?? '';

    // Isi Printer: kalau item ini punya Sub Divisi, filter sesuai itu; kalau tidak, tampilkan semua
    const printerSelect = document.getElementById('edit_printer_id');
    const printerList = item.sub_divisi_id ? (window.__printerBySubDivisi[item.sub_divisi_id] || []) : null;
    printerSelect.innerHTML = '<option value="">Pilih Printer</option>' + (printerList ? optionsFromList(printerList) : window.__printerOptions);
    printerSelect.value = item.printer_id;

    // edit_barang_id sudah dirender server-side dengan opsi disabled untuk stok 0 (lihat Blade di atas).
    // Kalau item yang sedang diedit kebetulan barangnya sekarang stok 0, tetap kita set value-nya
    // supaya data lama tidak hilang, walaupun opsi itu disabled untuk dipilih ulang.
    document.getElementById('edit_barang_id').value = item.barang_id;
    document.getElementById('edit_jumlah').value = item.jumlah;
    document.getElementById('edit_pemakai').value = item.pemakai ?? '';

    const form = document.getElementById('formEdit');
    form.action = "{{ url('penggunaan-tinta') }}/" + item.id;

    document.getElementById('modalEdit').classList.remove('hidden');
  }

  function onEditDivisiChange(select) {
    const subSelect = document.getElementById('edit_sub_divisi_id');
    const printerSelect = document.getElementById('edit_printer_id');
    const list = window.__subDivisiByDivisi[select.value] || [];
    subSelect.innerHTML = '<option value="">Pilih Sub Divisi</option>' + optionsFromList(list);
    printerSelect.innerHTML = '<option value="">Pilih Printer</option>' + window.__printerOptions;
  }

  function onEditSubDivisiChange(select) {
    const printerSelect = document.getElementById('edit_printer_id');
    if (!select.value) {
      printerSelect.innerHTML = '<option value="">Pilih Printer</option>' + window.__printerOptions;
      return;
    }
    const list = window.__printerBySubDivisi[select.value] || [];
    printerSelect.innerHTML = '<option value="">Pilih Printer</option>' + optionsFromList(list);
  }

  // ==== Catat Penggunaan: multi-item (divisi) x multi-tinta handler ====
  window.__divisiOptions  = `@foreach ($divisi as $d)<option value="{{ $d->id }}">{{ $d->nama_divisi }}</option>@endforeach`;

  // Opsi barang dipakai ulang lewat JS (tambah baris / tambah tinta), jadi opsi stok 0
  // di-disable di sini juga supaya konsisten dengan yang dirender Blade.
  window.__barangOptions  = `@foreach ($barang as $b)<option value="{{ $b->id }}" {{ $b->stok <= 0 ? 'disabled' : '' }}>{{ $b->nama_barang }} (Stok: {{ $b->stok }}){{ $b->stok <= 0 ? ' - Habis' : '' }}</option>@endforeach`;
  window.__printerOptions = `@foreach ($printer as $p)<option value="{{ $p->id }}">{{ $p->nama_printer }}</option>@endforeach`;

  // Peta divisi_id -> daftar sub divisi, dipakai untuk mengisi dropdown Sub Divisi
  // secara dinamis sesuai Divisi yang dipilih. Aman walau $subDivisi belum ada/kosong.
  window.__subDivisiByDivisi = {
    @isset($subDivisi)
      @foreach ($subDivisi->groupBy('divisi_id') as $divisiId => $list)
        "{{ $divisiId }}": [
          @foreach ($list as $sd)
            { id: "{{ $sd->id }}", nama: @json($sd->nama_sub_divisi) },
          @endforeach
        ],
      @endforeach
    @endisset
  };

  // Peta sub_divisi_id -> daftar printer, dipakai untuk mengisi dropdown Printer
  // begitu Sub Divisi dipilih (printer secara fisik menempel ke satu sub divisi).
  window.__printerBySubDivisi = {
    @foreach ($printer->whereNotNull('sub_divisi_id')->groupBy('sub_divisi_id') as $subDivisiId => $list)
      "{{ $subDivisiId }}": [
        @foreach ($list as $p)
          { id: "{{ $p->id }}", nama: @json($p->nama_printer) },
        @endforeach
      ],
    @endforeach
  };

  function optionsFromList(list) {
    return list.map(o => `<option value="${o.id}">${o.nama}</option>`).join('');
  }

  let catatRowIndex = 1; // item pertama (index 0) sudah dirender langsung dari Blade

  function buatTintaHTML(itemIndex, tintaIndex) {
    return `
      <div class="tintaRow flex items-start gap-2">
        <select name="items[${itemIndex}][tintas][${tintaIndex}][barang_id]" required
          class="flex-1 min-w-0 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-200 px-3 py-2 text-sm">
          <option value="">Pilih Barang</option>
          ${window.__barangOptions}
        </select>
        <input type="number" step="0.01" min="0.01" name="items[${itemIndex}][tintas][${tintaIndex}][jumlah]" required
          placeholder="Jumlah"
          class="w-24 shrink-0 rounded-lg border border-slate-200 dark:border-slate-700 bg-transparent dark:text-slate-200 px-3 py-2 text-sm">
        <button type="button" onclick="hapusTinta(this)" class="hapusTintaBtn shrink-0 text-slate-400 hover:text-red-500 mt-2">
          <i class='bx bx-x text-lg'></i>
        </button>
      </div>`;
  }

  function buatBarisHTML(index) {
    return `
      <div class="rowItem border border-slate-200 dark:border-slate-700 rounded-lg p-3 relative space-y-3" data-index="${index}">
        <button type="button" onclick="hapusBaris(this)" class="hapusBarisBtn absolute top-2 right-2 text-slate-400 hover:text-red-500">
          <i class='bx bx-x text-lg'></i>
        </button>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pr-6">
          <div>
            <label class="text-xs text-slate-500 dark:text-slate-400">Divisi</label>
            <select name="items[${index}][divisi_id]" required onchange="onDivisiChange(this)"
              class="divisiSelect w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-200 px-3 py-2 text-sm">
              <option value="">Pilih Divisi</option>
              ${window.__divisiOptions}
            </select>
          </div>
          <div>
            <label class="text-xs text-slate-500 dark:text-slate-400">Sub Divisi <span class="text-slate-400">(opsional)</span></label>
            <select name="items[${index}][sub_divisi_id]" onchange="onSubDivisiChange(this)"
              class="subDivisiSelect w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-200 px-3 py-2 text-sm">
              <option value="">Pilih Sub Divisi</option>
            </select>
          </div>
          <div>
            <label class="text-xs text-slate-500 dark:text-slate-400">Printer</label>
            <select name="items[${index}][printer_id]" required
              class="printerSelect w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 dark:text-slate-200 px-3 py-2 text-sm">
              <option value="">Pilih Printer</option>
              ${window.__printerOptions}
            </select>
          </div>
        </div>

        <div class="border-t border-slate-100 dark:border-slate-800 pt-3">
          <p class="text-xs font-medium text-slate-500 dark:text-slate-400 mb-2">Tinta yang digunakan</p>
          <div class="tintaWrapper space-y-2" data-next-index="1">
            ${buatTintaHTML(index, 0)}
          </div>
          <button type="button" onclick="tambahTinta(this)"
            class="flex items-center gap-1 text-blue-600 dark:text-blue-400 text-xs font-medium hover:text-blue-700 mt-2">
            <i class='bx bx-plus'></i> Tambah Tinta
          </button>
        </div>

        <div>
          <label class="text-xs text-slate-500 dark:text-slate-400">Digunakan Oleh <span class="text-slate-400">(opsional)</span></label>
          <input type="text" name="items[${index}][pemakai]" placeholder="Nama pengguna (boleh dikosongkan)"
            class="w-full mt-1 rounded-lg border border-slate-200 dark:border-slate-700 bg-transparent dark:text-slate-200 px-3 py-2 text-sm">
        </div>
      </div>`;
  }

  function tambahBaris() {
    const wrapper = document.getElementById('rowsWrapper');
    wrapper.insertAdjacentHTML('beforeend', buatBarisHTML(catatRowIndex));
    catatRowIndex++;
    updateHapusButtons();
    updateHapusTintaButtonsAll();
  }

  function hapusBaris(btn) {
    const wrapper = document.getElementById('rowsWrapper');
    if (wrapper.querySelectorAll('.rowItem').length <= 1) return; // minimal 1 item
    btn.closest('.rowItem').remove();
    updateHapusButtons();
  }

  function updateHapusButtons() {
    const rows = document.querySelectorAll('#rowsWrapper .rowItem');
    rows.forEach(row => {
      row.querySelector('.hapusBarisBtn').classList.toggle('hidden', rows.length <= 1);
    });
  }

  // ---- Sub Divisi mengikuti Divisi yang dipilih ----
  function onDivisiChange(select) {
    const rowItem = select.closest('.rowItem');
    const subSelect = rowItem.querySelector('.subDivisiSelect');
    const printerSelect = rowItem.querySelector('.printerSelect');
    const list = window.__subDivisiByDivisi[select.value] || [];
    subSelect.innerHTML = '<option value="">Pilih Sub Divisi</option>' + optionsFromList(list);
    // Divisi berganti -> Sub Divisi ikut kosong -> Printer balik ke daftar lengkap
    printerSelect.innerHTML = '<option value="">Pilih Printer</option>' + window.__printerOptions;
  }

  // ---- Printer mengikuti Sub Divisi yang dipilih (printer menempel ke satu sub divisi) ----
  function onSubDivisiChange(select) {
    const rowItem = select.closest('.rowItem');
    const printerSelect = rowItem.querySelector('.printerSelect');
    if (!select.value) {
      // Sub Divisi dikosongkan lagi -> tampilkan semua printer
      printerSelect.innerHTML = '<option value="">Pilih Printer</option>' + window.__printerOptions;
      return;
    }
    const list = window.__printerBySubDivisi[select.value] || [];
    printerSelect.innerHTML = '<option value="">Pilih Printer</option>' + optionsFromList(list);
  }

  // ---- Tambah / hapus baris tinta di dalam satu item (divisi) ----
  function tambahTinta(btn) {
    const rowItem = btn.closest('.rowItem');
    const itemIndex = rowItem.dataset.index;
    const wrapper = rowItem.querySelector('.tintaWrapper');
    const tintaIndex = parseInt(wrapper.dataset.nextIndex, 10);
    wrapper.insertAdjacentHTML('beforeend', buatTintaHTML(itemIndex, tintaIndex));
    wrapper.dataset.nextIndex = tintaIndex + 1;
    updateHapusTintaButtons(wrapper);
  }

  function hapusTinta(btn) {
    const wrapper = btn.closest('.tintaWrapper');
    if (wrapper.querySelectorAll('.tintaRow').length <= 1) return; // minimal 1 tinta
    btn.closest('.tintaRow').remove();
    updateHapusTintaButtons(wrapper);
  }

  function updateHapusTintaButtons(wrapper) {
    const rows = wrapper.querySelectorAll('.tintaRow');
    rows.forEach(row => {
      row.querySelector('.hapusTintaBtn').classList.toggle('hidden', rows.length <= 1);
    });
  }

  function updateHapusTintaButtonsAll() {
    document.querySelectorAll('.tintaWrapper').forEach(updateHapusTintaButtons);
  }

  function resetFormCatat() {
    const form = document.getElementById('formCatat');
    form.reset();
    document.getElementById('rowsWrapper').innerHTML = buatBarisHTML(0);
    catatRowIndex = 1;
    updateHapusButtons();
    updateHapusTintaButtonsAll();
  }

  updateHapusButtons();
  updateHapusTintaButtonsAll();
</script>

</body>
</html>
