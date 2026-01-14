@extends('layouts.master')
@section('title', 'Notifikasi - Smart Greenhouse')

@section('content')
<div class="row g-3">
  <div class="col-12">
    <div class="card sg-card">
      <div class="card-body">

        @php
          $unreadOnly = request()->boolean('unread');

          $p = $notifications;
          $cur = method_exists($p,'currentPage') ? $p->currentPage() : 1;
          $last = method_exists($p,'lastPage') ? $p->lastPage() : 1;

          $hasPrev = $cur > 1;
          $hasNext = $cur < $last;

          $prevUrl = $hasPrev ? $p->previousPageUrl() : '#';
          $nextUrl = $hasNext ? $p->nextPageUrl() : '#';

          if($unreadOnly){
            $prevUrl = $hasPrev ? $p->appends(['unread'=>1])->previousPageUrl() : '#';
            $nextUrl = $hasNext ? $p->appends(['unread'=>1])->nextPageUrl() : '#';
          }

          $total = method_exists($p,'total') ? $p->total() : null;
        @endphp

        <div class="d-flex justify-content-between align-items-start mb-3">
          <div class="d-flex align-items-start gap-2">
            <span class="sg-ic sg-ic-soft"><i class="ti ti-bell"></i></span>
            <div class="pt-1">
              <h5 class="card-title fw-semibold mb-1">Log Notifikasi</h5>
              <div class="text-muted small">
                Riwayat pesan sistem & peringatan. {{ $unreadOnly ? 'Menampilkan: unread saja.' : 'Menampilkan: semua pesan.' }}
              </div>
            </div>
          </div>

          <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary sg-btn sg-pillbtn">
              <i class="ti ti-arrow-left me-1"></i> Kembali
            </a>

            <div class="sg-seg" role="group" aria-label="filter-notifikasi">
              <a href="{{ route('notifications.index') }}" class="{{ $unreadOnly ? '' : 'is-active' }}">
                <i class="ti ti-inbox"></i> Semua
              </a>
              <a href="{{ route('notifications.index', ['unread'=>1]) }}" class="{{ $unreadOnly ? 'is-active' : '' }}">
                <i class="ti ti-mail-unread"></i> Unread
              </a>
            </div>

            <form method="POST" action="{{ route('notifications.readAll') }}" class="mb-0">
              @csrf
              <button class="btn btn-sm btn-primary sg-btn sg-pillbtn">
                <i class="ti ti-checks me-1"></i> Tandai Semua Dibaca
              </button>
            </form>
          </div>
        </div>

        @if($notifications->count() === 0)
          <div class="text-muted text-center py-5">
            <div class="d-inline-flex align-items-center gap-2">
              <span class="sg-ic"><i class="ti ti-bell-off"></i></span>
              <span>Belum ada notifikasi.</span>
            </div>
          </div>
        @else
          <div class="list-group list-group-flush sg-list">

            @foreach($notifications as $n)
              @php
                $isRead = (bool)($n->is_read_for_me ?? false);
                $level = strtolower($n->level ?? 'info');

                $map = [
                  'danger'  => ['bg'=>'#DC3545', 'ic'=>'ti ti-alert-triangle', 'icColor'=>'#DC3545', 'label'=>'DANGER'],
                  'warning' => ['bg'=>'#F59E0B', 'ic'=>'ti ti-alert-circle',  'icColor'=>'#F59E0B', 'label'=>'WARNING'],
                  'success' => ['bg'=>'#22C55E', 'ic'=>'ti ti-circle-check',  'icColor'=>'#22C55E', 'label'=>'SUCCESS'],
                  'info'    => ['bg'=>'#3B82F6', 'ic'=>'ti ti-info-circle',   'icColor'=>'#3B82F6', 'label'=>'INFO'],
                  'primary' => ['bg'=>'#3B82F6', 'ic'=>'ti ti-info-circle',   'icColor'=>'#3B82F6', 'label'=>'INFO'],
                ];
                $cfg = $map[$level] ?? $map['info'];
              @endphp

              <div class="list-group-item sg-item">
                <div class="sg-item-left">
                  <span class="sg-ava" style="color: {{ $cfg['icColor'] }};">
                    <i class="{{ $cfg['ic'] }}"></i>
                  </span>

                  <div class="min-w-0">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                      <span class="badge sg-level" style="background: {{ $cfg['bg'] }}; color:#fff;">
                        {{ $cfg['label'] }}
                      </span>

                      <div class="fw-semibold text-truncate sg-title" title="{{ $n->title }}">
                        {{ $n->title }}
                      </div>

                      @if(!$isRead)
                        <span class="badge sg-unread">
                          <span class="dot"></span> UNREAD
                        </span>
                      @endif
                    </div>

                    <div class="text-muted small mt-1">
                      <i class="ti ti-clock me-1"></i>{{ $n->created_at->format('d M Y H:i') }} WIB
                    </div>

                    <div class="mt-2 sg-msg">
                      {{ $n->message }}
                    </div>
                  </div>
                </div>

                <div class="sg-item-right">
                  @if(!$isRead)
                    <form method="POST" action="{{ route('notifications.read', $n->id) }}" class="mb-0">
                      @csrf
                      <button class="btn btn-sm btn-outline-success sg-btn">
                        <i class="ti ti-check me-1"></i> Tandai
                      </button>
                    </form>
                  @endif
                </div>
              </div>
            @endforeach

          </div>
          <div class="sg-footnote mt-3">
            <span class="text-muted small">
              @if($total !== null)
                Total: <b>{{ $total }}</b> notifikasi
              @else
                &nbsp;
              @endif
            </span>

            <div class="d-flex align-items-center gap-2">
              <div class="text-muted small me-2">Page {{ $cur }}</div>
              <div class="btn-group" role="group" aria-label="notif-pagination">
                <a class="btn btn-sm btn-outline-secondary sg-btn {{ $hasPrev ? '' : 'disabled' }}"
                   href="{{ $prevUrl }}">
                  <i class="ti ti-chevron-left"></i> Prev
                </a>
                <a class="btn btn-sm btn-outline-secondary sg-btn {{ $hasNext ? '' : 'disabled' }}"
                   href="{{ $nextUrl }}">
                  Next <i class="ti ti-chevron-right"></i>
                </a>
              </div>
            </div>
          </div>
        @endif

        <div class="text-muted small mt-2">
          <i class="ti ti-info-circle me-1"></i>
          Notifikasi baru akan otomatis muncul ketika sistem mencatat peringatan atau event penting.
        </div>

        <span id="sg-notif-latest" class="d-none">
          {{ (int)($notifications->max('id') ?? 0) }}
        </span>

        <span id="sg-notif-total" class="d-none">{{ (int)($total ?? 0) }}</span>

      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
  .sg-card{
    border: 1px solid rgba(15, 23, 42, .08);
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, .05);
    background: #fff;
  }

  .sg-ic{
    width: 34px; height: 34px;
    display:inline-flex; align-items:center; justify-content:center;
    border-radius: 10px;
    background: rgba(13, 110, 253, .08);
    color: rgba(13, 110, 253, .95);
    flex: 0 0 auto;
  }
  .sg-ic-soft{
    background: rgba(99, 102, 241, .10);
    color: rgba(99, 102, 241, .95);
  }

  .sg-footnote{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap: .75rem;
    margin-top: .55rem;
    padding-top: .65rem;
    border-top: 1px dashed rgba(15,23,42,.10);
  }

  .sg-btn{
    border-radius: 10px !important;
    padding: 8px 12px;
    font-weight: 800;
  }
  .sg-pillbtn{
    border-radius: 999px !important;
  }

  .sg-seg{
    display:inline-flex;
    border: 1px solid rgba(15,23,42,.10);
    border-radius: 999px;
    overflow:hidden;
    background: #fff;
  }
  .sg-seg a{
    padding: 8px 12px;
    font-size: .85rem;
    font-weight: 900;
    text-decoration:none;
    color: rgba(15,23,42,.80);
    border-right: 1px solid rgba(15,23,42,.08);
    display:inline-flex;
    align-items:center;
    gap:6px;
  }
  .sg-seg a:last-child{ border-right: 0; }
  .sg-seg a:hover{ background: rgba(13,110,253,.04); }
  .sg-seg a.is-active{
    background: rgba(13,110,253,.10);
    color: rgba(15,23,42,.90);
  }

  /* list */
  .sg-list .sg-item{
    border: 0;
    border-top: 1px solid rgba(15,23,42,.06);
    padding: 14px 14px;
    display:flex;
    gap: 12px;
    align-items:flex-start;
    justify-content:space-between;
    transition: background-color .15s ease;
  }
  .sg-list .sg-item:first-child{ border-top: 0; }
  .sg-list .sg-item:hover{ background: rgba(13,110,253,.03); }

  .sg-item-left{
    display:flex;
    align-items:flex-start;
    gap: 12px;
    min-width:0;
    flex: 1 1 auto;
  }
  .sg-item-right{ flex: 0 0 auto; }

  .sg-ava{
    width: 34px; height: 34px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    border-radius: 12px;
    background: rgba(15,23,42,.04);
    border: 1px solid rgba(15,23,42,.08);
    box-shadow: 0 8px 16px rgba(15,23,42,.05);
    flex: 0 0 auto;
  }

  .sg-level{
    border-radius: 999px;
    padding: 6px 10px;
    font-weight: 900;
    letter-spacing: .12px;
  }

  .sg-title{
    max-width: 740px;
    white-space: nowrap;
    overflow:hidden;
    text-overflow: ellipsis;
    color: rgba(15,23,42,.92);
  }

  .sg-msg{
    color: rgba(15,23,42,.88);
    line-height: 1.45;
  }

  .sg-unread{
    border-radius: 999px;
    padding: 6px 10px;
    font-weight: 900;
    background: rgba(245,158,11,.12);
    border: 1px solid rgba(245,158,11,.22);
    color: rgba(161,98,7,.98);
    display:inline-flex;
    align-items:center;
    gap:6px;
  }
  .sg-unread .dot{
    width: 7px; height: 7px;
    border-radius: 999px;
    background: rgba(245,158,11,1);
    box-shadow: 0 0 0 6px rgba(245,158,11,.16);
  }

  @media (max-width: 768px){
    .sg-title{ max-width: 260px; }
    .sg-item-right{ margin-top: 2px; }
  }
</style>
@endpush


@push('scripts')
<script>
(function(){
  const latestEl = document.getElementById('sg-notif-latest');
  if(!latestEl) return;

  let lastLatest = Number(latestEl.textContent || 0);
  let busy = false;

  async function checkNewNotif(){
    if (busy) return;
    busy = true;

    try{
      const url = "{{ route('notifications.poll') }}" + "?t=" + Date.now();

      const res = await fetch(url, {
        cache: 'no-store',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json',
          'X-SG-Silent': '1'
        }
      });

      const ct = (res.headers.get('content-type') || '').toLowerCase();
      if(!res.ok || !ct.includes('application/json')) return;

      const data = await res.json();
      const latestFromServer = Number(data.latest_id || 0);

      if (latestFromServer > lastLatest) {
        window.location.reload();
      }

    } catch(e){

    } finally {
      busy = false;
    }
  }

  document.addEventListener('DOMContentLoaded', function(){
    setInterval(checkNewNotif, 5000);
  });
})();
</script>
@endpush
