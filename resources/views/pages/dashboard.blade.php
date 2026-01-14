
@extends('layouts.master')
@section('title', 'Dashboard - Smart Greenhouse')

@section('content')
@php $READONLY = auth()->check() && !auth()->user()->is_admin; @endphp

@if($READONLY)
  <div class="alert alert-info mb-3">
    Anda login sebagai <b>User</b>. Semua menu dapat dibuka, namun fitur kontrol perangkat hanya tersedia untuk <b>Admin</b>.
  </div>
@endif

<div class="row g-3">

  <div class="col-xl-3 col-md-6">
    <div class="card h-100 sg-card sg-card-foot sg-clickcard">
      <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <div class="d-flex align-items-start gap-2">
            <span class="sg-ic"><i class="ti ti-temperature"></i></span>
            <div class="pt-1">
              <h6 class="mb-1">Suhu</h6>
              <div class="text-muted small">Suhu udara terkini</div>
            </div>
          </div>
        </div>

        <div id="gauge-suhu-dash" class="mb-2"></div>

        <div class="sg-gauge-badges">
          <span class="badge sg-pill sg-pill-fan" id="status-fan">Kipas: --</span>
        </div>

        <div class="sg-footnote mt-auto">
          <span class="sg-live" id="live-suhu">
            <span class="sg-live-dot"></span>
            <span class="sg-live-text">Realtime</span>
          </span>
        </div>
      </div>

      <a class="stretched-link" href="{{ route('suhu') }}" title="Lihat detail Suhu" aria-label="Lihat detail Suhu"></a>
    </div>
  </div>

  <div class="col-xl-3 col-md-6">
    <div class="card h-100 sg-card sg-card-foot sg-clickcard">
      <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <div class="d-flex align-items-start gap-2">
            <span class="sg-ic"><i class="ti ti-droplet"></i></span>
            <div class="pt-1">
              <h6 class="mb-1">Kelembapan Udara</h6>
              <div class="text-muted small">Pembacaan sensor DHT22</div>
            </div>
          </div>
        </div>

        <div id="gauge-humid-dash" class="mb-2"></div>

        <div class="sg-gauge-badges">
          <span class="badge sg-pill sg-pill-chip" id="badge-dht22">
            <i class="ti ti-cpu me-1"></i> DHT22
          </span>
        </div>

        <div class="sg-footnote mt-auto">
          <span class="sg-live" id="live-humid">
            <span class="sg-live-dot"></span>
            <span class="sg-live-text">Realtime</span>
          </span>
        </div>
      </div>

      <a class="stretched-link" href="{{ route('suhu') }}" title="Lihat detail Kelembapan Udara" aria-label="Lihat detail Kelembapan Udara"></a>
    </div>
  </div>

  <div class="col-xl-3 col-md-6">
    <div class="card h-100 sg-card sg-card-foot sg-clickcard">
      <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <div class="d-flex align-items-start gap-2">
            <span class="sg-ic sg-ic-lamp"><i class="ti ti-bulb"></i></span>
            <div class="pt-1">
              <h6 class="mb-1">Cahaya</h6>
              <div class="text-muted small">Intensitas cahaya (lux)</div>
            </div>
          </div>
        </div>

        <div id="gauge-cahaya-dash" class="mb-2"></div>

        <div class="sg-gauge-badges">
          <span class="badge sg-pill sg-pill-lamp" id="status-lamp">Lampu: --</span>
        </div>

        <div class="sg-footnote mt-auto">
          <span class="sg-live" id="live-cahaya">
            <span class="sg-live-dot"></span>
            <span class="sg-live-text">Realtime</span>
          </span>
        </div>
      </div>

      <a class="stretched-link" href="{{ route('cahaya') }}" title="Lihat detail Cahaya" aria-label="Lihat detail Cahaya"></a>
    </div>
  </div>

  <div class="col-xl-3 col-md-6">
    <div class="card h-100 sg-card sg-card-foot sg-clickcard">
      <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <div class="d-flex align-items-start gap-2">
            <span class="sg-ic sg-ic-soil"><i class="ti ti-plant-2"></i></span>
            <div class="pt-1">
              <h6 class="mb-1">Kelembapan Tanah</h6>
              <div class="text-muted small">Kadar air tanah</div>
            </div>
          </div>
        </div>

        <div id="gauge-klemb-dash" class="mb-2"></div>

        <div class="sg-gauge-badges">
          <span class="badge sg-pill sg-pill-pump" id="status-pump">Pompa: --</span>
        </div>

        <div class="sg-footnote mt-auto">
          <span class="sg-live" id="live-soil">
            <span class="sg-live-dot"></span>
            <span class="sg-live-text">Realtime</span>
          </span>
        </div>
      </div>

      <a class="stretched-link" href="{{ route('kelembapan') }}" title="Lihat detail Kelembapan Tanah" aria-label="Lihat detail Kelembapan Tanah"></a>
    </div>
  </div>

  <div class="col-12 col-xl-8">
    <div class="card h-100 sg-card">
      <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="d-flex align-items-center gap-2">
            <span class="sg-ic"><i class="ti ti-activity"></i></span>
            <h6 class="mb-0">Aktivitas terakhir</h6>
          </div>
          <a href="{{ route('activity') }}" class="btn btn-sm btn-outline-primary sg-btn-soft">
            <i class="ti ti-list-details me-1"></i> Lihat Semua
          </a>
        </div>

        <ul class="sg-timeline list-unstyled mb-0" id="audit-timeline">
          <li class="text-muted text-center py-3" id="audit-timeline-empty">Belum ada aktivitas audit.</li>
        </ul>

        <div class="sg-footnote mt-auto">
          <span class="d-inline-flex align-items-center gap-2">
            <span class="sg-ic sg-ic-mini sg-ic-info"><i class="ti ti-info-circle"></i></span>
            <span class="text-muted small">
              <b class="text-primary">Realtime</b> • aktivitas terbaru akan muncul otomatis saat ada perubahan kontrol.
            </span>
          </span>
        </div>

      </div>
    </div>
  </div>

  <div class="col-12 col-xl-4">
    <div class="card h-100 sg-card" data-sg-control="1">
      <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
          <div class="d-flex align-items-start gap-2">
            <span class="sg-ic"><i class="ti ti-adjustments-horizontal"></i></span>
            <div class="pt-1">
              <h6 class="mb-1">Kontrol Perangkat</h6>
              <div class="text-muted small">Kipas • Lampu • Pompa</div>
            </div>
          </div>
        </div>

        <ul class="nav nav-tabs sg-tabs mt-2 sg-tabs-themed sg-tab-fan" id="dashControlTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-fan" data-bs-toggle="tab" data-bs-target="#pane-fan" type="button" role="tab" data-sg-tab="fan">
              <i class="ti ti-wind me-1"></i> Kipas
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-lamp" data-bs-toggle="tab" data-bs-target="#pane-lamp" type="button" role="tab" data-sg-tab="lamp">
              <i class="ti ti-bulb me-1"></i> Lampu
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-pump" data-bs-toggle="tab" data-bs-target="#pane-pump" type="button" role="tab" data-sg-tab="pump">
              <i class="ti ti-droplet-filled me-1"></i> Pompa
            </button>
          </li>
        </ul>

        <div class="tab-content pt-3 flex-grow-1" id="dashControlTabsContent">

          <div class="tab-pane fade show active" id="pane-fan" role="tabpanel" aria-labelledby="tab-fan">
            @if(!$READONLY)
              <div class="row g-3 align-items-center">
                <div class="col-12 d-flex justify-content-between align-items-center">
                  <span class="text-muted small">Status</span>
                  <span class="badge sg-pill sg-pill-fan" id="dash-fan-pill">--</span>
                </div>

                <div class="col-12">
                  <label class="form-label mb-1">Mode</label>
                  <div class="btn-group w-100" role="group">
                    <input type="radio" class="btn-check" name="dashModeFan" id="dashModeFanAuto" autocomplete="off">
                    <label class="btn btn-outline-success sg-btn-compact" for="dashModeFanAuto"><i class="ti ti-robot me-1"></i>Auto</label>

                    <input type="radio" class="btn-check" name="dashModeFan" id="dashModeFanManual" autocomplete="off">
                    <label class="btn btn-outline-secondary sg-btn-compact" for="dashModeFanManual"><i class="ti ti-hand-click me-1"></i>Manual</label>
                  </div>
                </div>

                <div class="col-12 d-none" id="dashFanManualGroup">
                  <div class="d-flex justify-content-between align-items-center">
                    <label class="form-label mb-0">Override</label>
                    <div class="form-check form-switch m-0">
                      <input class="form-check-input" type="checkbox" role="switch" id="dashFanManualSwitch">
                      <label class="form-check-label small" for="dashFanManualSwitch" id="dashFanManualLabel">OFF</label>
                    </div>
                  </div>
                </div>

                <div class="col-12">
                  <div class="d-flex justify-content-between align-items-end mb-1">
                    <label for="dashFanThresh" class="form-label mb-0">Threshold</label>
                    <span class="text-muted small"><i class="ti ti-thermometer me-1"></i>°C</span>
                  </div>
                  <input type="range" class="form-range" min="20" max="40" step="0.5" id="dashFanThresh">
                </div>
              </div>
            @else
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small">Status</span>
                <span class="badge sg-pill sg-pill-fan" id="dash-fan-pill">--</span>
              </div>
              <ul class="list-group list-group-flush sg-compact-list">
                <li class="list-group-item d-flex justify-content-between px-0">
                  <span class="text-muted small">Mode</span><span id="dashFanROMode" class="fw-semibold">-</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                  <span class="text-muted small">Override</span><span id="dashFanROManual" class="fw-semibold">-</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                  <span class="text-muted small">Threshold</span><span><span id="dashFanROThresh" class="fw-semibold">-</span> °C</span>
                </li>
              </ul>
              <div class="alert alert-info mt-3 mb-0 py-2">Mode <b>Read-only</b>: akun User hanya dapat melihat status.</div>
            @endif
          </div>

          <div class="tab-pane fade" id="pane-lamp" role="tabpanel" aria-labelledby="tab-lamp">
            @if(!$READONLY)
              <div class="row g-3 align-items-center">
                <div class="col-12 d-flex justify-content-between align-items-center">
                  <span class="text-muted small">Status</span>
                  <span class="badge sg-pill sg-pill-lamp" id="dash-lamp-pill">--</span>
                </div>

                <div class="col-12">
                  <label class="form-label mb-1">Mode</label>
                  <div class="btn-group w-100" role="group">
                    <input type="radio" class="btn-check" name="dashModeLamp" id="dashModeLampAuto" autocomplete="off">
                    <label class="btn btn-outline-success sg-btn-compact" for="dashModeLampAuto"><i class="ti ti-robot me-1"></i>Auto</label>

                    <input type="radio" class="btn-check" name="dashModeLamp" id="dashModeLampManual" autocomplete="off">
                    <label class="btn btn-outline-secondary sg-btn-compact" for="dashModeLampManual"><i class="ti ti-hand-click me-1"></i>Manual</label>
                  </div>
                </div>

                <div class="col-12 d-none" id="dashLampManualGroup">
                  <div class="d-flex justify-content-between align-items-center">
                    <label class="form-label mb-0">Override</label>
                    <div class="form-check form-switch m-0">
                      <input class="form-check-input" type="checkbox" role="switch" id="dashLampManualSwitch">
                      <label class="form-check-label small" for="dashLampManualSwitch" id="dashLampManualLabel">OFF</label>
                    </div>
                  </div>
                </div>

                <div class="col-12">
                  <div class="d-flex justify-content-between align-items-end mb-1">
                    <label for="dashLampThresh" class="form-label mb-0">Threshold</label>
                    <span class="text-muted small"><i class="ti ti-sun me-1"></i>lux</span>
                  </div>
                  <input type="range" class="form-range" min="0" max="1000" step="10" id="dashLampThresh">
                </div>
              </div>
            @else
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small">Status</span>
                <span class="badge sg-pill sg-pill-lamp" id="dash-lamp-pill">--</span>
              </div>
              <ul class="list-group list-group-flush sg-compact-list">
                <li class="list-group-item d-flex justify-content-between px-0">
                  <span class="text-muted small">Mode</span><span id="dashLampROMode" class="fw-semibold">-</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                  <span class="text-muted small">Override</span><span id="dashLampROManual" class="fw-semibold">-</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                  <span class="text-muted small">Threshold</span><span><span id="dashLampROThresh" class="fw-semibold">-</span> lux</span>
                </li>
              </ul>
              <div class="alert alert-info mt-3 mb-0 py-2">Mode <b>Read-only</b>: akun User hanya dapat melihat status.</div>
            @endif
          </div>

          <div class="tab-pane fade" id="pane-pump" role="tabpanel" aria-labelledby="tab-pump">
            @if(!$READONLY)
              <div class="row g-3 align-items-center">
                <div class="col-12 d-flex justify-content-between align-items-center">
                  <span class="text-muted small">Status</span>
                  <span class="badge sg-pill sg-pill-pump" id="dash-pump-pill">--</span>
                </div>

                <div class="col-12">
                  <label class="form-label mb-1">Mode</label>
                  <div class="btn-group w-100" role="group">
                    <input type="radio" class="btn-check" name="dashModePump" id="dashModePumpAuto" autocomplete="off">
                    <label class="btn btn-outline-success sg-btn-compact" for="dashModePumpAuto"><i class="ti ti-robot me-1"></i>Auto</label>

                    <input type="radio" class="btn-check" name="dashModePump" id="dashModePumpManual" autocomplete="off">
                    <label class="btn btn-outline-secondary sg-btn-compact" for="dashModePumpManual"><i class="ti ti-hand-click me-1"></i>Manual</label>
                  </div>
                </div>

                <div class="col-12 d-none" id="dashPumpManualGroup">
                  <div class="d-flex justify-content-between align-items-center">
                    <label class="form-label mb-0">Override</label>
                    <div class="form-check form-switch m-0">
                      <input class="form-check-input" type="checkbox" role="switch" id="dashPumpManualSwitch">
                      <label class="form-check-label small" for="dashPumpManualSwitch" id="dashPumpManualLabel">OFF</label>
                    </div>
                  </div>
                </div>

                <div class="col-12">
                  <div class="d-flex justify-content-between align-items-end mb-1">
                    <label for="dashPumpThresh" class="form-label mb-0">Threshold</label>
                    <span class="text-muted small"><i class="ti ti-percentage me-1"></i>%</span>
                  </div>
                  <input type="range" class="form-range" min="0" max="100" step="1" id="dashPumpThresh">
                </div>
              </div>
            @else
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small">Status</span>
                <span class="badge sg-pill sg-pill-pump" id="dash-pump-pill">--</span>
              </div>
              <ul class="list-group list-group-flush sg-compact-list">
                <li class="list-group-item d-flex justify-content-between px-0">
                  <span class="text-muted small">Mode</span><span id="dashPumpROMode" class="fw-semibold">-</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                  <span class="text-muted small">Override</span><span id="dashPumpROManual" class="fw-semibold">-</span>
                </li>
                <li class="list-group-item d-flex justify-content-between px-0">
                  <span class="text-muted small">Threshold</span><span><span id="dashPumpROThresh" class="fw-semibold">-</span> %</span>
                </li>
              </ul>
              <div class="alert alert-info mt-3 mb-0 py-2">Mode <b>Read-only</b>: akun User hanya dapat melihat status.</div>
            @endif
          </div>

        </div>

        <div class="sg-footnote mt-auto">
          <span class="d-inline-flex align-items-center gap-2">
            <span class="sg-ic sg-ic-mini sg-ic-info"><i class="ti ti-info-circle"></i></span>
            <span class="text-muted small">
              <b class="text-primary">Realtime</b> • kontrol & status diperbarui otomatis (polling 3 detik).
            </span>
          </span>
        </div>

      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="card sg-card sg-report-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
          <div class="d-flex align-items-start gap-2">
            <span class="sg-ic sg-ic-soft"><i class="ti ti-notes"></i></span>
            <div class="pt-1">
              <h6 class="mb-1">Laporan Singkat</h6>
              <div class="text-muted small">Ringkasan kondisi terbaru secara mudah dibaca.</div>
            </div>
          </div>

          @if(!$READONLY)
            <a href="{{ route('audit') }}" class="btn btn-sm btn-outline-secondary sg-btn-soft">
              <i class="ti ti-report me-1"></i> Audit
            </a>
          @endif
        </div>

        <div class="sg-report-wrap">
          <div class="sg-report-paragraph text-muted" id="mini-report-paragraph">
            Memuat laporan singkat...
          </div>

          <div class="sg-report-bullets">
            <ul class="mb-0" id="mini-report-bullets">
              <li>⏳ Menunggu data sensor & konfigurasi perangkat...</li>
            </ul>
          </div>

          <div class="sg-report-footer d-flex align-items-center justify-content-between flex-wrap gap-2 mt-3">
            <div class="text-muted small d-flex align-items-center gap-2">
              <span class="sg-dot-live"></span>
              <span>Update realtime</span>
            </div>
            <div class="text-muted small">
              Terakhir update: <span class="fw-semibold" id="mini-report-last">-</span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="card sg-card w-100">
      <div class="card-body">
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="sg-ic"><i class="ti ti-chart-line"></i></span>
          <h5 class="card-title fw-semibold mb-0">Tren Suhu</h5>
        </div>

        <div id="chart-suhu-dash" style="height:320px;">
          <div class="skeleton w-100 h-100 rounded-3"></div>
        </div>

                <div class="sg-footnote mt-2">
          <span class="text-muted small">
            <i class="ti ti-refresh me-1"></i> Update realtime
          </span>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="card sg-card w-100">
      <div class="card-body">
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="sg-ic"><i class="ti ti-chart-line"></i></span>
          <h5 class="card-title fw-semibold mb-0">Tren Kelembapan</h5>
        </div>

        <div id="chart-humid-dash" style="height:300px;">
          <div class="skeleton w-100 h-100 rounded-3"></div>
        </div>

        <div class="sg-footnote mt-2">
          <span class="text-muted small">
            <i class="ti ti-refresh me-1"></i> Update realtime
          </span>
        </div>

      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="card sg-card w-100">
      <div class="card-body">
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="sg-ic"><i class="ti ti-chart-line"></i></span>
          <h5 class="card-title fw-semibold mb-0">Tren Cahaya</h5>
        </div>

        <div id="chart-cahaya-dash" style="height:300px;">
          <div class="skeleton w-100 h-100 rounded-3"></div>
        </div>

        <div class="sg-footnote mt-2">
          <span class="text-muted small">
            <i class="ti ti-refresh me-1"></i> Update realtime
          </span>
        </div>

      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="card sg-card w-100">
      <div class="card-body">
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="sg-ic"><i class="ti ti-chart-line"></i></span>
          <h5 class="card-title fw-semibold mb-0">Tren Kelembapan Tanah</h5>
        </div>

        <div id="chart-soil-dash" style="height:300px;">
          <div class="skeleton w-100 h-100 rounded-3"></div>
        </div>

        <div class="sg-footnote mt-2">
          <span class="text-muted small">
            <i class="ti ti-refresh me-1"></i> Update realtime
          </span>
        </div>

      </div>
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
(function() {
  const READONLY = @json(auth()->check() && !auth()->user()->is_admin);

  if (typeof createGauge !== 'function') {
    console.error('Helper createGauge tidak ditemukan');
    return;
  }

  // ====== Anti-cache fetch + support AbortController ======
  async function sgFetchWithSignal(url, signal){
    const u = new URL(url, window.location.origin);
    u.searchParams.set('t', Date.now().toString()); // anti cache

    const r = await fetch(u.toString(), {
      cache: 'no-store',
      headers: { 'Accept': 'application/json' },
      signal
    });

    if(!r.ok) throw new Error('HTTP ' + r.status);
    return r.json();
  }

  // fallback kalau sgFetch global tidak ada
  async function sgFetchNoCache(url){
    const u = new URL(url, window.location.origin);
    u.searchParams.set('t', Date.now().toString());
    const r = await fetch(u.toString(), { cache:'no-store', headers:{'Accept':'application/json'} });
    if(!r.ok) throw new Error('HTTP ' + r.status);
    return r.json();
  }

  // ====== Gauges ======
  const gSuhu   = createGauge(document.querySelector('#gauge-suhu-dash'),   50,   'Suhu',      '°C',  colorSuhu);
  const colorHumid = v => (v < 40 ? '#ef4444' : (v > 80 ? '#3b82f6' : '#22c55e'));
  const gHumid  = createGauge(document.querySelector('#gauge-humid-dash'), 100,  'Humidity',  '%',   colorHumid);
  const gCahaya = createGauge(document.querySelector('#gauge-cahaya-dash'),1500, 'Cahaya',    ' lux',colorCahaya);
  const gKlemb  = createGauge(document.querySelector('#gauge-klemb-dash'), 100,  'Kelembapan','%',   colorKlemb);

  const bf = document.getElementById('status-fan');
  const bl = document.getElementById('status-lamp');
  const bp = document.getElementById('status-pump');

  const live = {
    suhu:   document.getElementById('live-suhu'),
    humid:  document.getElementById('live-humid'),
    cahaya: document.getElementById('live-cahaya'),
    soil:   document.getElementById('live-soil'),
  };

  function safeNum(v){
    const n = Number(v);
    return Number.isFinite(n) ? n : null;
  }

  function toBool(v){
    if (v === true || v === false) return v;
    if (v === 1 || v === "1") return true;
    if (v === 0 || v === "0") return false;
    if (typeof v === "string"){
      const s = v.trim().toLowerCase();
      if (s === "true" || s === "on" || s === "yes") return true;
      if (s === "false" || s === "off" || s === "no") return false;
    }
    return !!v;
  }

  function setTopBadge(el, on, type) {
    if(!el) return;

    const isOn = toBool(on);
    const base = 'badge sg-pill ';
    if(type === 'fan'){
      el.className = base + (isOn ? 'sg-pill-fan-on' : 'sg-pill-off');
      el.innerHTML = isOn
        ? `<i class="ti ti-circle-check me-1"></i> Kipas: ON`
        : `<i class="ti ti-circle-x me-1"></i> Kipas: OFF`;
      return;
    }
    if(type === 'lamp'){
      el.className = base + (isOn ? 'sg-pill-lamp-on' : 'sg-pill-off');
      el.innerHTML = isOn
        ? `<i class="ti ti-circle-check me-1"></i> Lampu: ON`
        : `<i class="ti ti-circle-x me-1"></i> Lampu: OFF`;
      return;
    }
    if(type === 'pump'){
      el.className = base + (isOn ? 'sg-pill-pump-on' : 'sg-pill-off');
      el.innerHTML = isOn
        ? `<i class="ti ti-circle-check me-1"></i> Pompa: ON`
        : `<i class="ti ti-circle-x me-1"></i> Pompa: OFF`;
      return;
    }
  }

  async function getActuator(device){
    // pakai sgFetch global kalau ada, kalau tidak gunakan no-cache
    if (typeof sgFetch === 'function') return await sgFetch(`/api/actuators/state?device=${device}`);
    return await sgFetchNoCache(`/api/actuators/state?device=${device}`);
  }

  const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
  const saveSeq = { fan:0, lamp:0, pump:0 };
  const pending = { fan:false, lamp:false, pump:false };

  function postActuator(device, patch, source){
    if (READONLY) return Promise.resolve(null);

    saveSeq[device] += 1;
    const seq = saveSeq[device];
    pending[device] = true;

    return fetch('/api/actuators/state', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        ...(csrf ? {'X-CSRF-TOKEN': csrf} : {}),
      },
      body: JSON.stringify({ device, ...patch, source }),
      keepalive: true
    })
    .then(async (res) => {
      if(!res.ok){
        const txt = await res.text().catch(()=> '');
        throw new Error('HTTP '+res.status+' '+txt);
      }
      return res.json();
    })
    .then((after) => {
      if(seq !== saveSeq[device]) return null;
      pending[device] = false;
      window.dispatchEvent(new CustomEvent('audit:updated'));
      return after;
    })
    .catch((e) => {
      if(seq === saveSeq[device]) pending[device] = false;
      console.warn('save error', device, e);
      return null;
    });
  }

  const ctl = {
    fan:  { mode:'auto', manual:false, thresh:30, is_on:false, last_decision:false, updated_at:null },
    lamp: { mode:'auto', manual:false, thresh:300, is_on:false, last_decision:false, updated_at:null },
    pump: { mode:'auto', manual:false, thresh:30, is_on:false, last_decision:false, updated_at:null },
  };

  const HYS_FAN  = 1.0;
  const HYS_LAMP = 100;
  const HYS_PUMP = 10;

  function decideFan(temp){
    const prev = !!ctl.fan.last_decision;
    let decision = prev;
    if(!prev) decision = temp > ctl.fan.thresh;
    else decision = !(temp < (ctl.fan.thresh - HYS_FAN));
    ctl.fan.last_decision = decision;
    return decision;
  }
  function decideLamp(lux){
    const prev = !!ctl.lamp.last_decision;
    let decision = prev;
    if(!prev) decision = lux < ctl.lamp.thresh;
    else decision = !(lux > (ctl.lamp.thresh + HYS_LAMP));
    ctl.lamp.last_decision = decision;
    return decision;
  }
  function decidePump(moist){
    const prev = !!ctl.pump.last_decision;
    let decision = prev;
    if(!prev) decision = moist < ctl.pump.thresh;
    else decision = !(moist > (ctl.pump.thresh + HYS_PUMP));
    ctl.pump.last_decision = decision;
    return decision;
  }

  const ui = {
    fan: {
      pill: document.getElementById('dash-fan-pill'),
      modeAuto: document.getElementById('dashModeFanAuto'),
      modeManual: document.getElementById('dashModeFanManual'),
      manualGroup: document.getElementById('dashFanManualGroup'),
      manualSwitch: document.getElementById('dashFanManualSwitch'),
      manualLabel: document.getElementById('dashFanManualLabel'),
      thresh: document.getElementById('dashFanThresh'),

      roMode: document.getElementById('dashFanROMode'),
      roManual: document.getElementById('dashFanROManual'),
      roThresh: document.getElementById('dashFanROThresh'),
    },
    lamp: {
      pill: document.getElementById('dash-lamp-pill'),
      modeAuto: document.getElementById('dashModeLampAuto'),
      modeManual: document.getElementById('dashModeLampManual'),
      manualGroup: document.getElementById('dashLampManualGroup'),
      manualSwitch: document.getElementById('dashLampManualSwitch'),
      manualLabel: document.getElementById('dashLampManualLabel'),
      thresh: document.getElementById('dashLampThresh'),

      roMode: document.getElementById('dashLampROMode'),
      roManual: document.getElementById('dashLampROManual'),
      roThresh: document.getElementById('dashLampROThresh'),
    },
    pump: {
      pill: document.getElementById('dash-pump-pill'),
      modeAuto: document.getElementById('dashModePumpAuto'),
      modeManual: document.getElementById('dashModePumpManual'),
      manualGroup: document.getElementById('dashPumpManualGroup'),
      manualSwitch: document.getElementById('dashPumpManualSwitch'),
      manualLabel: document.getElementById('dashPumpManualLabel'),
      thresh: document.getElementById('dashPumpThresh'),

      roMode: document.getElementById('dashPumpROMode'),
      roManual: document.getElementById('dashPumpROManual'),
      roThresh: document.getElementById('dashPumpROThresh'),
    }
  };

  function setCtlPill(device){
    const el = ui[device].pill;
    if(!el) return;

    const on = toBool(ctl[device].is_on);

    el.className = 'badge sg-pill ' + (on
      ? (device==='fan' ? 'sg-pill-fan-on' : (device==='lamp' ? 'sg-pill-lamp-on' : 'sg-pill-pump-on'))
      : 'sg-pill-off'
    );

    el.innerHTML = on
      ? `<i class="ti ti-circle-check me-1"></i> ON`
      : `<i class="ti ti-circle-x me-1"></i> OFF`;
  }

  function setManualVisibility(device){
    const g = ui[device].manualGroup;
    const sw = ui[device].manualSwitch;
    if(!g || !sw) return;

    if(ctl[device].mode === 'auto'){
      g.classList.add('d-none');
      sw.disabled = true;
    }else{
      g.classList.remove('d-none');
      sw.disabled = false;
    }
  }

  function renderCtl(device){
    setCtlPill(device);

    if(!READONLY){
      ui[device].modeAuto && (ui[device].modeAuto.checked = (ctl[device].mode === 'auto'));
      ui[device].modeManual && (ui[device].modeManual.checked = (ctl[device].mode === 'manual'));

      setManualVisibility(device);

      if(ui[device].manualSwitch) ui[device].manualSwitch.checked = !!ctl[device].manual;
      if(ui[device].manualLabel)  ui[device].manualLabel.textContent = ctl[device].manual ? 'ON' : 'OFF';

      if(ui[device].thresh && Number.isFinite(Number(ctl[device].thresh))) ui[device].thresh.value = Number(ctl[device].thresh);
    } else {
      ui[device].roMode && (ui[device].roMode.textContent = String(ctl[device].mode || '-').toUpperCase());
      ui[device].roManual && (ui[device].roManual.textContent = ctl[device].manual ? 'ON' : 'OFF');
      ui[device].roThresh && (ui[device].roThresh.textContent = Number.isFinite(Number(ctl[device].thresh)) ? Number(ctl[device].thresh) : '-');
    }
  }

  function applyManualNow(device){
    const finalOn = !!ctl[device].manual;
    if(finalOn !== ctl[device].is_on){
      ctl[device].is_on = finalOn;
      renderCtl(device);
      postActuator(device, { is_on: finalOn, last_decision: !!ctl[device].last_decision }, 'dashboard:manual_apply')
        .then((after) => after && syncFromDbRow(device, after));
    }
  }

  function bindCtlEvents(device){
    if(READONLY) return;

    ui[device].modeAuto?.addEventListener('change', () => {
      ctl[device].mode = 'auto';
      ctl[device].manual = false;
      renderCtl(device);

      postActuator(device, { mode:'auto', manual_override:false }, 'dashboard:mode')
        .then((after) => after && syncFromDbRow(device, after));
    });

    ui[device].modeManual?.addEventListener('change', () => {
      ctl[device].mode = 'manual';
      renderCtl(device);

      postActuator(device, { mode:'manual' }, 'dashboard:mode')
        .then((after) => after && syncFromDbRow(device, after));

      applyManualNow(device);
    });

    ui[device].manualSwitch?.addEventListener('change', (e) => {
      ctl[device].manual = !!e.target.checked;
      if(ui[device].manualLabel) ui[device].manualLabel.textContent = ctl[device].manual ? 'ON' : 'OFF';
      renderCtl(device);

      postActuator(device, { manual_override: ctl[device].manual }, 'dashboard:manual')
        .then((after) => after && syncFromDbRow(device, after));

      if(ctl[device].mode === 'manual'){
        applyManualNow(device);
      }
    });

    let tmr = null;
    ui[device].thresh?.addEventListener('input', (e) => {
      ctl[device].thresh = Number(e.target.value);
      renderCtl(device);
      clearTimeout(tmr);
      tmr = setTimeout(() => {
        postActuator(device, { threshold: ctl[device].thresh }, 'dashboard:threshold')
          .then((after) => after && syncFromDbRow(device, after));
      }, 80);
    });
  }

  function syncFromDbRow(device, row){
    if(!row) return;
    ctl[device].mode = row.mode ?? ctl[device].mode;
    ctl[device].manual = toBool(row.manual_override);
    ctl[device].thresh = Number(row.threshold ?? ctl[device].thresh);
    ctl[device].is_on = toBool(row.is_on);
    ctl[device].last_decision = toBool(row.last_decision);
    ctl[device].updated_at = row.updated_at ?? ctl[device].updated_at;

    renderCtl(device);

    if(device === 'fan')  setTopBadge(bf, ctl.fan.is_on, 'fan');
    if(device === 'lamp') setTopBadge(bl, ctl.lamp.is_on, 'lamp');
    if(device === 'pump') setTopBadge(bp, ctl.pump.is_on, 'pump');
  }

  async function loadCtlFromDb(){
    const [fan, lamp, pump] = await Promise.all([
      getActuator('fan'),
      getActuator('lamp'),
      getActuator('pump'),
    ]);
    syncFromDbRow('fan', fan);
    syncFromDbRow('lamp', lamp);
    syncFromDbRow('pump', pump);
  }

  // ====== Sensor state ======
  const sensor = {
    suhu:   { loaded:false, value:null, time:null },
    humid:  { loaded:false, value:null, time:null },
    cahaya: { loaded:false, value:null, time:null },
    soil:   { loaded:false, value:null, time:null },
  };

  const HEALTH_POLL_MS = 10000;
  const staleKeySet = new Set();

  function setLiveState(el, stale){
    if(!el) return;
    el.classList.toggle('sg-live-stale', !!stale);
    const txt = el.querySelector('.sg-live-text');
    if(txt) txt.textContent = stale ? 'Sensor stale' : 'Realtime';
  }

  function applyStaleToCards(){
    setLiveState(live.suhu,   staleKeySet.has('suhu'));
    setLiveState(live.humid,  staleKeySet.has('humidity'));
    setLiveState(live.cahaya, staleKeySet.has('cahaya'));
    setLiveState(live.soil,   staleKeySet.has('kelembapan_tanah'));
  }

  async function pollSensorHealth(){
    try{
      const res = await fetch('/api/sensor-health', {
        headers: { 'Accept':'application/json' },
        cache: 'no-store'
      });
      if(!res.ok) throw new Error('health fetch fail');
      const j = await res.json();

      staleKeySet.clear();

      const sensorsObj = (j && typeof j.sensors === 'object') ? j.sensors : null;
      if(sensorsObj){
        Object.keys(sensorsObj).forEach(k => {
          const row = sensorsObj[k];
          if(row && row.stale === true) staleKeySet.add(String(k));
        });
      } else {
        const arr = Array.isArray(j.stale_sensors) ? j.stale_sensors : [];
        arr.forEach(x => {
          if(x?.stale === true && x?.key) staleKeySet.add(String(x.key));
        });
      }

      applyStaleToCards();
    }catch(e){
      staleKeySet.clear();
      applyStaleToCards();
    }
  }

  function computeAndApplyAuto(){
    if(READONLY) return;

    if(ctl.fan.mode === 'auto' && sensor.suhu.loaded && safeNum(sensor.suhu.value) !== null){
      const sysOn = decideFan(Number(sensor.suhu.value));
      const finalOn = !!sysOn;
      if(finalOn !== ctl.fan.is_on){
        ctl.fan.is_on = finalOn;
        renderCtl('fan');
        setTopBadge(bf, !!finalOn, 'fan');
        postActuator('fan', { is_on: finalOn, last_decision: !!ctl.fan.last_decision }, 'dashboard:auto')
          .then((after) => after && syncFromDbRow('fan', after));
      }
    }

    if(ctl.lamp.mode === 'auto' && sensor.cahaya.loaded && safeNum(sensor.cahaya.value) !== null){
      const sysOn = decideLamp(Number(sensor.cahaya.value));
      const finalOn = !!sysOn;
      if(finalOn !== ctl.lamp.is_on){
        ctl.lamp.is_on = finalOn;
        renderCtl('lamp');
        setTopBadge(bl, !!finalOn, 'lamp');
        postActuator('lamp', { is_on: finalOn, last_decision: !!ctl.lamp.last_decision }, 'dashboard:auto')
          .then((after) => after && syncFromDbRow('lamp', after));
      }
    }

    if(ctl.pump.mode === 'auto' && sensor.soil.loaded && safeNum(sensor.soil.value) !== null){
      const sysOn = decidePump(Number(sensor.soil.value));
      const finalOn = !!sysOn;
      if(finalOn !== ctl.pump.is_on){
        ctl.pump.is_on = finalOn;
        renderCtl('pump');
        setTopBadge(bp, !!finalOn, 'pump');
        postActuator('pump', { is_on: finalOn, last_decision: !!ctl.pump.last_decision }, 'dashboard:auto')
          .then((after) => after && syncFromDbRow('pump', after));
      }
    }
  }

  const miniP = document.getElementById('mini-report-paragraph');
  const miniB = document.getElementById('mini-report-bullets');
  const miniL = document.getElementById('mini-report-last');

  function nowTime(){
    try{ return new Date().toLocaleTimeString([], {hour:'2-digit', minute:'2-digit', second:'2-digit'}); }
    catch{ return '-'; }
  }
  function fmt(v, digits=1){
    const n = safeNum(v);
    return n === null ? null : n.toFixed(digits);
  }

  function renderMiniReport(){
    if(!miniP || !miniB || !miniL) return;

    const haveAnySensor = sensor.suhu.loaded || sensor.humid.loaded || sensor.cahaya.loaded || sensor.soil.loaded;
    const allActLoaded = !!ctl.fan.updated_at && !!ctl.lamp.updated_at && !!ctl.pump.updated_at;

    const bullets = [];

    const sSuhu = (sensor.suhu.loaded && safeNum(sensor.suhu.value)!==null) ? `${fmt(sensor.suhu.value,1)}°C` : '—';
    const sHum  = (sensor.humid.loaded && safeNum(sensor.humid.value)!==null) ? `${fmt(sensor.humid.value,0)}%` : '—';
    const sLux  = (sensor.cahaya.loaded && safeNum(sensor.cahaya.value)!==null) ? `${fmt(sensor.cahaya.value,0)} lux` : '—';
    const sSoil = (sensor.soil.loaded && safeNum(sensor.soil.value)!==null) ? `${fmt(sensor.soil.value,0)}%` : '—';

    const actFan  = ctl.fan.is_on  ? 'ON' : 'OFF';
    const actLamp = ctl.lamp.is_on ? 'ON' : 'OFF';
    const actPump = ctl.pump.is_on ? 'ON' : 'OFF';

    if(!haveAnySensor && !allActLoaded){
      miniP.innerHTML = `⏳ Sedang menyiapkan ringkasan...`;
      miniB.innerHTML = `<li>⏳ Menunggu data sensor & konfigurasi perangkat...</li>`;
      miniL.textContent = nowTime();
      return;
    }

    miniP.innerHTML =
      `Saat ini kondisi terpantau: <b>${sSuhu}</b> suhu • <b>${sHum}</b> kelembapan udara • <b>${sLux}</b> cahaya • <b>${sSoil}</b> kelembapan tanah. ` +
      `Perangkat: Kipas <b>${actFan}</b> • Lampu <b>${actLamp}</b> • Pompa <b>${actPump}</b>.`;

    if(!allActLoaded){
      bullets.push('⏳ Konfigurasi perangkat masih dimuat (threshold/mode/override).');
    }

    if(sensor.cahaya.loaded && safeNum(sensor.cahaya.value) !== null){
      const lux = Number(sensor.cahaya.value);
      const lampTh = (allActLoaded ? safeNum(ctl.lamp.thresh) : null);

      if(allActLoaded && lampTh !== null){
        if(lux < lampTh){
          bullets.push(`💡 Cahaya terlihat <b>redup</b> (di bawah ${Math.round(lampTh)} lux). ${ctl.lamp.is_on ? 'Lampu membantu menerangi.' : 'Lampu masih OFF.'}`);
        } else {
          bullets.push(`☀️ Cahaya <b>cukup</b> (di atas ${Math.round(lampTh)} lux).`);
        }
      } else {
        bullets.push('💡 Data cahaya sudah ada, menunggu threshold lampu untuk analisis otomatis.');
      }
    } else {
      bullets.push('ℹ️ Belum ada pembacaan sensor cahaya.');
    }

    if(sensor.soil.loaded && safeNum(sensor.soil.value) !== null){
      const soil = Number(sensor.soil.value);
      const pumpTh = (allActLoaded ? safeNum(ctl.pump.thresh) : null);

      if(allActLoaded && pumpTh !== null){
        if(soil < pumpTh){
          bullets.push(`🚿 Tanah cenderung <b>kering</b> (di bawah ${Math.round(pumpTh)}%). ${ctl.pump.is_on ? 'Pompa sedang menyiram.' : 'Pompa masih OFF.'}`);
        } else {
          bullets.push(`🌱 Kelembapan tanah <b>aman</b> (di atas ${Math.round(pumpTh)}%).`);
        }
      } else {
        bullets.push('🚿 Data tanah sudah ada, menunggu threshold pompa untuk analisis otomatis.');
      }
    } else {
      bullets.push('ℹ️ Belum ada pembacaan sensor kelembapan tanah.');
    }

    if(sensor.suhu.loaded && safeNum(sensor.suhu.value) !== null){
      const t = Number(sensor.suhu.value);
      const fanTh = (allActLoaded ? safeNum(ctl.fan.thresh) : null);

      if(allActLoaded && fanTh !== null){
        if(t > fanTh){
          bullets.push(`🌀 Suhu sedang <b>tinggi</b> (melewati ${fanTh.toFixed(1)}°C). ${ctl.fan.is_on ? 'Kipas membantu mendinginkan.' : 'Kipas masih OFF.'}`);
        } else {
          bullets.push(`✅ Suhu <b>nyaman</b> (di bawah ${fanTh.toFixed(1)}°C).`);
        }
      } else {
        bullets.push('🌀 Data suhu sudah ada, menunggu threshold kipas untuk analisis otomatis.');
      }
    } else {
      bullets.push('ℹ️ Belum ada pembacaan sensor suhu.');
    }

    if(allActLoaded){
      const modePump = String(ctl.pump.mode || '-').toUpperCase();
      const ovPump = ctl.pump.manual ? 'ON' : 'OFF';
      bullets.push(`⚙️ Pompa berjalan di mode <b>${modePump}</b> (override ${ovPump}).`);
    }

    miniB.innerHTML = bullets.map(t => `<li style="margin-bottom:.35rem;">${t}</li>`).join('');
    miniL.textContent = nowTime();
  }

  // ====== FIX: fetchSensors harus benar-benar update gauge + state sensor ======
  function applyGauge(g, v){
    if(!g) return;
    if (typeof g.update === 'function') { g.update(v); return; }
    if (typeof g.set === 'function')    { g.set(v); return; }
    if (typeof g.setValue === 'function'){ g.setValue(v); return; }
    // kalau helper gauge kamu beda, minimal jangan crash
  }

  async function fetchSensors(opts = {}){
  const { signal } = opts;

  const [suhu, hum, cah, soil] = await Promise.all([
    sgFetchWithSignal('/api/reading?sensor=suhu', signal),
    sgFetchWithSignal('/api/reading?sensor=humidity', signal),
    sgFetchWithSignal('/api/reading?sensor=cahaya', signal),
    sgFetchWithSignal('/api/reading?sensor=kelembapan_tanah', signal),
  ]);

  const vSuhu = safeNum(suhu?.value);
  const vHum  = safeNum(hum?.value);
  const vCah  = safeNum(cah?.value);
  const vSoil = safeNum(soil?.value);

  // update state
  sensor.suhu.loaded = (vSuhu !== null);
  sensor.suhu.value  = vSuhu;
  sensor.suhu.time   = suhu?.time ?? null;

  sensor.humid.loaded = (vHum !== null);
  sensor.humid.value  = vHum;
  sensor.humid.time   = hum?.time ?? null;

  sensor.cahaya.loaded = (vCah !== null);
  sensor.cahaya.value  = vCah;
  sensor.cahaya.time   = cah?.time ?? null;

  sensor.soil.loaded = (vSoil !== null);
  sensor.soil.value  = vSoil;
  sensor.soil.time   = soil?.time ?? null;

  // update gauges
  if(vSuhu !== null) applyGauge(gSuhu, vSuhu);
  if(vHum  !== null) applyGauge(gHumid, vHum);
  if(vCah  !== null) applyGauge(gCahaya, vCah);
  if(vSoil !== null) applyGauge(gKlemb, vSoil);
}

  let bound = false;

  async function init(){
    try{ await fetchSensors(); }catch(e){}
    await pollSensorHealth();

    try{
      await loadCtlFromDb();
      if(!bound){
        bindCtlEvents('fan'); bindCtlEvents('lamp'); bindCtlEvents('pump');
        bound = true;
      }
    }catch(e){}

    renderMiniReport();
    computeAndApplyAuto();
  }

  init();

  // ===== SAFE REALTIME SENSOR POLLING (NO OVERLAP) =====
  const SENSOR_POLL_MS = 1000;
  const SENSOR_TIMEOUT_MS = 2500;

  let sensorBusy = false;
  let sensorAbortCtrl = null;

  async function fetchSensorsSafe(){
    if (sensorBusy) return;
    sensorBusy = true;

    if (sensorAbortCtrl) {
      try { sensorAbortCtrl.abort(); } catch(e){}
    }

    const controller = new AbortController();
    sensorAbortCtrl = controller;

    const timeout = setTimeout(() => {
      try { controller.abort(); } catch(e){}
    }, SENSOR_TIMEOUT_MS);

    try {
      await fetchSensors({ signal: controller.signal });
      computeAndApplyAuto();
      renderMiniReport();
    } catch (e) {
      // timeout/abort wajar, jangan bikin UI mati
    } finally {
      clearTimeout(timeout);
      sensorBusy = false;
    }
  }

  async function startSensorLoop(){
    while(true){
      await fetchSensorsSafe();
      await new Promise(r => setTimeout(r, SENSOR_POLL_MS));
    }
  }
  startSensorLoop();

  // refresh control state (DB) periodik
  setInterval(async () => {
    try{ await loadCtlFromDb(); }catch(e){}
    renderMiniReport();
  }, 12000);

  setInterval(pollSensorHealth, HEALTH_POLL_MS);

  // Tabs theme
  const tabsEl = document.getElementById('dashControlTabs');
  if(tabsEl){
    const applyTheme = (key) => {
      tabsEl.classList.remove('sg-tab-fan','sg-tab-lamp','sg-tab-pump');
      if(key === 'lamp') tabsEl.classList.add('sg-tab-lamp');
      else if(key === 'pump') tabsEl.classList.add('sg-tab-pump');
      else tabsEl.classList.add('sg-tab-fan');
    };

    applyTheme(tabsEl.querySelector('.nav-link.active')?.dataset?.sgTab || 'fan');

    tabsEl.addEventListener('shown.bs.tab', (ev) => {
      const key = ev.target?.dataset?.sgTab || 'fan';
      applyTheme(key);
    });
  }

  // Charts (tetap seperti punyamu)
  function mountChart(elSelector, sensorKey, title, ySuffix, heightPx){
    const el = document.querySelector(elSelector);
    if(!el) return;

    (async function(){
      try{
        const init = (typeof sgFetch === 'function')
          ? await sgFetch(`/api/timeseries?sensor=${sensorKey}&points=24`)
          : await sgFetchNoCache(`/api/timeseries?sensor=${sensorKey}&points=24`);

        el.querySelector('.skeleton')?.remove();

        let data   = (init.values || []).slice();
        let labels = (init.labels || []).slice();

        const chart = new ApexCharts(el, {
          series: [{ name: title, data }],
          chart: {
            type: 'area',
            height: heightPx,
            toolbar: { show: true },
            zoom: { enabled: true, type: 'x', autoScaleYaxis: true },
            animations: {
              enabled: true,
              easing: 'easeinout',
              speed: 600,
              animateGradually: { enabled: true, delay: 120 },
              dynamicAnimation: { enabled: true, speed: 400 }
            }
          },
          dataLabels: { enabled: false },
          stroke: { curve: 'smooth', width: 3 },
          fill: { type: 'gradient', gradient: { shadeIntensity: .25, opacityFrom: .35, opacityTo: .04, stops: [0, 100] } },
          markers: { size: 0 },
          xaxis: {
            categories: labels,
            tickAmount: 6,
            labels: { rotate: -45, style: { fontSize: '11px' } }
          },
          yaxis: {
            labels: {
              show: true,
              offsetX: -6,
              formatter: v => (Number(v).toFixed(1).replace('.0','') + ySuffix)
            }
          },
          tooltip: { y: { formatter: v => (Number(v).toFixed(1).replace('.0','') + ySuffix) } },
          grid: { borderColor: '#eef2f7', strokeDashArray: 3, xaxis: { lines: { show: false } } }
        });

        chart.render();

        setInterval(async () => {
          try{
            const r = (typeof sgFetch === 'function')
              ? await sgFetch(`/api/reading?sensor=${sensorKey}`)
              : await sgFetchNoCache(`/api/reading?sensor=${sensorKey}`);

            data.push(r.value);
            labels.push(r.time);
            if(data.length > 24){ data.shift(); labels.shift(); }
            chart.updateSeries([{ data }], true);
            chart.updateOptions({ xaxis: { categories: labels } });
          }catch(e){}
        }, 300000);

      }catch(e){
        el.querySelector('.skeleton')?.remove();
        el.insertAdjacentHTML('beforeend','<div class="text-danger small">Gagal memuat grafik.</div>');
      }
    })();
  }

  mountChart('#chart-suhu-dash',   'suhu',             'Suhu (°C)', '°C',  320);
  mountChart('#chart-humid-dash',  'humidity',         'Humidity (%)', '%', 300);
  mountChart('#chart-cahaya-dash', 'cahaya',           'Cahaya (lux)', ' lux', 300);
  mountChart('#chart-soil-dash',   'kelembapan_tanah', 'Tanah (%)', '%', 300);

})();
</script>


<script>

(function(){
  const useAudit = window.Audit?.latest ? window.Audit : null;
  const list  = document.getElementById('audit-timeline');
  const empty = document.getElementById('audit-timeline-empty');
  if(!list) return;

  if(!useAudit){
    if(empty) empty.textContent = 'Riwayat aktivitas belum tersedia.';
    return;
  }

  function fmtTime(iso){
    try{ return new Date(iso).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'}); }
    catch{ return '--:--'; }
  }

  function actorLabel(actor){
    actor = (actor || 'frontend').toLowerCase();
    if(actor === 'admin') return 'Admin';
    if(actor === 'system') return 'Sistem';
    if(actor === 'user') return 'User';
    return 'Aplikasi';
  }

  function pill(actor){
    const key = (actor || 'frontend').toLowerCase();
    const cls = {
      admin: 'text-primary',
      user: 'text-success',
      system: 'text-warning',
      frontend: 'text-secondary'
    }[key] || 'text-secondary';
    return `<span class="sg-role ${cls}">${actorLabel(key)}</span>`;
  }

  function deviceLabel(dev){
    dev = String(dev || '').toLowerCase();
    return ({ fan:'Kipas', lamp:'Lampu', pump:'Pompa' }[dev] || 'Perangkat');
  }

  function pickOn(val){
    if(val === null || typeof val === 'undefined') return null;
    if(typeof val === 'boolean') return val;
    if(typeof val === 'object' && 'is_on' in val) return !!val.is_on;
    return null;
  }

  function pickThreshold(val){
    if(val && typeof val === 'object' && 'threshold' in val){
      const n = Number(val.threshold);
      return Number.isFinite(n) ? n : null;
    }
    return null;
  }

  function pickMode(val){
    if(val && typeof val === 'object' && 'mode' in val) return String(val.mode);
    return null;
  }

  function pickManualOverride(val){
    if(val && typeof val === 'object' && 'manual_override' in val) return !!val.manual_override;
    return null;
  }

  function titleFromAction(r){
    const action = (r.action || '').toLowerCase();
    const device = deviceLabel(r.device);

    if(action === 'threshold_changed'){
      const from = pickThreshold(r.from);
      const to   = pickThreshold(r.to);
      return `Batas ${device} diperbarui (${from ?? '-'} → ${to ?? '-'})`;
    }

    if(action === 'mode_changed'){
      const to = pickMode(r.to);
      return `${device} beralih ke mode ${String(to || '').toUpperCase()}`;
    }

    if(action === 'manual_override_changed'){
      const to = pickManualOverride(r.to);
      return to ? `${device} diaktifkan secara manual` : `${device} kembali ke kontrol otomatis`;
    }

    if(action === 'state_changed'){
      const toOn = pickOn(r.to);
      if(toOn === true)  return `${device} dinyalakan`;
      if(toOn === false) return `${device} dimatikan`;
    }

    const toOn = pickOn(r.to);
    if(toOn === true)  return `${device} dinyalakan`;
    if(toOn === false) return `${device} dimatikan`;

    return 'Perubahan sistem';
  }

  async function render(){
    const rows = await useAudit.latest(5);
    if(!rows.length){
      empty?.classList.remove('d-none');
      return;
    }
    empty?.classList.add('d-none');

    list.innerHTML = rows.map(r=>{
      const actor = r.actor || r.actor_type || 'frontend';
      const time  = fmtTime(r.created_at);
      const title = titleFromAction(r);

      return `
        <li>
          <div class="sg-time">${time}</div>
          <div class="sg-track">
            <span class="sg-dot ${String(actor).toLowerCase()}"></span>
          </div>
          <div class="sg-desc">
            <div>
              <strong>${title}</strong>
            </div>
            <div class="small text-muted">
              dilakukan oleh ${pill(actor)}
              ${r.source ? ' • ' + r.source : ''}
            </div>
          </div>
        </li>`;
    }).join('');
  }

  render();
  window.addEventListener('audit:updated', render);
  setInterval(render, 15000);
})();
</script>
@endpush

@push('styles')
<style>

  .sg-card{
    border: 1px solid rgba(15, 23, 42, .08);
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, .05);
    background: #fff;
  }

  .sg-card-foot .card-body{ padding-bottom: .85rem; }
  .sg-card-foot .sg-footnote{
    margin-top: auto;
    padding-top: .65rem;
    margin-bottom: .05rem;
  }

  .sg-ic{
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: rgba(13, 110, 253, .08);
    color: rgba(13, 110, 253, .95);
    flex: 0 0 auto;
  }
  .sg-ic-soft{
    background: rgba(99, 102, 241, .10);
    color: rgba(99, 102, 241, .95);
  }
  .sg-ic-mini{
    width: 28px;
    height: 28px;
    border-radius: 10px;
    background: rgba(15, 23, 42, .05);
    color: rgba(15, 23, 42, .7);
  }
  .sg-ic-info{
    background: rgba(13,110,253,.12) !important;
    color: rgba(13,110,253,1) !important;
  }

  .sg-btn-soft{ border-radius: 12px; }

  .sg-tabs-themed .nav-link{
    border-radius: 12px 12px 0 0;
    padding: .5rem .65rem;
    font-weight: 800;
    color: rgba(100,116,139,.95);
    border-color: rgba(15,23,42,.10);
    background: rgba(241,245,249,.55);
  }
  .sg-tabs-themed .nav-link i{
    color: rgba(100,116,139,.95);
  }

  .sg-tabs-themed .nav-link.active{
    background: #fff;
  }

  .sg-tabs-themed.sg-tab-fan .nav-link.active{
    color: rgba(37,99,235,1);
    border-color: rgba(37,99,235,.25);
    box-shadow: 0 10px 24px rgba(37,99,235,.10);
  }
  .sg-tabs-themed.sg-tab-fan .nav-link.active i{
    color: rgba(37,99,235,1);
  }

  .sg-tabs-themed.sg-tab-lamp .nav-link.active{
    color: rgba(245,158,11,1);
    border-color: rgba(245,158,11,.28);
    box-shadow: 0 10px 24px rgba(245,158,11,.10);
  }
  .sg-tabs-themed.sg-tab-lamp .nav-link.active i{
    color: rgba(245,158,11,1);
  }

  .sg-tabs-themed.sg-tab-pump .nav-link.active{
    color: rgba(16,185,129,1);
    border-color: rgba(16,185,129,.28);
    box-shadow: 0 10px 24px rgba(16,185,129,.10);
  }
  .sg-tabs-themed.sg-tab-pump .nav-link.active i{
    color: rgba(16,185,129,1);
  }

  .sg-btn-compact{
    padding: .45rem .6rem;
    border-radius: 12px;
  }

  .sg-clickcard{
    position: relative;
    transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease, background-color .18s ease;
    will-change: transform, box-shadow;
    cursor: pointer;
  }
  .sg-clickcard:hover{
    transform: translateY(-2px);
    box-shadow: 0 14px 34px rgba(15, 23, 42, .08);
    border-color: rgba(13,110,253,.35);
    background-color: rgba(13,110,253,.015);
  }
  .sg-clickcard:active{
    transform: translateY(0);
    box-shadow: 0 8px 18px rgba(15,23,42,.06);
  }
  .sg-clickcard .stretched-link:focus-visible{ outline: 0; }
  .sg-clickcard:focus-within{
    box-shadow: 0 0 0 3px rgba(13,110,253,.18), 0 14px 34px rgba(15,23,42,.08);
    border-color: rgba(13,110,253,.35);
  }

  .sg-gauge-badges{
    display:flex;
    justify-content:center;
    align-items:center;
    padding-top: .15rem;
    padding-bottom: .35rem;
  }

  .sg-pill{
    border-radius: 999px;
    padding: .45rem .7rem;
    font-weight: 800;
    letter-spacing: .15px;
    border: 1px solid rgba(15, 23, 42, .08);
    box-shadow: 0 8px 20px rgba(15, 23, 42, .06);
    display:inline-flex;
    align-items:center;
    gap:.25rem;
    white-space:nowrap;
  }

  .sg-pill-off{
    color: rgba(15,23,42,.75) !important;
    background: linear-gradient(135deg, rgba(241,245,249,1) 0%, rgba(226,232,240,1) 55%, rgba(203,213,225,1) 100%) !important;
    border-color: rgba(148,163,184,.35) !important;
  }

  .sg-pill-fan-on{
    color:#fff !important;
    background: linear-gradient(135deg, rgba(59,130,246,1) 0%, rgba(37,99,235,1) 45%, rgba(29,78,216,1) 100%) !important;
    border-color: rgba(37,99,235,.55) !important;
  }
  .sg-pill-lamp-on{
  color:#fff !important;
  background: linear-gradient(135deg, rgba(251,191,36,1) 0%, rgba(245,158,11,1) 55%, rgba(217,119,6,1) 100%) !important;
  border-color: rgba(245,158,11,.55) !important;
}

.sg-pill-lamp-on i{
  color:#fff !important;
}

  .sg-pill-pump-on{
    color:#fff !important;
    background: linear-gradient(135deg, rgba(34,197,94,1) 0%, rgba(16,185,129,1) 45%, rgba(5,150,105,1) 100%) !important;
    border-color: rgba(16,185,129,.45) !important;
  }

  .sg-pill-chip{
    color:#fff;
    background: linear-gradient(135deg, rgba(59,130,246,1) 0%, rgba(37,99,235,1) 45%, rgba(29,78,216,1) 100%);
    border-color: rgba(37,99,235,.55);
  }

  .sg-footnote{
    display:flex;
    align-items:center;
    justify-content:flex-start;
    gap: .75rem;
    margin-top: .55rem;
    padding-top: .65rem;
    border-top: 1px dashed rgba(15,23,42,.10);
  }
  .sg-live{
    display:inline-flex;
    align-items:center;
    gap:.45rem;
    font-weight: 800;
    font-size: .85rem;
    color: rgba(15,23,42,.75);
  }
  .sg-live-dot{
    width: 10px; height: 10px;
    border-radius: 999px;
    background: rgba(34,197,94,1);
    box-shadow: 0 0 0 6px rgba(34,197,94,.15);
    animation: sgPulse 1.4s ease-in-out infinite;
  }
  @keyframes sgPulse{
    0%,100%{ transform: scale(1); opacity: 1; }
    50%{ transform: scale(.92); opacity: .85; }
  }

  .sg-live.sg-live-stale{
    color: rgba(239, 68, 68, 1);
  }
  .sg-live.sg-live-stale .sg-live-dot{
    background: rgba(239, 68, 68, 1);
    box-shadow: 0 0 0 6px rgba(239, 68, 68, .14);
    animation: none;
  }

  .sg-compact-list .list-group-item{
    border: 0;
    padding-top: .35rem;
    padding-bottom: .35rem;
  }

.sg-ic.sg-ic-lamp{
  background: rgba(245,158,11,.12);
  color: rgba(245,158,11,1);
}

.sg-ic.sg-ic-soil{
  background: rgba(34,197,94,.12);
  color: rgba(34,197,94,1);
}


  #audit-timeline { list-style:none; margin:0; padding:0; }
  #audit-timeline > li {
    display:grid;
    grid-template-columns:72px 22px 1fr;
    column-gap:14px;
    align-items:start;
    margin:0; padding:0;
  }
  #audit-timeline > li + li { margin-top:18px; }
  #audit-timeline { --dot: 12px; }

  #audit-timeline .sg-time {
    display:flex; align-items:center; justify-content:flex-end;
    height:var(--dot);
    font-variant-numeric: tabular-nums;
    font-size:.9rem; line-height:1;
    color: var(--bs-secondary-color, #6c757d);
    padding-right:2px;
  }
  #audit-timeline .sg-track {
    position:relative;
    display:flex;
    flex-direction:column;
    align-items:center;
    height:100%;
  }
  #audit-timeline .sg-dot {
    position:relative;
    width:var(--dot);
    height:var(--dot);
    border-radius:50%;
    background: var(--bs-primary);
    margin-bottom:6px;
    z-index:2;
  }
  #audit-timeline .sg-dot::after{
    content:"";
    position:absolute;
    top:2px; left:2px;
    width:calc(var(--dot) - 4px);
    height:calc(var(--dot) - 4px);
    background:#fff;
    border-radius:50%;
  }
  #audit-timeline .sg-track::before{
    content:"";
    position:absolute;
    top:calc(var(--dot) + 6px);
    left:50%;
    transform:translateX(-50%);
    width:2px;
    height:calc(100% - (var(--dot) + 6px));
    background: var(--bs-border-color, #e9ecef);
  }
  #audit-timeline .sg-desc { position:relative; top:-10px; line-height:2; }
  #audit-timeline .sg-desc strong{ font-weight:600; }
  #audit-timeline .sg-desc .text-muted{ color: var(--bs-secondary-color, #6c757d) !important; }

  #audit-timeline .sg-dot.admin    { background:#3b82f6; }
  #audit-timeline .sg-dot.user     { background:#7fa7fc; }
  #audit-timeline .sg-dot.system   { background:#f59e0b; }
  #audit-timeline .sg-dot.frontend { background:#6b7280; }

  #audit-timeline .sg-role{ font-weight:800; letter-spacing:.2px; }

  .sg-report-card .card-body { padding: 1.15rem 1.15rem; }

  .sg-report-wrap{
    border: 1px solid rgba(15, 23, 42, .06);
    border-radius: 14px;
    padding: .85rem .9rem;
    background: linear-gradient(180deg, rgba(15,23,42,.015), rgba(15,23,42,.00));
  }

  .sg-report-paragraph{
    font-size: .88rem;
    line-height: 1.55;
    margin-bottom: .75rem;
  }

  .sg-report-bullets ul{
    padding-left: 1.05rem;
    margin: 0;
    font-size: .86rem;
    line-height: 1.55;
  }

  .sg-report-bullets li{ margin-bottom: .45rem; }
  .sg-report-bullets li:last-child{ margin-bottom: 0; }
  .sg-report-bullets li b{ font-weight: 700; }

  .sg-report-footer{
    padding-top: .55rem;
    border-top: 1px dashed rgba(15, 23, 42, .10);
    font-size: .82rem;
  }

  .sg-dot-live{
    width: 7px;
    height: 7px;
    border-radius: 999px;
    background: rgba(34, 197, 94, 1);
    box-shadow: 0 0 0 4px rgba(34,197,94,.12);
    display: inline-block;
  }
</style>
@endpush
