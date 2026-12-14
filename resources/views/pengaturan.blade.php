<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengaturan - Inventory Tinta</title>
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

  /* Toggle switch (notifikasi) */
  .toggle-switch { transition: background-color .2s ease, box-shadow .2s ease; }
  .toggle-switch:focus-visible { outline: none; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.35); }
  .toggle-knob { transition: transform .2s cubic-bezier(0.4, 0, 0.2, 1); }
</style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 transition-colors">

<div class="flex min-h-screen">

  <!-- MOBILE OVERLAY -->
  <div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden" onclick="closeMobileSidebar()"></div>

  @include('partials.sidebar', ['active' => 'Pengaturan'])

  <!-- MAIN -->
  <div id="mainWrap" class="ml-64 flex-1 flex flex-col min-h-screen min-w-0">

    <!-- TOPBAR -->
    @include('partials.topbar')


    <!-- MOBILE SEARCH ROW -->
    <div id="mobileSearchRow" class="hidden lg:hidden bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-2.5 xs:px-4 py-2.5">
      <div class="relative">
        <i class='bx bx-search text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 text-sm'></i>
        <input type="text" placeholder="Cari pengaturan..." class="w-full bg-slate-100 dark:bg-slate-800 dark:text-slate-200 rounded-lg pl-9 pr-3 py-2 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
    </div>

        <main class="flex-1 p-2.5 xs:p-4 sm:p-6 min-w-0">
      <!-- ============ PENGATURAN ============ -->
      <section id="page-pengaturan" class="page-content active">
        <div class="mb-4 xs:mb-6">
          <h1 class="text-lg xs:text-2xl font-bold text-slate-800 dark:text-white">Pengaturan</h1>
          <p class="text-slate-500 dark:text-slate-400 text-xs xs:text-sm mt-1">Kelola preferensi umum, threshold stok, dan keamanan akun.</p>
        </div>

        @if (session('success'))
          <div class="mb-4 bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-700 dark:text-emerald-400 text-sm px-4 py-3 rounded-lg">
            {{ session('success') }}
          </div>
        @endif

        @if ($errors->any())
          <div class="mb-4 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/30 text-red-700 dark:text-red-400 text-sm px-4 py-3 rounded-lg">
            @foreach ($errors->all() as $error)
              <div>{{ $error }}</div>
            @endforeach
          </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 xs:gap-6">

          <!-- FORM PENGATURAN UMUM -->
          <form action="{{ route('pengaturan.update') }}" method="POST" class="lg:col-span-2 space-y-4 xs:space-y-6 min-w-0">
            @csrf
            @method('PUT')

            <!-- Profil Instansi -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5">
              <h3 class="font-semibold text-sm xs:text-base text-slate-800 dark:text-white mb-4">Profil Instansi</h3>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5 min-w-0">
                  <label class="text-xs font-semibold text-slate-500 dark:text-slate-400">Nama Instansi</label>
                  <input name="nama_instansi" value="{{ old('nama_instansi', $pengaturan->nama_instansi) }}" class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex flex-col gap-1.5 min-w-0">
                  <label class="text-xs font-semibold text-slate-500 dark:text-slate-400">Kode Instansi</label>
                  <input name="kode_instansi" value="{{ old('kode_instansi', $pengaturan->kode_instansi) }}" class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex flex-col gap-1.5 sm:col-span-2 min-w-0">
                  <label class="text-xs font-semibold text-slate-500 dark:text-slate-400">Alamat</label>
                  <input name="alamat" value="{{ old('alamat', $pengaturan->alamat) }}" class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
              </div>
            </div>

            <!-- Threshold -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5">
              <h3 class="font-semibold text-sm xs:text-base text-slate-800 dark:text-white mb-4">Threshold Stok Minimum</h3>
              <div class="grid grid-cols-2 gap-4 mb-3">
                <div class="min-w-0">
                  <label class="text-xs text-slate-500 dark:text-slate-400 mb-1 block">Batas Stok Minim (unit)</label>
                  <input name="batas_stok_minim" value="{{ old('batas_stok_minim', $pengaturan->batas_stok_minim) }}" type="number" min="0" class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm">
                </div>
                <div class="min-w-0">
                  <label class="text-xs text-slate-500 dark:text-slate-400 mb-1 block">Batas Stok Habis (unit)</label>
                  <input name="batas_stok_habis" value="{{ old('batas_stok_habis', $pengaturan->batas_stok_habis) }}" type="number" min="0" class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm">
                </div>
              </div>
              <p class="text-xs text-slate-400">Notifikasi restock akan dikirim otomatis saat stok mencapai batas ini.</p>
            </div>

            <!-- Notifikasi -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5">
              <h3 class="font-semibold text-sm xs:text-base text-slate-800 dark:text-white mb-4">Notifikasi</h3>
              <div class="space-y-4">
                <div class="flex items-center justify-between gap-3">
                  <div class="min-w-0">
                    <p class="text-sm font-medium text-slate-700 dark:text-slate-200">Notifikasi Stok Minim</p>
                    <p class="text-xs text-slate-400 mt-0.5">Kirim peringatan saat stok mendekati batas minimum</p>
                  </div>
                  <input type="hidden" name="notif_stok_minim" id="input_notif_stok_minim" value="{{ old('notif_stok_minim', $pengaturan->notif_stok_minim) ? '1' : '0' }}">
                  <button type="button" onclick="toggleSwitch(this, 'input_notif_stok_minim')" data-on="{{ $pengaturan->notif_stok_minim ? 'true' : 'false' }}"
                    role="switch" aria-checked="{{ $pengaturan->notif_stok_minim ? 'true' : 'false' }}"
                    class="toggle-switch relative inline-flex items-center w-11 h-6 rounded-full shrink-0 cursor-pointer {{ $pengaturan->notif_stok_minim ? 'bg-blue-600' : 'bg-slate-300 dark:bg-slate-700' }}">
                    <span class="toggle-knob absolute w-5 h-5 bg-white rounded-full shadow-md left-0.5 {{ $pengaturan->notif_stok_minim ? 'translate-x-5' : 'translate-x-0' }}"></span>
                  </button>
                </div>
                <div class="flex items-center justify-between gap-3">
                  <div class="min-w-0">
                    <p class="text-sm font-medium text-slate-700 dark:text-slate-200">Notifikasi Barang Masuk</p>
                    <p class="text-xs text-slate-400 mt-0.5">Kirim notifikasi setiap ada transaksi barang masuk</p>
                  </div>
                  <input type="hidden" name="notif_barang_masuk" id="input_notif_barang_masuk" value="{{ old('notif_barang_masuk', $pengaturan->notif_barang_masuk) ? '1' : '0' }}">
                  <button type="button" onclick="toggleSwitch(this, 'input_notif_barang_masuk')" data-on="{{ $pengaturan->notif_barang_masuk ? 'true' : 'false' }}"
                    role="switch" aria-checked="{{ $pengaturan->notif_barang_masuk ? 'true' : 'false' }}"
                    class="toggle-switch relative inline-flex items-center w-11 h-6 rounded-full shrink-0 cursor-pointer {{ $pengaturan->notif_barang_masuk ? 'bg-blue-600' : 'bg-slate-300 dark:bg-slate-700' }}">
                    <span class="toggle-knob absolute w-5 h-5 bg-white rounded-full shadow-md left-0.5 {{ $pengaturan->notif_barang_masuk ? 'translate-x-5' : 'translate-x-0' }}"></span>
                  </button>
                </div>
                <div class="flex items-center justify-between gap-3">
                  <div class="min-w-0">
                    <p class="text-sm font-medium text-slate-700 dark:text-slate-200">Laporan Mingguan Otomatis</p>
                    <p class="text-xs text-slate-400 mt-0.5">Kirim ringkasan laporan setiap hari Senin</p>
                  </div>
                  <input type="hidden" name="notif_laporan_mingguan" id="input_notif_laporan_mingguan" value="{{ old('notif_laporan_mingguan', $pengaturan->notif_laporan_mingguan) ? '1' : '0' }}">
                  <button type="button" onclick="toggleSwitch(this, 'input_notif_laporan_mingguan')" data-on="{{ $pengaturan->notif_laporan_mingguan ? 'true' : 'false' }}"
                    role="switch" aria-checked="{{ $pengaturan->notif_laporan_mingguan ? 'true' : 'false' }}"
                    class="toggle-switch relative inline-flex items-center w-11 h-6 rounded-full shrink-0 cursor-pointer {{ $pengaturan->notif_laporan_mingguan ? 'bg-blue-600' : 'bg-slate-300 dark:bg-slate-700' }}">
                    <span class="toggle-knob absolute w-5 h-5 bg-white rounded-full shadow-md left-0.5 {{ $pengaturan->notif_laporan_mingguan ? 'translate-x-5' : 'translate-x-0' }}"></span>
                  </button>
                </div>
              </div>
            </div>

            <button type="submit" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition">
              Simpan Perubahan
            </button>
          </form>

          <!-- SIDE COLUMN -->
          <div class="space-y-4 xs:space-y-6 min-w-0">

            <!-- Keamanan -->
            <form action="{{ route('pengaturan.password') }}" method="POST" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5">
              @csrf
              @method('PUT')
              <h3 class="font-semibold text-sm xs:text-base text-slate-800 dark:text-white mb-4">Keamanan</h3>
              <div class="space-y-3">
                <div class="flex flex-col gap-1.5">
                  <label class="text-xs font-semibold text-slate-500 dark:text-slate-400">Password Lama</label>
                  <input type="password" name="password_lama" placeholder="••••••••" class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex flex-col gap-1.5">
                  <label class="text-xs font-semibold text-slate-500 dark:text-slate-400">Password Baru</label>
                  <input type="password" name="password_baru" placeholder="••••••••" class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex flex-col gap-1.5">
                  <label class="text-xs font-semibold text-slate-500 dark:text-slate-400">Konfirmasi Password Baru</label>
                  <input type="password" name="password_baru_confirmation" placeholder="••••••••" class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <button type="submit" class="w-full flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm py-2.5 rounded-lg font-medium mt-1 transition">
                  <i class='bx bx-lock-alt text-base'></i>
                  Ubah Password
                </button>
              </div>
            </form>

            <!-- Rollover Stok Awal Bulan -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5">
              <h3 class="font-semibold text-sm xs:text-base text-slate-800 dark:text-white mb-2">Stok Awal Bulan</h3>
              <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">
                Catat stok saat ini sebagai stok awal untuk bulan berjalan ({{ \Carbon\Carbon::now()->translatedFormat('F Y') }}).
                Jalankan ini di awal bulan supaya laporan Excel menghitung stok awal dengan benar.
              </p>
              <form action="{{ route('pengaturan.rollover-stok') }}" method="POST"
                    onsubmit="return confirm('Catat stok saat ini sebagai stok awal bulan {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}? Data stok awal bulan ini (kalau sudah pernah dicatat) akan ditimpa.');">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 bg-slate-800 hover:bg-slate-900 dark:bg-blue-600 dark:hover:bg-blue-700 text-white text-sm py-2.5 rounded-lg font-medium transition">
                  <i class='bx bx-refresh text-base'></i>
                  Catat Stok Awal Bulan Ini
                </button>
              </form>
            </div>

            <!-- Versi Sistem -->
            <div class="bg-blue-50 dark:bg-blue-500/10 border border-blue-100 dark:border-blue-500/20 rounded-xl p-4 xs:p-5">
              <div class="flex items-center gap-2 mb-2 text-blue-700 dark:text-blue-400">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4 shrink-0"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                <span class="text-sm font-semibold">Versi Sistem</span>
              </div>
              <p class="text-xs text-slate-500 dark:text-slate-400">Inventaris Tinta v1.4.0 — Terakhir diperbarui 15 April 2026</p>
            </div>

          </div>
        </div>
      </section>
    </main>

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

  // Mobile search row
  const mobileSearchRow = document.getElementById('mobileSearchRow');
  function toggleMobileSearch() {
    mobileSearchRow.classList.toggle('hidden');
  }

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

  // Notifikasi toggle switches
  function toggleSwitch(btn, hiddenInputId) {
    const on = btn.getAttribute('data-on') === 'true';
    const newState = !on;
    const knobEl = btn.querySelector('.toggle-knob');
    const hiddenInput = document.getElementById(hiddenInputId);

    btn.setAttribute('data-on', newState ? 'true' : 'false');
    btn.setAttribute('aria-checked', newState ? 'true' : 'false');

    if (newState) {
      btn.classList.add('bg-blue-600');
      btn.classList.remove('bg-slate-300', 'dark:bg-slate-700');
      knobEl.classList.remove('translate-x-0');
      knobEl.classList.add('translate-x-5');
    } else {
      btn.classList.remove('bg-blue-600');
      btn.classList.add('bg-slate-300', 'dark:bg-slate-700');
      knobEl.classList.remove('translate-x-5');
      knobEl.classList.add('translate-x-0');
    }

    // FIX: sebelumnya hidden input (yang benar-benar ikut ter-submit ke server)
    // tidak pernah di-update, jadi toggle ini murni visual dan tidak pernah
    // mengubah nilai yang dikirim ke PengaturanController::update().
    if (hiddenInput) {
      hiddenInput.value = newState ? '1' : '0';
    }
  }
</script>

</body>
</html>