<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengguna - Inventory Tinta</title>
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
</style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 transition-colors">

<div class="flex min-h-screen">

  <!-- MOBILE OVERLAY -->
  <div id="overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden" onclick="closeMobileSidebar()"></div>

  @include('partials.sidebar', ['active' => 'Pengguna'])

  <!-- MAIN -->
  <div id="mainWrap" class="ml-64 flex-1 flex flex-col min-h-screen min-w-0">

    <!-- TOPBAR -->
    @include('partials.topbar', ['searchRoute' => 'Pengguna', 'searchPlaceholder' => 'Cari pengguna...'])


    <main class="flex-1 p-2.5 xs:p-4 sm:p-6 min-w-0">

      @if (session('success'))
        <div class="mb-4 bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-700 dark:text-emerald-400 text-sm px-4 py-3 rounded-lg">
          {{ session('success') }}
        </div>
      @endif

      <!-- ============ PENGGUNA ============ -->
      <section id="page-pengguna" class="page-content">
        <div class="flex items-start justify-between mb-4 xs:mb-6 gap-3 flex-wrap">
          <div class="min-w-0">
            <h1 class="text-lg xs:text-2xl font-bold text-slate-800 dark:text-white">Pengguna</h1>
            <p class="text-slate-500 dark:text-slate-400 text-xs xs:text-sm mt-1">Kelola akun admin yang memiliki akses ke sistem.</p>
          </div>
          <button type="button" onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-blue-600 text-white text-xs xs:text-sm px-3 xs:px-4 py-2 xs:py-2.5 rounded-lg flex items-center gap-2 font-medium shadow-sm shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path d="M12 5v14M5 12h14"/></svg><span class="whitespace-nowrap">Tambah Pengguna</span>
          </button>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 xs:p-5">

          <!-- DESKTOP/TABLET TABLE (md and up) -->
          <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm min-w-[760px] table-fixed">
              <thead>
                <tr class="text-left text-slate-400 text-xs border-b border-slate-100 dark:border-slate-800">
                  <th class="pb-3 font-medium w-[26%]">Nama</th>
                  <th class="pb-3 font-medium w-[19%]">Username</th>
                  <th class="pb-3 font-medium w-[15%]">Role</th>
                  <th class="pb-3 font-medium w-[14%]">Status</th>
                  <th class="pb-3 font-medium w-[16%]">Terakhir Login</th>
                  <th class="pb-3 font-medium w-[10%] text-center">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                {{-- $pengguna dikirim controller sudah difilter role admin saja --}}
                @forelse ($pengguna as $item)
                  <tr>
                    <td class="py-3 flex items-center gap-2 font-medium text-slate-700 dark:text-slate-200">
                      <span class="w-7 h-7 rounded-full bg-blue-100 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xs font-semibold shrink-0">
                        {{ strtoupper(substr($item->nama, 0, 1)) }}
                      </span>
                      {{ $item->nama }}
                    </td>
                    <td class="py-3 text-slate-500 dark:text-slate-400">{{ $item->username }}</td>
                    <td class="py-3">
                      <span class="{{ $item->role === 'super_admin' ? 'bg-purple-100 dark:bg-purple-500/20 text-purple-700 dark:text-purple-400' : 'bg-blue-100 dark:bg-blue-500/20 text-blue-700 dark:text-blue-400' }} text-xs px-2 py-0.5 rounded-full font-medium">
                        {{ $item->role === 'super_admin' ? 'Super Admin' : 'Admin' }}
                      </span>
                    </td>
                    <td class="py-3">
                      <span class="{{ $item->status === 'Aktif' ? 'bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400' }} text-xs px-2 py-0.5 rounded-full font-medium">
                        {{ $item->status }}
                      </span>
                    </td>
                    <td class="py-3 text-slate-500 dark:text-slate-400">
                      {{ $item->last_login?->diffForHumans() ?? 'Belum pernah' }}
                    </td>
                    <td class="py-3">
                      <div class="flex items-center justify-center gap-2">
                        <button type="button"
                          onclick="document.getElementById('modalEdit{{ $item->id }}').classList.remove('hidden')"
                          class="text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-white/5"
                          title="Edit">
                          <i class='bx bx-edit text-lg'></i>
                        </button>
                        <button type="button"
                          onclick="document.getElementById('modalHapus{{ $item->id }}').classList.remove('hidden')"
                          class="text-slate-400 hover:text-red-500 transition p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-white/5"
                          title="Hapus">
                          <i class='bx bx-trash text-lg'></i>
                        </button>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="py-6 text-center text-slate-400">Belum ada data pengguna.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <!-- MOBILE CARD LIST (below md) -->
          <div class="md:hidden divide-y divide-slate-100 dark:divide-slate-800">
            @forelse ($pengguna as $item)
              <div class="py-3.5 flex items-start gap-3">
                <span class="w-9 h-9 rounded-full bg-blue-100 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center text-sm font-semibold shrink-0">
                  {{ strtoupper(substr($item->nama, 0, 1)) }}
                </span>
                <div class="flex-1 min-w-0">
                  <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                      <p class="font-medium text-slate-700 dark:text-slate-200 truncate">{{ $item->nama }}</p>
                      <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $item->username }}</p>
                    </div>
                    <div class="flex items-center gap-1 shrink-0">
                      <button type="button"
                        onclick="document.getElementById('modalEdit{{ $item->id }}').classList.remove('hidden')"
                        class="text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-white/5"
                        title="Edit">
                        <i class='bx bx-edit text-lg'></i>
                      </button>
                      <button type="button"
                        onclick="document.getElementById('modalHapus{{ $item->id }}').classList.remove('hidden')"
                        class="text-slate-400 hover:text-red-500 p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-white/5"
                        title="Hapus">
                        <i class='bx bx-trash text-lg'></i>
                      </button>
                    </div>
                  </div>
                  <div class="flex items-center flex-wrap gap-1.5 mt-2">
                    <span class="{{ $item->role === 'super_admin' ? 'bg-purple-100 dark:bg-purple-500/20 text-purple-700 dark:text-purple-400' : 'bg-blue-100 dark:bg-blue-500/20 text-blue-700 dark:text-blue-400' }} text-[11px] px-2 py-0.5 rounded-full font-medium">
                      {{ $item->role === 'super_admin' ? 'Super Admin' : 'Admin' }}
                    </span>
                    <span class="{{ $item->status === 'Aktif' ? 'bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400' }} text-[11px] px-2 py-0.5 rounded-full font-medium">
                      {{ $item->status }}
                    </span>
                  </div>
                  <p class="text-[11px] text-slate-400 mt-1.5">Login terakhir: {{ $item->last_login?->diffForHumans() ?? 'Belum pernah' }}</p>
                </div>
              </div>
            @empty
              <p class="py-6 text-center text-slate-400 text-sm">Belum ada data pengguna.</p>
            @endforelse
          </div>

          <div class="mt-4 overflow-x-auto">
            {{ $pengguna->links() }}
          </div>
        </div>
      </section>
    </main>

  </div>

</div>

<!-- MODAL TAMBAH PENGGUNA -->
<div id="modalTambah" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
  <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-md p-6">
    <h3 class="font-semibold text-slate-800 dark:text-white mb-4">Tambah Pengguna</h3>
    <form action="{{ route('pengguna.store') }}" method="POST" class="space-y-3">
      @csrf
      <div>
        <label class="text-xs text-slate-500 dark:text-slate-400">Nama</label>
        <input type="text" name="nama" required class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm mt-1" value="{{ old('nama') }}">
      </div>
      <div>
        <label class="text-xs text-slate-500 dark:text-slate-400">Username</label>
        <input type="text" name="username" required class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm mt-1" value="{{ old('username') }}">
      </div>
      <div>
        <label class="text-xs text-slate-500 dark:text-slate-400">Password</label>
        <input type="password" name="password" required class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm mt-1">
      </div>
      <div>
        <label class="text-xs text-slate-500 dark:text-slate-400">Role</label>
        <select name="role" required class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm mt-1">
          <option value="admin">Admin</option>
          <option value="super_admin">Super Admin</option>
        </select>
      </div>
      <div>
        <label class="text-xs text-slate-500 dark:text-slate-400">Status</label>
        <select name="status" required class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm mt-1">
          <option value="Aktif">Aktif</option>
          <option value="Nonaktif">Nonaktif</option>
        </select>
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-3.5 py-2 text-sm rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5">Batal</button>
        <button type="submit" class="px-3.5 py-2 text-sm rounded-lg bg-blue-600 text-white hover:bg-blue-700">Simpan</button>
      </div>
    </form>
  </div>
</div>

@foreach ($pengguna as $item)
  <!-- MODAL EDIT PENGGUNA #{{ $item->id }} -->
  <div id="modalEdit{{ $item->id }}" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
    <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-md p-6">
      <h3 class="font-semibold text-slate-800 dark:text-white mb-4">Edit Pengguna</h3>
      <form action="{{ route('pengguna.update', $item->id) }}" method="POST" class="space-y-3">
        @csrf
        @method('PUT')
        <div>
          <label class="text-xs text-slate-500 dark:text-slate-400">Nama</label>
          <input type="text" name="nama" required class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm mt-1" value="{{ $item->nama }}">
        </div>
        <div>
          <label class="text-xs text-slate-500 dark:text-slate-400">Username</label>
          <input type="text" name="username" required class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm mt-1" value="{{ $item->username }}">
        </div>
        <div>
          <label class="text-xs text-slate-500 dark:text-slate-400">
            Password lama
            <span class="text-slate-400">
              {{ (auth()->user()?->role === 'super_admin' && auth()->id() !== $item->id) ? '(opsional untuk super admin)' : '(wajib jika ganti password)' }}
            </span>
          </label>
          <div class="relative mt-1">
            <input id="editPasswordLama{{ $item->id }}" type="password" name="password_lama" class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg pl-3 pr-10 py-2 text-sm">
            <button type="button" onclick="togglePasswordVisibility('editPasswordLama{{ $item->id }}', this)" class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200" aria-label="Lihat password lama">
              <i class='bx bx-show text-lg'></i>
            </button>
          </div>
          @error('password_lama')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
          @enderror
        </div>
        <div>
          <label class="text-xs text-slate-500 dark:text-slate-400">Password baru <span class="text-slate-400">(kosongkan jika tidak diubah)</span></label>
          <div class="relative mt-1">
            <input id="editPasswordBaru{{ $item->id }}" type="password" name="password" oninput="syncOldPasswordRequired({{ $item->id }})" class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg pl-3 pr-10 py-2 text-sm">
            <button type="button" onclick="togglePasswordVisibility('editPasswordBaru{{ $item->id }}', this)" class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200" aria-label="Lihat password baru">
              <i class='bx bx-show text-lg'></i>
            </button>
          </div>
          @error('password')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
          @enderror
        </div>
        <div>
          <label class="text-xs text-slate-500 dark:text-slate-400">Role</label>
          <select name="role" required class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm mt-1">
            <option value="admin" {{ $item->role === 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="super_admin" {{ $item->role === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
          </select>
        </div>
        <div>
          <label class="text-xs text-slate-500 dark:text-slate-400">Status</label>
          <select name="status" required class="w-full border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 rounded-lg px-3 py-2 text-sm mt-1">
            <option value="Aktif" {{ $item->status === 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Nonaktif" {{ $item->status === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
          </select>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" onclick="document.getElementById('modalEdit{{ $item->id }}').classList.add('hidden')" class="px-3.5 py-2 text-sm rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5">Batal</button>
          <button type="submit" class="px-3.5 py-2 text-sm rounded-lg bg-blue-600 text-white hover:bg-blue-700">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL HAPUS PENGGUNA #{{ $item->id }} -->
  <div id="modalHapus{{ $item->id }}" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">
    <div class="bg-white dark:bg-slate-900 rounded-xl w-full max-w-sm p-6 text-center">
      <div class="w-12 h-12 rounded-full bg-red-100 dark:bg-red-500/20 text-red-500 flex items-center justify-center mx-auto mb-3">
        <i class='bx bx-trash text-2xl'></i>
      </div>
      <h3 class="font-semibold text-slate-800 dark:text-white mb-1">Hapus Pengguna?</h3>
      <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">
        Akun <span class="font-medium text-slate-700 dark:text-slate-200">{{ $item->nama }}</span> akan dihapus permanen dan tidak bisa dikembalikan.
      </p>
      <form action="{{ route('pengguna.destroy', $item->id) }}" method="POST" class="flex justify-center gap-2">
        @csrf
        @method('DELETE')
        <button type="button" onclick="document.getElementById('modalHapus{{ $item->id }}').classList.add('hidden')" class="px-3.5 py-2 text-sm rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5">Batal</button>
        <button type="submit" class="px-3.5 py-2 text-sm rounded-lg bg-red-500 text-white hover:bg-red-600">Ya, Hapus</button>
      </form>
    </div>
  </div>
@endforeach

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
  
  function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (!input) return;

    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';

    if (icon) {
      icon.classList.toggle('bx-show', !isHidden);
      icon.classList.toggle('bx-hide', isHidden);
    }
  }

  function syncOldPasswordRequired(id) {
    const newPass = document.getElementById('editPasswordBaru' + id);
    const oldPass = document.getElementById('editPasswordLama' + id);
    if (!newPass || !oldPass) return;

    const isSuperAdmin = @json(auth()->user()?->role === 'super_admin');
    const isSelf = @json(auth()->id()) === id;
    oldPass.required = newPass.value.trim().length > 0 && !(isSuperAdmin && !isSelf);
  }

  function openEditModal(id) {
    const modal = document.getElementById('modalEdit' + id);
    if (!modal) return;
    modal.classList.remove('hidden');
    syncOldPasswordRequired(id);
  }
</script>

</body>
</html>