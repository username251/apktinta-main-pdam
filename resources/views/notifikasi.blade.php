<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notifikasi - Inventory Tinta</title>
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
  .no-scrollbar::-webkit-scrollbar { display: none; }
  .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 transition-colors">

<div class="flex min-h-screen">

  <!-- MOBILE OVERLAY -->
  <div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden" onclick="closeMobileSidebar()"></div>

  @include('partials.sidebar', ['active' => 'Notifikasi'])

  <!-- MAIN -->
  <div id="mainWrap" class="ml-64 flex-1 flex flex-col min-h-screen min-w-0">

    <!-- TOPBAR -->
    @include('partials.topbar', ['pageTitle' => 'Notifikasi'])


    <main class="flex-1 p-2.5 xs:p-4 sm:p-6 min-w-0">

      @if (session('success'))
        <div class="mb-4 bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-700 dark:text-emerald-400 text-sm px-4 py-3 rounded-lg">
          {{ session('success') }}
        </div>
      @endif

      <!-- ============ NOTIFIKASI ============ -->
      <section id="page-notifikasi" class="page-content">
        <div class="flex items-start justify-between mb-4 xs:mb-6 gap-3 flex-wrap">
          <div class="min-w-0">
            <h1 class="text-lg xs:text-2xl font-bold text-slate-800 dark:text-white">Notifikasi</h1>
            <p class="text-slate-500 dark:text-slate-400 text-xs xs:text-sm mt-1">Pemberitahuan seputar aktivitas dan status inventaris tinta.</p>
          </div>
          @if ($totalBelum > 0)
            <form action="{{ route('notifikasi.baca-semua') }}" method="POST">
              @csrf
              <button type="submit" class="text-blue-600 dark:text-blue-400 text-xs xs:text-sm font-medium hover:underline shrink-0 whitespace-nowrap">
                Tandai semua dibaca
              </button>
            </form>
          @endif
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl overflow-hidden">

          <!-- TABS FILTER -->
          <div class="flex items-center gap-1 px-3 xs:px-4 pt-3 xs:pt-4 border-b border-slate-100 dark:border-slate-800 overflow-x-auto no-scrollbar">
            <a href="{{ route('Notifikasi', ['filter' => 'semua']) }}"
               class="px-3 py-2 text-xs xs:text-sm font-medium border-b-2 whitespace-nowrap {{ $filter === 'semua' ? 'text-blue-600 dark:text-blue-400 border-blue-600' : 'text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 border-transparent' }}">
              Semua <span class="ml-1 text-[10px] xs:text-xs bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 px-1.5 py-0.5 rounded-full">{{ $totalSemua }}</span>
            </a>
            <a href="{{ route('Notifikasi', ['filter' => 'belum']) }}"
               class="px-3 py-2 text-xs xs:text-sm font-medium border-b-2 whitespace-nowrap {{ $filter === 'belum' ? 'text-blue-600 dark:text-blue-400 border-blue-600' : 'text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 border-transparent' }}">
              Belum Dibaca <span class="ml-1 text-[10px] xs:text-xs bg-red-50 dark:bg-red-500/10 text-red-500 px-1.5 py-0.5 rounded-full">{{ $totalBelum }}</span>
            </a>
            <a href="{{ route('Notifikasi', ['filter' => 'sudah']) }}"
               class="px-3 py-2 text-xs xs:text-sm font-medium border-b-2 whitespace-nowrap {{ $filter === 'sudah' ? 'text-blue-600 dark:text-blue-400 border-blue-600' : 'text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 border-transparent' }}">
              Sudah Dibaca <span class="ml-1 text-[10px] xs:text-xs bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 px-1.5 py-0.5 rounded-full">{{ $totalSudah }}</span>
            </a>
          </div>

          @php
            $ikonJenis = [
              'stok_minim'   => ['bx-error',            'bg-red-100 dark:bg-red-500/15 text-red-500'],
              'barang_masuk' => ['bx-import',            'bg-emerald-100 dark:bg-emerald-500/15 text-emerald-600'],
              'stock_opname' => ['bx-clipboard',         'bg-amber-100 dark:bg-amber-500/15 text-amber-600'],
              'sistem'       => ['bx-bar-chart-alt-2',   'bg-slate-100 dark:bg-slate-700/50 text-slate-500 dark:text-slate-300'],
            ];
          @endphp

          @if ($notifikasi->isEmpty())
            <!-- EMPTY STATE -->
            <div class="flex flex-col items-center justify-center text-center py-14 px-4">
              <div class="w-14 h-14 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mb-3">
                <i class='bx bx-bell-off text-2xl'></i>
              </div>
              <p class="text-sm font-medium text-slate-600 dark:text-slate-300">Tidak ada notifikasi</p>
              <p class="text-xs text-slate-400 mt-1">Notifikasi baru akan muncul di sini.</p>
            </div>
          @else
            <!-- LIST NOTIFIKASI -->
            <div class="divide-y divide-slate-100 dark:divide-slate-800">
              @foreach ($notifikasi as $n)
                @php [$icon, $warna] = $ikonJenis[$n->jenis] ?? $ikonJenis['sistem']; @endphp
                <form action="{{ route('notifikasi.baca', $n->id) }}" method="POST" class="block">
                  @csrf
                  <button type="submit"
                    class="w-full flex items-start gap-3 xs:gap-4 px-3 xs:px-5 py-3.5 xs:py-4 text-left transition hover:bg-slate-50 dark:hover:bg-white/5 {{ !$n->is_read ? 'bg-blue-50/40 dark:bg-blue-500/[0.04]' : '' }}">
                    <div class="w-9 h-9 xs:w-10 xs:h-10 rounded-full {{ $warna }} flex items-center justify-center shrink-0">
                      <i class='bx {{ $icon }} text-lg xs:text-xl'></i>
                    </div>
                    <div class="flex-1 min-w-0">
                      <div class="flex items-start justify-between gap-2">
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-100 break-words">{{ $n->judul }}</p>
                        @if (!$n->is_read)
                          <span class="w-2 h-2 rounded-full bg-blue-600 mt-1.5 shrink-0"></span>
                        @endif
                      </div>
                      <p class="text-xs xs:text-sm text-slate-500 dark:text-slate-400 mt-0.5 break-words">{{ $n->pesan }}</p>
                      <p class="text-[11px] xs:text-xs text-slate-400 mt-1.5">{{ $n->created_at->diffForHumans() }}</p>
                    </div>
                  </button>
                </form>
              @endforeach
            </div>

            <div class="px-3 xs:px-5 py-3 xs:py-4 border-t border-slate-100 dark:border-slate-800 overflow-x-auto">
              {{ $notifikasi->links() }}
            </div>
          @endif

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
</script>

</body>
</html>