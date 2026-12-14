<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Divisi - Inventory Tinta</title>
<link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = { darkMode: 'class', theme: { extend: { screens: { 'xs': '375px' } } } }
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

  <!-- MOBILE OVERLAY -->
  <div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden" onclick="closeMobileSidebar()"></div>

  @include('partials.sidebar', ['active' => 'Divisi'])

  <!-- MAIN -->
  <div id="mainWrap" class="ml-64 flex-1 flex flex-col min-h-screen">

    <!-- TOPBAR -->
    <header class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-2.5 xs:px-4 sm:px-6 py-2.5 sm:py-3.5 flex items-center gap-1.5 xs:gap-3 sm:gap-4 sticky top-0 z-10 transition-colors">
      <button id="sidebarToggleBtn" class="text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-white transition p-1.5 -ml-1 rounded-lg hover:bg-slate-100 dark:hover:bg-white/5 shrink-0">
        <i class='bx bx-menu text-xl sm:text-2xl'></i>
      </button>

      <form action="{{ route('Divisi') }}" method="GET" class="relative w-40 xs:w-56 sm:w-72">
        <i class='bx bx-search text-slate-400 absolute left-3 xs:left-3.5 top-1/2 -translate-y-1/2 text-sm xs:text-base'></i>
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari divisi..." class="w-full bg-slate-100 dark:bg-slate-800 dark:text-slate-200 rounded-lg pl-8 xs:pl-10 pr-3 xs:pr-4 py-1.5 xs:py-2 text-xs xs:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </form>

      <div class="ml-auto flex items-center gap-3 sm:gap-4">
        <button class="relative text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-white transition shrink-0">
          <i class='bx bx-bell text-xl'></i>
          <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center font-semibold">3</span>
        </button>

        <!-- PROFILE DROPDOWN -->
        <div class="relative pl-1.5 xs:pl-2 sm:pl-4 sm:border-l border-slate-200 dark:border-slate-800 shrink-0">
          <button id="profileBtn" onclick="toggleProfileDropdown()" class="flex items-center gap-1.5 sm:gap-2.5">
            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-blue-600 text-white flex items-center justify-center text-[11px] sm:text-xs font-bold shrink-0">
              {{ strtoupper(substr(auth()->user()->nama, 0, 2)) }}
            </div>
            <div class="text-sm leading-tight hidden sm:block text-left">
              <div class="font-medium text-slate-700 dark:text-slate-200">{{ auth()->user()->nama }}</div>
              <div class="text-slate-400 text-xs">{{ auth()->user()->username }}</div>
            </div>
            <i class='bx bx-chevron-down text-slate-400 hidden sm:block'></i>
          </button>

          <div id="profileDropdown" class="hidden absolute right-0 mt-3 w-52 xs:w-56 max-w-[calc(100vw-1.25rem)] bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl shadow-lg overflow-hidden z-50">
            <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800">
              <div class="font-medium text-sm text-slate-700 dark:text-slate-200">Admin</div>
              <div class="text-xs text-slate-400">admin@inventorytinta.id</div>
            </div>

            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5 transition">
              <i class='bx bx-user-circle text-lg'></i> Profil Saya
            </a>
            <a href="{{ route('Pengaturan') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5 transition">
              <i class='bx bx-cog text-lg'></i> Pengaturan
            </a>

            <div class="flex items-center justify-between px-4 py-2.5 text-sm text-slate-600 dark:text-slate-300 border-t border-slate-100 dark:border-slate-800">
              <span class="flex items-center gap-3">
                <i class='bx bx-moon text-lg'></i> Mode Gelap
              </span>
              <button id="darkModeToggle" onclick="toggleDarkMode(event)" class="relative w-10 h-6 rounded-full bg-slate-300 dark:bg-blue-600 transition-colors shrink-0">
                <span id="darkModeKnob" class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform"></span>
              </button>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="border-t border-slate-100 dark:border-slate-800">
              @csrf
              <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 transition">
                <i class='bx bx-log-out text-lg'></i> Keluar
              </button>
            </form>
          </div>
        </div>
      </div>
    </header>

    <main class="flex-1 p-2.5 xs:p-4 sm:p-6">
      <div class="flex items-start justify-between mb-6 gap-3 flex-wrap">
        <div>
          <h1 class="text-lg xs:text-2xl font-bold text-slate-800 dark:text-white">Divisi</h1>
          <p class="text-slate-500 dark:text-slate-400 text-xs xs:text-sm mt-1">Daftar divisi dan tingkat penggunaan tinta di setiap unit kerja.</p>
        </div>
        <button type="button" onclick="bukaModalTambah()" class="bg-blue-600 hover:bg-blue-700 text-white text-xs xs:text-sm px-3 xs:px-4 py-2 xs:py-2.5 rounded-lg flex items-center gap-2 font-medium shadow-sm transition shrink-0">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path d="M12 5v14M5 12h14"/></svg>Tambah Divisi
        </button>
      </div>

      @if (session('success'))
        <div class="mb-4 px-4 py-3 rounded-lg bg-green-50 dark:bg-green-500/10 border border-green-200 dark:border-green-500/30 text-green-700 dark:text-green-400 text-sm">
          {{ session('success') }}
        </div>
      @endif
      @if (session('error'))
        <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/30 text-red-700 dark:text-red-400 text-sm">
          {{ session('error') }}
        </div>
      @endif
      @if ($errors->any())
        <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/30 text-red-700 dark:text-red-400 text-sm">
          <ul class="list-disc list-inside">
            @foreach ($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @php
        $palet = [
          ['bg' => 'bg-blue-100 dark:bg-blue-500/10', 'text' => 'text-blue-600 dark:text-blue-400'],
          ['bg' => 'bg-emerald-100 dark:bg-emerald-500/10', 'text' => 'text-emerald-600 dark:text-emerald-400'],
          ['bg' => 'bg-orange-100 dark:bg-orange-500/10', 'text' => 'text-orange-600 dark:text-orange-400'],
          ['bg' => 'bg-violet-100 dark:bg-violet-500/10', 'text' => 'text-violet-600 dark:text-violet-400'],
          ['bg' => 'bg-cyan-100 dark:bg-cyan-500/10', 'text' => 'text-cyan-600 dark:text-cyan-400'],
          ['bg' => 'bg-slate-100 dark:bg-slate-500/10', 'text' => 'text-slate-600 dark:text-slate-400'],
        ];
      @endphp

      <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse ($divisi as $index => $item)
          @php $warna = $palet[$index % count($palet)]; @endphp
          <div class="division-card group relative bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-5 transition-colors cursor-pointer hover:shadow-md"
               onclick="tampilkanDetailDivisi(event, {{ $item->id }}, '{{ addslashes($item->nama_divisi) }}', this)"
               title="Klik untuk lihat detail divisi">

            <div class="flex items-center justify-end gap-2 mb-2 h-5 opacity-0 group-hover:opacity-100 transition" onclick="event.stopPropagation()">
              <button type="button" title="Edit" onclick="openEditModal(this)"
                      data-id="{{ $item->id }}"
                      data-nama="{{ $item->nama_divisi }}"
                      data-update-url="{{ route('divisi.update', $item->id) }}"
                      class="text-slate-400 hover:text-blue-600 dark:hover:text-blue-400">
                <i class='bx bx-edit-alt text-base'></i>
              </button>
              <form action="{{ route('divisi.destroy', $item->id) }}" method="POST"
                    onsubmit="return confirm('Hapus divisi {{ addslashes($item->nama_divisi) }}?');">
                @csrf
                @method('DELETE')
                <button type="submit" title="Hapus" class="text-slate-400 hover:text-red-500">
                  <i class='bx bx-trash text-base'></i>
                </button>
              </form>
            </div>

            <div class="flex items-center justify-between mb-3">
              <div class="w-10 h-10 rounded-lg {{ $warna['bg'] }} {{ $warna['text'] }} flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-5 h-5"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg>
              </div>
            </div>
            <h3 class="font-semibold text-slate-800 dark:text-white">{{ $item->nama_divisi }}</h3>
            <p class="text-xs text-slate-400 mb-3">Klik untuk lihat detail</p>
            <div class="flex justify-between text-sm">
              <span class="text-slate-500 dark:text-slate-400">Pemakaian bulan ini</span>
              <span class="font-medium text-blue-600 dark:text-blue-400">{{ $item->pemakaian_bulan_ini ?? 0 }} pcs</span>
            </div>
          </div>
        @empty
          <div class="col-span-full text-center text-slate-400 dark:text-slate-500 py-10 text-sm">
            Belum ada data divisi.
          </div>
        @endforelse
      </div>

      {{-- Panel Detail Divisi: Sub Divisi → Printer per Sub Divisi → Pemakaian Tinta bulan ini --}}
      <div id="detailPanel" class="hidden mt-5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-5 transition-colors"></div>
    </main>

  </div>

</div>

{{-- MODAL TAMBAH / EDIT DIVISI --}}
<div id="modalDivisi" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center px-4">
  <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-md shadow-lg border border-slate-200 dark:border-slate-800">
    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-800">
      <h3 id="modalDivisiTitle" class="font-semibold text-slate-800 dark:text-white">Tambah Divisi</h3>
      <i class='bx bx-x text-xl text-slate-400 cursor-pointer hover:text-slate-600 dark:hover:text-white' onclick="tutupModal()"></i>
    </div>
    <form id="formDivisi" method="POST">
      @csrf
      <div id="formDivisiMethod"></div>
      <div class="px-5 py-4 space-y-4">
        <div>
          <label class="text-xs font-medium text-slate-500 dark:text-slate-400">Nama Divisi</label>
          <input type="text" name="nama_divisi" id="input_nama_divisi" required maxlength="50"
                 class="mt-1 w-full border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
      </div>
      <div class="flex items-center justify-end gap-2 px-5 py-4 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="tutupModal()" class="px-4 py-2 text-sm rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5">Batal</button>
        <button type="submit" class="px-4 py-2 text-sm rounded-lg bg-blue-600 text-white hover:bg-blue-700">Simpan</button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL TAMBAH / EDIT SUB DIVISI --}}
<div id="subDivisiModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-sm shadow-lg border border-slate-200 dark:border-slate-800">
    <div class="flex items-start justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-800">
      <div>
        <h3 id="subDivisiModalTitle" class="font-semibold text-slate-800 dark:text-white">Tambah Sub Divisi</h3>
        <p id="subDivisiModalSubtitle" class="text-xs text-slate-400 mt-0.5"></p>
      </div>
      <i class='bx bx-x text-xl text-slate-400 cursor-pointer hover:text-slate-600 dark:hover:text-white' onclick="tutupFormSubDivisi()"></i>
    </div>
    <form onsubmit="simpanFormSubDivisi(event)">
      <input type="hidden" id="input_subdivisi_index">
      <div class="px-5 py-4">
        <label class="text-xs font-medium text-slate-500 dark:text-slate-400">Nama Sub Divisi</label>
        <input type="text" id="input_subdivisi_nama" required maxlength="50"
               class="mt-1 w-full border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
      <div class="flex items-center justify-end gap-2 px-5 py-4 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="tutupFormSubDivisi()" class="px-4 py-2 text-sm rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5">Batal</button>
        <button type="submit" class="px-4 py-2 text-sm rounded-lg bg-blue-600 text-white hover:bg-blue-700">Simpan</button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL TAMBAH / EDIT PRINTER --}}
<div id="printerModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-md shadow-lg border border-slate-200 dark:border-slate-800">
    <div class="flex items-start justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-800">
      <div>
        <h3 id="printerModalTitle" class="font-semibold text-slate-800 dark:text-white">Tambah Printer</h3>
        <p id="printerModalSubtitle" class="text-xs text-slate-400 mt-0.5"></p>
      </div>
      <i class='bx bx-x text-xl text-slate-400 cursor-pointer hover:text-slate-600 dark:hover:text-white' onclick="tutupFormPrinter()"></i>
    </div>
    <form onsubmit="simpanFormPrinter(event)">
      <input type="hidden" id="input_printer_index">
      <div class="px-5 py-4 space-y-4">
        <div>
          <label class="text-xs font-medium text-slate-500 dark:text-slate-400">Nama Printer</label>
          <input type="text" id="input_printer_nama" required placeholder="Contoh: Epson EcoTank L3250"
                 class="mt-1 w-full border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
          <label class="text-xs font-medium text-slate-500 dark:text-slate-400">Sub Divisi <span class="text-slate-400">(opsional)</span></label>
          <select id="input_printer_subdivisi"
                 class="mt-1 w-full border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Tanpa Sub Divisi</option>
          </select>
        </div>
        <div>
          <label class="text-xs font-medium text-slate-500 dark:text-slate-400">Status</label>
          <select id="input_printer_status" class="mt-1 w-full border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option>Aktif</option>
            <option>Perawatan</option>
            <option>Siaga</option>
          </select>
        </div>
      </div>
      <div class="flex items-center justify-end gap-2 px-5 py-4 border-t border-slate-100 dark:border-slate-800">
        <button type="button" onclick="tutupFormPrinter()" class="px-4 py-2 text-sm rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5">Batal</button>
        <button type="submit" class="px-4 py-2 text-sm rounded-lg bg-blue-600 text-white hover:bg-blue-700">Simpan</button>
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
  function toggleProfileDropdown(e) {
    if (e) e.stopPropagation();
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

  function tampilkanNotifikasi(type, message) {
    const existing = document.getElementById('flashNotifikasi');
    if (existing) existing.remove();

    const warna = type === 'success'
      ? 'bg-green-50 dark:bg-green-500/10 border-green-200 dark:border-green-500/30 text-green-700 dark:text-green-400'
      : 'bg-red-50 dark:bg-red-500/10 border-red-200 dark:border-red-500/30 text-red-700 dark:text-red-400';

    const el = document.createElement('div');
    el.id = 'flashNotifikasi';
    el.className = `mb-4 px-4 py-3 rounded-lg border text-sm ${warna}`;
    el.textContent = message;

    document.querySelector('main').prepend(el);
    setTimeout(() => el.remove(), 4000);
  }

  document.addEventListener('DOMContentLoaded', () => {
    const pesan = sessionStorage.getItem('notif_success');
    if (pesan) {
      tampilkanNotifikasi('success', pesan);
      sessionStorage.removeItem('notif_success');
    }
  });

  function bukaModalTambah() {
    document.getElementById('modalDivisiTitle').innerText = 'Tambah Divisi';
    document.getElementById('formDivisi').action = "{{ route('divisi.store') }}";
    document.getElementById('formDivisiMethod').innerHTML = '';
    document.getElementById('input_nama_divisi').value = '';
    document.getElementById('modalDivisi').classList.remove('hidden');
  }

  function openEditModal(el) {
    document.getElementById('modalDivisiTitle').innerText = 'Edit Divisi';
    document.getElementById('formDivisi').action = el.dataset.updateUrl;
    document.getElementById('formDivisiMethod').innerHTML = '<input type="hidden" name="_method" value="PUT">';
    document.getElementById('input_nama_divisi').value = el.dataset.nama;
    document.getElementById('modalDivisi').classList.remove('hidden');
  }

  function tutupModal() {
    document.getElementById('modalDivisi').classList.add('hidden');
  }

  document.getElementById('formDivisi').addEventListener('submit', function (e) {
    e.preventDefault();

    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const teksAsli = submitBtn.innerText;
    submitBtn.disabled = true;
    submitBtn.innerText = 'Menyimpan...';

    fetch(form.action, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      },
      body: new FormData(form),
    })
      .then(async (res) => {
        if (res.ok) {
          const data = await res.json().catch(() => null);
          sessionStorage.setItem('notif_success', data?.message || 'Berhasil disimpan.');
          window.location.reload();
          return;
        }
        const data = await res.json().catch(() => null);
        if (data && data.errors) {
          alert(Object.values(data.errors).flat().join('\n'));
        } else {
          alert('Terjadi kesalahan, silakan coba lagi.');
        }
      })
      .catch(() => alert('Tidak bisa terhubung ke server.'))
      .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerText = teksAsli;
      });
  });

  // ====================================================================
  // DETAIL DIVISI: Sub Divisi → Printer per Sub Divisi → Pemakaian Tinta
  // ====================================================================

  const csrfToken = "{{ csrf_token() }}";

  const detailUrlTpl         = "{{ route('divisi.detail', ['divisi' => '__ID__']) }}";
  const printerStoreUrlTpl   = "{{ route('divisi.printer.store',  ['divisi' => '__ID__']) }}";
  const printerUpdateUrlTpl  = "{{ route('divisi.printer.update', ['divisi' => '__ID__', 'printer' => '__PID__']) }}";
  const printerDestroyUrlTpl = "{{ route('divisi.printer.destroy',['divisi' => '__ID__', 'printer' => '__PID__']) }}";
  const subDivisiStoreUrlTpl   = "{{ route('divisi.sub-divisi.store',   ['divisi' => '__ID__']) }}";
  const subDivisiUpdateUrlTpl  = "{{ route('divisi.sub-divisi.update',  ['divisi' => '__ID__', 'subDivisi' => '__SID__']) }}";
  const subDivisiDestroyUrlTpl = "{{ route('divisi.sub-divisi.destroy', ['divisi' => '__ID__', 'subDivisi' => '__SID__']) }}";

  let divisiAktifId = null;
  let divisiDetail = null; // { nama_divisi, sub_divisi[], printer[], pemakaian_bulan_ini, rincian_barang[] }

  function warnaStatusPrinter(status) {
    if (status === 'Aktif') return 'bg-emerald-100 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400';
    if (status === 'Perawatan') return 'bg-orange-100 dark:bg-orange-500/10 text-orange-700 dark:text-orange-400';
    return 'bg-blue-100 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400';
  }

  async function tampilkanDetailDivisi(event, id, nama, kartu) {
    event.stopPropagation();

    if (divisiAktifId === id) {
      tutupDetailPanel();
      return;
    }

    document.querySelectorAll('.division-card').forEach(c => {
      c.classList.remove('border-blue-500', 'ring-2', 'ring-blue-100', 'dark:ring-blue-500/20');
    });

    divisiAktifId = id;
    kartu.classList.add('border-blue-500', 'ring-2', 'ring-blue-100', 'dark:ring-blue-500/20');

    await muatDetailDivisi();
    renderDetailPanel();
  }

  async function muatDetailDivisi() {
    const url = detailUrlTpl.replace('__ID__', divisiAktifId);
    const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
    divisiDetail = res.ok ? await res.json() : null;
  }

  function tutupDetailPanel() {
    document.getElementById('detailPanel').classList.add('hidden');
    document.querySelectorAll('.division-card').forEach(c => {
      c.classList.remove('border-blue-500', 'ring-2', 'ring-blue-100', 'dark:ring-blue-500/20');
    });
    divisiAktifId = null;
    divisiDetail = null;
  }

  function kelompokkanPrinter() {
    const kelompok = divisiDetail.sub_divisi.map(sd => ({
      id: sd.id,
      nama: sd.nama_sub_divisi,
      printer: divisiDetail.printer.filter(p => p.sub_divisi_id === sd.id),
    }));

    const tanpaSub = divisiDetail.printer.filter(p => !p.sub_divisi_id);
    if (tanpaSub.length || kelompok.length === 0) {
      kelompok.push({ id: null, nama: 'Tanpa Sub Divisi', printer: tanpaSub });
    }

    return kelompok;
  }

  function renderDetailPanel() {
    const panel = document.getElementById('detailPanel');

    const daftarSubDivisi = divisiDetail.sub_divisi.map((sd) => `
      <span class="inline-flex items-center gap-1.5 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-medium pl-3 pr-1.5 py-1 rounded-full">
        ${sd.nama_sub_divisi}
        <button type="button" onclick="bukaFormSubDivisi(${sd.id})" class="hover:text-blue-600 dark:hover:text-blue-400" title="Edit"><i class='bx bx-edit-alt text-sm'></i></button>
        <button type="button" onclick="hapusSubDivisi(${sd.id})" class="hover:text-red-500" title="Hapus"><i class='bx bx-x text-sm'></i></button>
      </span>`).join('');

    const kelompokPrinter = kelompokkanPrinter();
    const daftarPrinter = kelompokPrinter.map((grup) => `
      <div class="mb-4 last:mb-0">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400 mb-2">${grup.nama} (${grup.printer.length})</p>
        <div class="grid gap-2 md:grid-cols-2 xl:grid-cols-3">
          ${grup.printer.map(p => `
            <article class="rounded-lg border border-slate-200 dark:border-slate-800 p-3 flex items-center justify-between gap-3">
              <div>
                <p class="text-sm font-medium text-slate-800 dark:text-white">${p.nama_printer}</p>
                <span class="${warnaStatusPrinter(p.status)} text-[11px] px-2 py-0.5 rounded-full font-medium inline-block mt-1">${p.status}</span>
              </div>
              <div class="flex gap-1 shrink-0">
                <button type="button" onclick="bukaFormPrinter(${p.id})" title="Edit" class="text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 p-1.5"><i class='bx bx-edit-alt'></i></button>
                <button type="button" onclick="hapusPrinter(${p.id})" title="Hapus" class="text-slate-400 hover:text-red-500 p-1.5"><i class='bx bx-trash'></i></button>
              </div>
            </article>`).join('') || '<p class="text-sm text-slate-400 col-span-full">Belum ada printer.</p>'}
        </div>
      </div>`).join('');

    const rincianHtml = divisiDetail.rincian_barang.map(r => `
      <div class="flex items-center justify-between text-sm py-1.5 border-b border-slate-50 dark:border-slate-800/60 last:border-0">
        <span class="text-slate-600 dark:text-slate-300">${r.nama_barang}</span>
        <span class="font-medium text-slate-800 dark:text-white">${r.total} pcs</span>
      </div>`).join('');

    panel.innerHTML = `
      <div class="flex items-start justify-between mb-4 gap-3 flex-wrap">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wide text-blue-600 dark:text-blue-400">Detail Divisi</p>
          <h3 class="text-lg font-bold text-slate-800 dark:text-white mt-1">${divisiDetail.nama_divisi}</h3>
        </div>
        <button type="button" onclick="tutupDetailPanel()" class="text-sm text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-white px-3 py-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-white/5 transition">Tutup</button>
      </div>

      <div class="mb-5 pb-5 border-b border-slate-100 dark:border-slate-800">
        <div class="flex items-center justify-between mb-3 gap-3 flex-wrap">
          <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Sub Divisi (${divisiDetail.sub_divisi.length})</p>
          <button type="button" onclick="bukaFormSubDivisi(null)" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition">+ Tambah Sub Divisi</button>
        </div>
        <div class="flex flex-wrap gap-2">${daftarSubDivisi || '<p class="text-sm text-slate-400">Belum ada sub divisi.</p>'}</div>
      </div>

      <div class="mb-5 pb-5 border-b border-slate-100 dark:border-slate-800">
        <div class="flex items-center justify-between mb-3 gap-3 flex-wrap">
          <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Printer per Sub Divisi (${divisiDetail.printer.length})</p>
          <button type="button" onclick="bukaFormPrinter(null)" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition">+ Tambah Printer</button>
        </div>
        ${daftarPrinter}
      </div>

      <div>
        <div class="flex items-center justify-between mb-3">
          <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Pemakaian Tinta Bulan Ini</p>
          <span class="text-sm font-bold text-blue-600 dark:text-blue-400">${divisiDetail.pemakaian_bulan_ini} pcs</span>
        </div>
        ${rincianHtml || '<p class="text-sm text-slate-400">Belum ada pemakaian bulan ini.</p>'}
      </div>
    `;

    panel.classList.remove('hidden');
    panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  // ---- Sub Divisi form ----
  function bukaFormSubDivisi(id) {
    if (divisiAktifId === null) return;
    const sd = id === null ? null : divisiDetail.sub_divisi.find(s => s.id === id);

    document.getElementById('subDivisiModalTitle').innerText = id === null ? 'Tambah Sub Divisi' : 'Edit Sub Divisi';
    document.getElementById('subDivisiModalSubtitle').innerText = 'Divisi: ' + divisiDetail.nama_divisi;
    document.getElementById('input_subdivisi_index').value = id === null ? '' : id;
    document.getElementById('input_subdivisi_nama').value = sd ? sd.nama_sub_divisi : '';

    document.getElementById('subDivisiModal').classList.remove('hidden');
  }

  function tutupFormSubDivisi() {
    document.getElementById('subDivisiModal').classList.add('hidden');
  }

  async function simpanFormSubDivisi(event) {
    event.preventDefault();
    const idRaw = document.getElementById('input_subdivisi_index').value;
    const isEdit = idRaw !== '';

    const payload = { nama_sub_divisi: document.getElementById('input_subdivisi_nama').value.trim() };
    if (isEdit) payload._method = 'PUT';

    const url = isEdit
      ? subDivisiUpdateUrlTpl.replace('__ID__', divisiAktifId).replace('__SID__', idRaw)
      : subDivisiStoreUrlTpl.replace('__ID__', divisiAktifId);

    const res = await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
      body: JSON.stringify(payload),
    });

    const data = await res.json().catch(() => null);

    if (!res.ok) {
      alert(data?.message || 'Gagal menyimpan sub divisi.');
      return;
    }

    tutupFormSubDivisi();
    await muatDetailDivisi();
    renderDetailPanel();
    tampilkanNotifikasi('success', data?.message || 'Sub divisi berhasil disimpan.');
  }

  async function hapusSubDivisi(id) {
    const sd = divisiDetail.sub_divisi.find(s => s.id === id);
    if (!confirm('Hapus sub divisi "' + sd.nama_sub_divisi + '"?')) return;

    const url = subDivisiDestroyUrlTpl.replace('__ID__', divisiAktifId).replace('__SID__', id);
    const res = await fetch(url, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
      body: new URLSearchParams({ _method: 'DELETE' }),
    });

    const data = await res.json().catch(() => ({}));

    if (!res.ok) {
      alert(data.message || 'Gagal menghapus sub divisi.');
      return;
    }

    await muatDetailDivisi();
    renderDetailPanel();
    tampilkanNotifikasi('success', data.message || 'Sub divisi berhasil dihapus.');
  }

  // ---- Printer form ----
  function bukaFormPrinter(id) {
    if (divisiAktifId === null) return;
    const printer = id === null ? null : divisiDetail.printer.find(p => p.id === id);
    const judul = id === null ? 'Tambah Printer' : 'Edit Printer';

    document.getElementById('printerModalTitle').innerText = judul;
    document.getElementById('printerModalSubtitle').innerText = 'Divisi: ' + divisiDetail.nama_divisi;
    document.getElementById('input_printer_index').value = id === null ? '' : id;
    document.getElementById('input_printer_nama').value = printer ? printer.nama_printer : '';
    document.getElementById('input_printer_status').value = printer ? printer.status : 'Aktif';

    const subSelect = document.getElementById('input_printer_subdivisi');
    subSelect.innerHTML = '<option value="">Tanpa Sub Divisi</option>' +
      divisiDetail.sub_divisi.map(sd => `<option value="${sd.id}">${sd.nama_sub_divisi}</option>`).join('');
    subSelect.value = printer && printer.sub_divisi_id ? printer.sub_divisi_id : '';

    document.getElementById('printerModal').classList.remove('hidden');
  }

  function tutupFormPrinter() {
    document.getElementById('printerModal').classList.add('hidden');
  }

  async function simpanFormPrinter(event) {
    event.preventDefault();
    const idRaw = document.getElementById('input_printer_index').value;
    const isEdit = idRaw !== '';

    const payload = {
      nama_printer: document.getElementById('input_printer_nama').value.trim(),
      status: document.getElementById('input_printer_status').value,
      sub_divisi_id: document.getElementById('input_printer_subdivisi').value || null,
    };
    if (isEdit) payload._method = 'PUT';

    const url = isEdit
      ? printerUpdateUrlTpl.replace('__ID__', divisiAktifId).replace('__PID__', idRaw)
      : printerStoreUrlTpl.replace('__ID__', divisiAktifId);

    const res = await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
      body: JSON.stringify(payload),
    });

    const data = await res.json().catch(() => null);

    if (!res.ok) {
      alert(data?.message || (data?.errors ? Object.values(data.errors).flat().join('\n') : 'Gagal menyimpan printer.'));
      return;
    }

    tutupFormPrinter();
    await muatDetailDivisi();
    renderDetailPanel();
    tampilkanNotifikasi('success', data?.message || 'Printer berhasil disimpan.');
  }

  async function hapusPrinter(id) {
    const printer = divisiDetail.printer.find(p => p.id === id);
    if (!confirm('Hapus printer "' + printer.nama_printer + '" dari divisi ' + divisiDetail.nama_divisi + '?')) return;

    const url = printerDestroyUrlTpl.replace('__ID__', divisiAktifId).replace('__PID__', id);
    const res = await fetch(url, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
      body: new URLSearchParams({ _method: 'DELETE' }),
    });

    if (!res.ok) {
      alert('Gagal menghapus printer.');
      return;
    }

    const data = await res.json().catch(() => ({}));
    await muatDetailDivisi();
    renderDetailPanel();
    tampilkanNotifikasi('success', data.message || 'Printer berhasil dihapus.');
  }
</script>

</body>
</html>
