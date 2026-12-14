{{--
  Partial Topbar
  ================
  Dipakai di semua halaman lewat, contoh:

      @include('partials.topbar', [
          'searchRoute'       => 'Divisi',
          'searchPlaceholder' => 'Cari divisi...',
      ])

  Parameter yang tersedia (semua opsional):
  - searchRoute       : nama route untuk form pencarian (GET). Kalau diisi,
                         topbar menampilkan input pencarian yang submit ke
                         route tsb dengan query "cari".
  - searchName         : nama query pencarian, default 'cari'.
  - searchPlaceholder  : placeholder input pencarian.
  - pageTitle          : judul halaman ditampilkan sebagai teks (dipakai
                          untuk halaman tanpa pencarian, misal Notifikasi).
                          Kalau searchRoute maupun pageTitle tidak diisi,
                          topbar cuma menampilkan spacer kosong (seperti
                          Dashboard, Laporan, Pengaturan, dll).

  Lonceng notifikasi & dropdown profil sama di semua halaman, jadi tidak
  perlu parameter tambahan. Kalau mau ubah tampilan topbar (search, bell,
  profil, dark mode, logout), cukup ubah di file ini saja — semua halaman
  otomatis ikut berubah.
--}}
@php
  $searchRoute = $searchRoute ?? null;
  $searchName = $searchName ?? 'cari';
  $searchPlaceholder = $searchPlaceholder ?? 'Cari...';
  $pageTitle = $pageTitle ?? null;
@endphp

@auth
  <form id="autoLogoutForm" action="{{ route('logout') }}" method="POST" class="hidden">
    @csrf
  </form>

  <script>
    (function () {
      // logout 15 menit (dalam milidetik)
      const IDLE_TIMEOUT_MS = 15 * 60 * 1000;
      let idleTimer = null;

      function triggerAutoLogout() {
        const form = document.getElementById('autoLogoutForm');
        if (form) {
          form.submit();
        } else {
          window.location.href = "{{ route('login') }}";
        }
      }

      function resetIdleTimer() {
        clearTimeout(idleTimer);
        idleTimer = setTimeout(triggerAutoLogout, IDLE_TIMEOUT_MS);
      }

      // event yang dianggap sebagai aktivitas user
      ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach((eventName) => {
        window.addEventListener(eventName, resetIdleTimer, { passive: true });
      });

      // run timer pertama kali saat halaman dimuat
      resetIdleTimer();
    })();
  </script>
@endauth

<header class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-2.5 xs:px-4 sm:px-6 py-2.5 sm:py-3.5 flex items-center gap-1.5 xs:gap-3 sm:gap-4 sticky top-0 z-10 transition-colors">
  <button id="sidebarToggleBtn" class="text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-white transition p-1.5 -ml-1 rounded-lg hover:bg-slate-100 dark:hover:bg-white/5 shrink-0">
    <i class='bx bx-menu text-xl sm:text-2xl'></i>
  </button>

  @if ($searchRoute)
    <form action="{{ route($searchRoute) }}" method="GET" class="relative w-40 xs:w-56 sm:w-72">
      <i class='bx bx-search text-slate-400 absolute left-3 xs:left-3.5 top-1/2 -translate-y-1/2 text-sm xs:text-base'></i>
      <input type="text" name="{{ $searchName }}" value="{{ request($searchName) }}" placeholder="{{ $searchPlaceholder }}" class="w-full bg-slate-100 dark:bg-slate-800 dark:text-slate-200 rounded-lg pl-8 xs:pl-10 pr-3 xs:pr-4 py-1.5 xs:py-2 text-xs xs:text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </form>
  @elseif ($pageTitle)
    <div class="font-semibold text-sm sm:text-base text-slate-700 dark:text-slate-200">{{ $pageTitle }}</div>
  @else
    <div class="flex-1"></div>
  @endif

  <div class="ml-auto flex items-center gap-3 sm:gap-4">
  <a href="{{ route('Notifikasi') }}" class="relative transition shrink-0 {{ request()->routeIs('Notifikasi') ? 'text-white' : 'text-slate-500 dark:text-slate-400 hover:text-white dark:hover:text-white' }}">
    <i class='bx bx-bell text-xl'></i>
    @if (($notifUnreadCount ?? 0) > 0 && ! request()->routeIs('Notifikasi'))
      <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] min-w-[1rem] h-4 px-1 rounded-full flex items-center justify-center font-semibold">
        {{ $notifUnreadCount > 9 ? '9+' : $notifUnreadCount }}
      </span>
    @endif
  </a>

    <!-- PROFILE DROPDOWN -->
    <div class="relative pl-1.5 xs:pl-2 sm:pl-4 sm:border-l border-slate-200 dark:border-slate-800 shrink-0">
      <button id="profileBtn" onclick="toggleProfileDropdown()" class="flex items-center gap-1.5 sm:gap-2.5">
        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-blue-600 text-white flex items-center justify-center text-[11px] sm:text-xs font-bold shrink-0">
          {{ strtoupper(substr(auth()->user()->nama ?? 'U', 0, 2)) }}
        </div>
        <div class="text-sm leading-tight hidden sm:block text-left">
          <div class="font-medium text-slate-700 dark:text-slate-200">{{ auth()->user()->nama ?? 'Pengguna' }}</div>
          <div class="text-slate-400 text-xs">{{ auth()->user()->username ?? '-' }}</div>
        </div>
        <i class='bx bx-chevron-down text-slate-400 hidden sm:block'></i>
      </button>

      <div id="profileDropdown" class="hidden absolute right-0 mt-3 w-52 xs:w-56 max-w-[calc(100vw-1.25rem)] bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl shadow-lg overflow-hidden z-50">
        <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800">
          <div class="font-medium text-sm text-slate-700 dark:text-slate-200">{{ auth()->user()->nama ?? 'Pengguna' }}</div>
          <div class="text-xs text-slate-400">{{ auth()->user()->username ?? '-' }}</div>
        </div>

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