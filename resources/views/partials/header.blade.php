@php
  use Illuminate\Support\Facades\Auth;
  use Illuminate\Support\Facades\Storage;
  use App\Models\SgNotification;

  $user = Auth::user();

  $userAvatar = $user?->avatar
      ? Storage::url($user->avatar)
      : asset('assets/images/profile/user-1.jpg');

  $userRole = $user->is_admin ? 'Administrator' : 'User';

  $notifications = SgNotification::query()
    ->forUser($user)
    ->select('sg_notifications.*')
    ->selectRaw(
      'EXISTS(SELECT 1 FROM sg_notification_reads r WHERE r.notification_id = sg_notifications.id AND r.user_id = ?) AS is_read_for_me',
      [$user->id]
    )
    ->orderByDesc('created_at')
    ->limit(4)
    ->get();

  $notifUnread = SgNotification::query()
    ->forUser($user)
    ->whereRaw(
      'NOT EXISTS(SELECT 1 FROM sg_notification_reads r WHERE r.notification_id = sg_notifications.id AND r.user_id = ?)',
      [$user->id]
    )
    ->count();
@endphp

<header class="app-header" style="position:relative; z-index:1050;">
  <nav class="navbar navbar-expand-lg navbar-light px-3">
    <ul class="navbar-nav">
      <li class="nav-item">
        <button id="btnSidebarToggle" type="button"
                class="btn btn-outline-secondary btn-sm"
                title="Kecilkan/Perbesar Sidebar"
                aria-label="Toggle sidebar"
                style="pointer-events:auto;">
          <i class="ti ti-layout-sidebar-left-collapse"></i>
        </button>

        <script>
          (function(){
            const btn = document.getElementById('btnSidebarToggle');
            if(!btn) return;

            btn.addEventListener('click', function(e){
              e.preventDefault();
              e.stopPropagation();

              if (typeof window.sgToggleSidebar === 'function'){
                window.sgToggleSidebar();
                return;
              }

              const root = document.documentElement;
              const k = 'sg-mini';
              const mini = !root.classList.contains(k);
              root.classList.toggle(k, mini);
              try{ localStorage.setItem(k, mini ? '1':'0'); }catch(err){}
            });
          })();
        </script>
      </li>
    </ul>

    <div class="ms-3 fw-semibold">Dashboard Monitoring & Kontrol Rumah Hijau Otomatis</div>

    <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
      <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end gap-2">

        <li class="nav-item d-none d-md-flex align-items-center text-muted small">
          <i class="ti ti-clock me-2"></i>
          <span id="sg-clock">--:--:--</span> WIB
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link nav-icon-hover position-relative" href="javascript:void(0)" id="notifMenu"
             role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="ti ti-bell" style="font-size:20px;"></i>

            <span id="sg-notif-badge"
                  class="badge rounded-pill bg-danger position-absolute top-0 start-100 translate-middle p-1 {{ $notifUnread > 0 ? '' : 'd-none' }}">
              <span class="visually-hidden">unread notifications</span>
            </span>
          </a>

          <div class="dropdown-menu dropdown-menu-end dropdown-menu-notif p-0" aria-labelledby="notifMenu" style="min-width:320px;">
            <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
              <div class="fw-semibold">Notifikasi</div>
              <a href="{{ route('notifications.index') }}" class="small text-decoration-none">Lihat semua</a>
            </div>

            <div id="sg-notif-list">
              @forelse($notifications as $n)
                @php $isRead = (bool)($n->is_read_for_me ?? false); @endphp

                <div class="dropdown-item d-flex justify-content-between align-items-start {{ $isRead ? '' : 'bg-light' }}">
                  <div>
                    <div class="fw-semibold">{{ $n->title }}</div>
                    <div class="small text-muted">{{ $n->created_at->diffForHumans() }}</div>
                  </div>

                  @unless($isRead)
                    <a href="{{ route('notifications.go', $n->id) }}"
                       class="badge bg-primary-subtle text-primary border border-primary-subtle text-decoration-none">
                      Baru
                    </a>
                  @endunless
                </div>
              @empty
                <div class="p-3 text-muted small">Belum ada notifikasi.</div>
              @endforelse
            </div>
          </div>
        </li>

        <li class="nav-item dropdown d-flex align-items-center">
          <a class="nav-link d-flex align-items-center gap-2" href="javascript:void(0)"
             id="profileMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="{{ $userAvatar }}" alt="user-avatar" width="36" height="36"
                 class="rounded-circle" style="object-fit:cover;">
            <span class="user-meta d-none d-sm-flex flex-column text-start">
              <span class="user-name fw-semibold">{{ $user->name }}</span>
              <span class="user-role small text-muted">{{ $userRole }}</span>
            </span>
            <i class="ti ti-chevron-down d-none d-sm-inline"></i>
          </a>

          <div class="dropdown-menu dropdown-menu-end" aria-labelledby="profileMenu" style="min-width:260px;">
            <div class="px-3 py-2 border-bottom">
              <div class="d-flex align-items-center gap-2">
                <img src="{{ $userAvatar }}" alt="user-avatar" width="40" height="40"
                     class="rounded-circle border" style="object-fit:cover;">
                <div>
                  <div class="fw-semibold">{{ $user->name }}</div>
                  <div class="small text-muted">{{ $user->email }}</div>
                </div>
              </div>
              <span class="badge bg-primary-subtle text-primary mt-2">{{ $userRole }}</span>
            </div>

            <a class="dropdown-item" href="{{ route('profile.index') }}">
              <i class="ti ti-user me-2"></i> Profil
            </a>
            <a class="dropdown-item" href="{{ route('profile.settings') }}">
              <i class="ti ti-settings me-2"></i> Pengaturan Akun
            </a>

            <a class="dropdown-item" href="{{ route('notifications.index') }}">
              <i class="ti ti-bell me-2"></i> Notifikasi
            </a>

            <div><hr class="dropdown-divider"></div>
            <a href="#" class="dropdown-item text-danger d-flex align-items-center"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
               <i class="ti ti-logout me-2"></i> Keluar
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
              @csrf
            </form>
          </div>
        </li>
      </ul>
    </div>
  </nav>
</header>

@include('partials.stale-alert')

@push('scripts')
<script>
  (function(){
    const el=document.getElementById('sg-clock');
    function tick(){
      const now=new Date();
      if(el) el.textContent = now.toLocaleTimeString('id-ID',{hour12:false,timeZone:'Asia/Jakarta'});
    }
    tick(); setInterval(tick,1000);
  })();
</script>
@endpush
