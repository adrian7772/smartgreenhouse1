@extends('layouts.master')
@section('title','Kelembapan Tanah - Smart Greenhouse')

@section('content')
@php $READONLY = auth()->check() && !auth()->user()->is_admin; @endphp

<div class="row g-3">

  @if($READONLY)
    <div class="col-12">
      <div class="alert alert-info mb-0">
        Anda login sebagai <b>User</b>. Halaman ini hanya untuk melihat. Kontrol pompa diganti menjadi <b>Status</b>.
      </div>
    </div>
  @endif

  <div class="col-md-4 d-flex">
    <div class="card w-100 sg-card sg-card-foot">
      <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div class="d-flex align-items-start gap-2">
            <span class="sg-ic sg-ic-green"><i class="ti ti-droplet"></i></span>
            <div class="pt-1">
              <h6 class="mb-1">Kelembapan Tanah</h6>
              <div class="text-muted small">Pembacaan kelembapan terkini</div>
            </div>
          </div>

          <span class="badge sg-pill" id="pump-badge">Pompa: -</span>
        </div>

        <div id="gauge-klemb" class="mb-2"></div>

        <div class="d-flex justify-content-center align-items-center gap-2 mt-2">
          <span class="badge bg-light text-dark">
            Batas: <span id="moist-thresh-label">50</span>%
          </span>
        </div>

        <div class="sg-footnote mt-auto">

          <span class="sg-live" id="live-moist">
            <span class="sg-live-dot"></span>
            <span class="sg-live-text">Realtime</span>
          </span>
          <span class="text-muted small">Terakhir update: <span id="rt-last-moist">-</span></span>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-8 d-flex">
    <div class="card w-100 sg-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div class="d-flex align-items-center gap-2">
            <span class="sg-ic"><i class="ti ti-chart-line"></i></span>
            <h5 class="card-title fw-semibold mb-0">Grafik Kelembapan</h5>
          </div>
          <span class="text-muted small d-flex align-items-center gap-1">
            <i class="ti ti-arrows-diagonal-2"></i> zoom
          </span>
        </div>
        <div class="text-muted small mb-3">Riwayat kelembapan per 5 menit.</div>

        <div id="chart-kleb" style="height:260px;">
          <div class="skeleton w-100 h-100 rounded-3"></div>
        </div>

        <div class="sg-footnote mt-2">
          <span class="text-muted small">
            <i class="ti ti-refresh me-1"></i>
            Update realtime
          </span>
          <span class="text-muted small">Terakhir update: <span id="rt-last-chart">-</span></span>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 d-flex">
    <div class="card w-100 sg-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div class="d-flex align-items-center gap-2">
            <span class="sg-ic sg-ic-soft"><i class="ti ti-notes"></i></span>
            <h6 class="mb-0">Ringkasan 2 jam terakhir</h6>
          </div>

          <div class="d-flex align-items-center gap-2">

            <span class="sg-live sg-live-sm" id="live-summary">
              <span class="sg-live-dot"></span>
              <span class="sg-live-text">Realtime</span>
            </span>
            <span class="text-muted small">Terakhir update: <span id="rt-last-summary">-</span></span>
          </div>
        </div>
        <div class="text-muted small mb-3">Gambaran cepat tren kelembapan, posisi terhadap batas, dan kondisi data.</div>

        <div id="pompa-summary" class="row g-2">
          <div class="col-md-3">
            <div class="sg-stat p-3 h-100">
              <div class="text-muted small">Rata-rata</div>
              <div class="fs-4 fw-semibold"><span id="sum-avg">-</span> <span class="text-muted" style="font-size:.9rem;font-weight:800;">%</span></div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="sg-stat p-3 h-100">
              <div class="text-muted small">Minimum</div>
              <div class="fs-4 fw-semibold"><span id="sum-min">-</span> <span class="text-muted" style="font-size:.9rem;font-weight:800;">%</span></div>
              <div class="text-muted small">pada <span id="sum-min-time">-</span></div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="sg-stat p-3 h-100">
              <div class="text-muted small">Maksimum</div>
              <div class="fs-4 fw-semibold"><span id="sum-max">-</span> <span class="text-muted" style="font-size:.9rem;font-weight:800;">%</span></div>
              <div class="text-muted small">pada <span id="sum-max-time">-</span></div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="sg-stat p-3 h-100">
              <div class="text-muted small">Interpretasi</div>
              <div class="fw-semibold" id="sum-trend">-</div>
              <div class="text-muted small" id="sum-thresh-msg">-</div>
              <div class="small mt-1" id="sum-stale-msg"></div>
            </div>
          </div>

          <div class="col-12">
            <div class="sg-callout" id="sum-alert">
              <div class="d-flex align-items-start gap-2">
                <span class="sg-ic sg-ic-mini sg-ic-info"><i class="ti ti-info-circle"></i></span>
                <div class="flex-grow-1">
                  <div id="sum-text">Memuat ringkasan...</div>
                </div>
                <span class="badge sg-pill sg-pill-off" id="sum-pill">update/5m</span>
              </div>
            </div>
          </div>

        </div>

      </div>
    </div>
  </div>

  <div class="col-lg-6 d-flex">
    @if(!$READONLY)
      <div class="card w-100 sg-card" data-sg-control="1">
        <div class="card-body d-flex flex-column">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <div class="d-flex align-items-start gap-2">
              <span class="sg-ic sg-ic-green"><i class="ti ti-droplet-filled"></i></span>
              <div class="pt-1">
                <h5 class="card-title fw-semibold mb-1">Kontrol Pompa</h5>
                <div class="text-muted small">Atur mode, override manual, dan batas otomatis.</div>
              </div>
            </div>
          </div>

          <div class="sg-control-grid">

            <div class="sg-control-col">
              <label class="form-label mb-1">Mode</label>
              <div class="sg-segtabs" id="sgModeTabs">
                <div class="sg-segtabs-indicator" id="sgModeIndicator"></div>

                <input type="radio" class="btn-check" name="modePump" id="modePumpAuto" autocomplete="off">
                <label class="sg-segtab" for="modePumpAuto">
                  <i class="ti ti-robot me-1"></i> Auto
                </label>

                <input type="radio" class="btn-check" name="modePump" id="modePumpManual" autocomplete="off">
                <label class="sg-segtab" for="modePumpManual">
                  <i class="ti ti-hand-click me-1"></i> Manual
                </label>
              </div>
              <div class="form-text">Manual override memaksa ON/OFF.</div>
            </div>

            <div class="sg-control-col" id="manualOverrideGroup">
              <label class="form-label mb-1">Manual Override</label>

              <div class="sg-segtabs sg-segtabs-override" id="sgManualTabs" role="group" aria-label="manual-override-group">
                <div class="sg-segtabs-indicator" id="sgManualIndicator"></div>

                <input type="checkbox" id="pumpManualSwitch" class="sg-hidden-check" autocomplete="off">
                <span id="pumpManualLabel" class="d-none">OFF</span>

                <button type="button" class="sg-segtab" id="manualOffBtn" aria-pressed="true">
                  <i class="ti ti-power me-1"></i> OFF
                </button>
                <button type="button" class="sg-segtab" id="manualOnBtn" aria-pressed="false">
                  <i class="ti ti-bolt me-1"></i> ON
                </button>
              </div>

              <div class="form-text">Aktifkan hanya saat mode <b>MANUAL</b>.</div>
            </div>

            <div class="sg-control-slider">
              <div class="d-flex justify-content-between align-items-end mb-1">
                <label for="moist-thresh" class="form-label mb-0">Batas Otomatis</label>
                <span class="text-muted small"><i class="ti ti-percentage me-1"></i>%</span>
              </div>

              <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="text-muted small">Nilai batas saat ini</div>
                <div class="sg-thresh-inline">
                  <span class="text-muted small me-1">Batas</span>
                  <span class="fw-bold" id="moist-thresh-inline">50</span><span class="text-muted small ms-1">%</span>
                </div>
              </div>

              <div class="sg-rangewrap">
                <div class="sg-range-track" aria-hidden="true">
                  <div class="sg-range-fill sg-range-fill-green" id="rangeFill" style="width:0%"></div>
                </div>

                <input type="range" class="sg-range" min="20" max="80" step="1" id="moist-thresh">
                <div class="sg-bubble" id="threshBubble" aria-hidden="true">50</div>
              </div>

              <div class="d-flex justify-content-between small text-muted">
                <span>20%</span><span>80%</span>
              </div>
              <div class="form-text">Pompa menyala jika kelembapan &lt; batas (hysteresis 10%).</div>
            </div>

          </div>

          <div class="sg-footnote mt-auto">
            <span class="d-inline-flex align-items-center gap-2">
              <span class="sg-ic sg-ic-mini sg-ic-info"><i class="ti ti-info-circle"></i></span>
              <span class="text-muted small">
                <b class="text-primary">Realtime</b> • kontrol & status diperbarui otomatis (polling 3 detik).
              </span>
            </span>
            <span class="text-muted small">Terakhir update: <span id="rt-last-control">-</span></span>
          </div>

        </div>
      </div>
    @else
      <div class="card w-100 sg-card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <div class="d-flex align-items-start gap-2">
              <span class="sg-ic sg-ic-green"><i class="ti ti-droplet-filled"></i></span>
              <div class="pt-1">
                <h5 class="card-title fw-semibold mb-1">Status Pompa</h5>
                <div class="text-muted small">Tampilan read-only untuk akun User.</div>
              </div>
            </div>
            <span class="badge sg-pill" id="pump-status-pill">--</span>
          </div>

          <ul class="list-group list-group-flush sg-compact-list">
            <li class="list-group-item d-flex justify-content-between px-0">
              <span class="text-muted small">Mode</span><span id="pumpStatusMode" class="fw-semibold">-</span>
            </li>
            <li class="list-group-item d-flex justify-content-between px-0">
              <span class="text-muted small">Manual Override</span><span id="pumpStatusManual" class="fw-semibold">-</span>
            </li>
            <li class="list-group-item d-flex justify-content-between px-0">
              <span class="text-muted small">Threshold</span><span><span id="pumpStatusThresh" class="fw-semibold">-</span> %</span>
            </li>
            <li class="list-group-item d-flex justify-content-between px-0">
              <span class="text-muted small">Keputusan Sistem</span><span id="pumpStatusDecision" class="fw-semibold">-</span>
            </li>
            <li class="list-group-item d-flex justify-content-between px-0">
              <span class="text-muted small">Output Akhir</span><span id="pumpStatusFinal" class="fw-bold">-</span>
            </li>
            <li class="list-group-item d-flex justify-content-between px-0">
              <span class="text-muted small">Update State</span><span id="pumpStatusUpdated" class="fw-semibold">-</span>
            </li>
          </ul>

          <div class="alert alert-info mt-3 mb-0 py-2">
            Mode <b>Read-only</b>: akun User hanya dapat melihat status.
          </div>

          <div class="sg-footnote mt-3">

            <span class="sg-live sg-live-sm" id="live-userpanel">
              <span class="sg-live-dot"></span>
              <span class="sg-live-text">Realtime</span>
            </span>
            <span class="text-muted small">Terakhir update: <span id="rt-last-userpanel">-</span></span>
          </div>
        </div>
      </div>
    @endif
  </div>

  <div class="col-lg-6 d-flex">
    <div class="card w-100 sg-card">
      <div class="card-body d-flex flex-column">
        <div class="d-flex align-items-start gap-2 mb-3">
          <span class="sg-ic sg-ic-soft"><i class="ti ti-settings-automation"></i></span>
          <div class="pt-1">
            <h5 class="card-title fw-semibold mb-1">Status Otomasi</h5>
            <div class="text-muted small">Ringkasan keputusan kontrol sesuai mode yang aktif.</div>
          </div>
        </div>

        <ul class="list-group list-group-flush sg-compact-list">
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted small">Mode aktif</span><span id="modePumpText" class="fw-semibold">-</span>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted small">Keputusan sistem</span><span id="systemPumpText" class="fw-semibold">-</span>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted small">Override manual</span><span id="manualPumpText" class="fw-semibold">-</span>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted small">Pompa akhir</span><span id="finalPumpText" class="fw-bold">-</span>
          </li>
        </ul>

        <div class="sg-footnote mt-auto">
          <span class="d-inline-flex align-items-center gap-2">
            <span class="sg-ic sg-ic-mini sg-ic-info"><i class="ti ti-info-circle"></i></span>
            <span class="text-muted small">
              <b class="text-primary">Realtime</b> • ringkasan ini mengikuti mode & output akhir pompa.
            </span>
          </span>
          <span class="text-muted small">Terakhir update: <span id="rt-last-auto">-</span></span>
        </div>

      </div>
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
(function(){
  const READONLY = @json(auth()->check() && !auth()->user()->is_admin);

  const rt = {
    moist: document.getElementById('rt-last-moist'),
    chart: document.getElementById('rt-last-chart'),
    summary: document.getElementById('rt-last-summary'),
    userpanel: document.getElementById('rt-last-userpanel'),
    control: document.getElementById('rt-last-control'),
    auto: document.getElementById('rt-last-auto'),
  };
  function nowTime(){
    try{ return new Date().toLocaleTimeString([], {hour:'2-digit', minute:'2-digit', second:'2-digit'}); }
    catch{ return '-'; }
  }
  function setRT(keys){
    const t = nowTime();
    keys.forEach(k => { if(rt[k]) rt[k].textContent = t; });
  }

  const g = createGauge(document.querySelector('#gauge-klemb'), 100, 'Kelembapan', '%', colorKlemb);

  async function sgFetchWithSignal(url, signal){
    const u = new URL(url, window.location.origin);
    u.searchParams.set('t', Date.now().toString());
    const r = await fetch(u.toString(), {
      cache: 'no-store',
      headers: { 'Accept':'application/json' },
      signal
    });
    if(!r.ok) throw new Error('HTTP ' + r.status);
    return r.json();
  }

  async function sgFetchNoCache(url){
    const u = new URL(url, window.location.origin);
    u.searchParams.set('t', Date.now().toString());
    const r = await fetch(u.toString(), { cache:'no-store', headers:{'Accept':'application/json'} });
    if(!r.ok) throw new Error('HTTP ' + r.status);
    return r.json();
  }

  const device = 'pump';
  const state = { mode:'auto', manual:false, thresh:50, pump:false, lastDecision:false, updatedAt:null };

  async function loadState(){
    const r = (typeof sgFetch === 'function')
      ? await sgFetch(`/api/actuators/state?device=${device}`)
      : await sgFetchNoCache(`/api/actuators/state?device=${device}`);

    state.mode = r.mode;
    state.manual = !!r.manual_override;
    state.thresh = Number(r.threshold);
    state.lastDecision = !!r.last_decision;
    state.pump = !!r.is_on;
    state.updatedAt = r.updated_at || null;
  }

  async function saveState(patch, source){
    if (READONLY) return;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    await fetch('/api/actuators/state', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        ...(csrf ? {'X-CSRF-TOKEN': csrf} : {}),
      },
      body: JSON.stringify({
        device,
        ...patch,
        source
      })
    });
  }

  const elThresh   = document.getElementById('moist-thresh');
  const elThreshLbl= document.getElementById('moist-thresh-label');
  const elThreshInline = document.getElementById('moist-thresh-inline');

  const modeAuto   = document.getElementById('modePumpAuto');
  const modeManual = document.getElementById('modePumpManual');

  const swManual   = document.getElementById('pumpManualSwitch');
  const lbManual   = document.getElementById('pumpManualLabel');
  const groupManual= document.getElementById('manualOverrideGroup');

  const badge    = document.getElementById('pump-badge');
  const modeText = document.getElementById('modePumpText');
  const sysText  = document.getElementById('systemPumpText');
  const manText  = document.getElementById('manualPumpText');
  const finalText= document.getElementById('finalPumpText');

  const pillUser = document.getElementById('pump-status-pill');
  const stMode = document.getElementById('pumpStatusMode');
  const stManual = document.getElementById('pumpStatusManual');
  const stThresh = document.getElementById('pumpStatusThresh');
  const stDecision = document.getElementById('pumpStatusDecision');
  const stFinal = document.getElementById('pumpStatusFinal');
  const stUpdated = document.getElementById('pumpStatusUpdated');

  const modeIndicator = document.getElementById('sgModeIndicator');
  const manualIndicator = document.getElementById('sgManualIndicator');
  const manualOffBtn = document.getElementById('manualOffBtn');
  const manualOnBtn  = document.getElementById('manualOnBtn');

  const bubble = document.getElementById('threshBubble');
  const rangeFill = document.getElementById('rangeFill');
  let bubbleHideT = null;

  let isThreshInteracting = false;
  let lastInteractAt = 0;
  function markInteract(){ isThreshInteracting = true; lastInteractAt = Date.now(); }
  function unmarkInteractSoon(){
    setTimeout(()=> {
      if(Date.now() - lastInteractAt > 400) isThreshInteracting = false;
    }, 450);
  }

  function refreshModeIndicator(){
    if(!modeIndicator) return;
    const isManual = !!modeManual?.checked;
    modeIndicator.style.transform = isManual ? 'translateX(100%)' : 'translateX(0%)';
  }

  function refreshManualIndicator(){
    if(!swManual || !manualIndicator) return;
    const on = !!swManual.checked;
    manualIndicator.style.transform = on ? 'translateX(100%)' : 'translateX(0%)';
    manualOffBtn?.classList.toggle('is-active', !on);
    manualOnBtn?.classList.toggle('is-active', on);
    manualOffBtn?.setAttribute('aria-pressed', (!on).toString());
    manualOnBtn?.setAttribute('aria-pressed', (on).toString());
  }

  function rangePct(val){
    if(!elThresh) return 0;
    const min = Number(elThresh.min || 0);
    const max = Number(elThresh.max || 100);
    return (Number(val) - min) / (max - min);
  }
  function refreshFill(){
    if(!elThresh || !rangeFill) return;
    const pct = Math.max(0, Math.min(1, rangePct(elThresh.value)));
    rangeFill.style.width = `${(pct*100).toFixed(3)}%`;
  }
  function setBubbleVisible(v){
    if(!bubble) return;
    bubble.classList.toggle('is-show', !!v);
  }
  function refreshBubble(){
    if(!elThresh || !bubble) return;
    const val = Number(elThresh.value || 0);
    bubble.textContent = val;
    const pct = Math.max(0, Math.min(1, rangePct(val)));
    bubble.style.left = `calc(${(pct*100).toFixed(4)}% + ${(8 - pct*16).toFixed(2)}px)`;
  }
  function showBubbleTemporarily(){
    setBubbleVisible(true);
    if(bubbleHideT) clearTimeout(bubbleHideT);
    bubbleHideT = setTimeout(()=> setBubbleVisible(false), 650);
  }

  function setManualVisibility(){
    if(!groupManual || !swManual) return;
    if(state.mode === 'auto'){
      groupManual.classList.add('d-none');
      swManual.disabled = true;
    }else{
      groupManual.classList.remove('d-none');
      swManual.disabled = false;
    }
  }

  function setBadgePump(on){
    if(!badge) return;
    badge.className = 'badge sg-pill ' + (on ? 'sg-pill-green' : 'sg-pill-off');
    badge.innerHTML = on
      ? `<i class="ti ti-droplet-filled me-1"></i> Pompa: ON`
      : `<i class="ti ti-droplet me-1"></i> Pompa: OFF`;
  }

  function updateBadges(){
    setBadgePump(state.pump);

    if(modeText) modeText.textContent  = state.mode.toUpperCase();
    if(sysText)  sysText.textContent   = state.lastDecision ? 'ON' : 'OFF';
    if(manText)  manText.textContent   = state.manual ? 'ON' : 'OFF';
    if(finalText){
      finalText.textContent = state.pump ? 'ON' : 'OFF';
      finalText.className   = 'fw-bold ' + (state.pump ? 'text-success' : 'text-secondary');
    }

    if(pillUser){
      pillUser.className = 'badge sg-pill ' + (state.pump ? 'sg-pill-green' : 'sg-pill-off');
      pillUser.innerHTML = state.pump
        ? `<i class="ti ti-droplet-filled me-1"></i> ON`
        : `<i class="ti ti-droplet me-1"></i> OFF`;
    }
    if(stMode) stMode.textContent = state.mode.toUpperCase();
    if(stManual) stManual.textContent = state.manual ? 'ON' : 'OFF';
    if(stThresh) stThresh.textContent = Number.isFinite(state.thresh) ? state.thresh : '-';
    if(stDecision) stDecision.textContent = state.lastDecision ? 'ON' : 'OFF';
    if(stFinal){
      stFinal.textContent = state.pump ? 'ON' : 'OFF';
      stFinal.className = 'fw-bold ' + (state.pump ? 'text-success' : 'text-secondary');
    }
    if(stUpdated) stUpdated.textContent = state.updatedAt ?? '-';
  }

  const HYS = 10; // %
  function decidePump(moist){
    const prev = state.lastDecision;
    let decision = prev;

    if(!prev){
      decision = moist < state.thresh;
    }else{
      decision = !(moist > (state.thresh + HYS));
    }
    state.lastDecision = decision;
    return decision;
  }

  async function applyActuator(finalOn, source){
    const before = state.pump;
    state.pump = finalOn;
    updateBadges();

    if (READONLY) return;

    if(before !== finalOn){
      await saveState(
        { is_on: finalOn, last_decision: state.lastDecision },
        source
      );
      window.dispatchEvent(new CustomEvent('audit:updated'));
    }
  }

  const liveEls = {
    moist: document.getElementById('live-moist'),
    summary: document.getElementById('live-summary'),
    userpanel: document.getElementById('live-userpanel'),
  };
  const staleKeySet = new Set();
  const HEALTH_POLL_MS = 10000;

  function setLiveState(el, stale){
    if(!el) return;
    el.classList.toggle('sg-live-stale', !!stale);
    const txt = el.querySelector('.sg-live-text');
    if(txt) txt.textContent = stale ? 'Sensor stale' : 'Realtime';
  }

  function applyStaleToUI(){
    // key sensor di halaman ini: kelembapan_tanah
    const isMoistStale = staleKeySet.has('kelembapan_tanah');

    setLiveState(liveEls.moist, isMoistStale);
    setLiveState(liveEls.summary, isMoistStale);
    setLiveState(liveEls.userpanel, isMoistStale);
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

      applyStaleToUI();
    }catch(e){
      staleKeySet.clear();
      applyStaleToUI();
    }
  }

  const STALE_MINUTES = 3;

  function f0(x){ return String(Math.round(Number(x))); }
  function parseTs(maybe){
    if(!maybe || typeof maybe !== 'string') return null;
    let t = Date.parse(maybe);
    if(Number.isFinite(t)) return t;
    const isoLike = maybe.includes(' ') ? maybe.replace(' ', 'T') : maybe;
    t = Date.parse(isoLike);
    if(Number.isFinite(t)) return t;
    return null;
  }

  function computeSummary(vals, labs){
    const clean = vals
      .map((v,i)=>({v:Number(v), t: labs?.[i] ?? '-' }))
      .filter(o=>Number.isFinite(o.v));

    if(clean.length < 2) return null;

    let sum = 0;
    let min = clean[0], max = clean[0];
    for(const o of clean){
      sum += o.v;
      if(o.v < min.v) min = o;
      if(o.v > max.v) max = o;
    }
    const avg = sum / clean.length;

    const first = clean[0].v;
    const lastO = clean[clean.length-1];
    const last  = lastO.v;
    const delta = last - first;

    let trendText = 'Stabil';
    let trendLevel = 'stable';
    if(Math.abs(delta) >= 8){
      trendText = delta > 0 ? 'Cenderung meningkat (tanah makin basah)' : 'Cenderung menurun (tanah makin kering)';
      trendLevel = 'strong';
    }else if(Math.abs(delta) >= 3){
      trendText = delta > 0 ? 'Sedikit meningkat' : 'Sedikit menurun';
      trendLevel = 'slight';
    }

    let threshMsg = '-';
    if(Number.isFinite(state.thresh)){
      if(avg < state.thresh) threshMsg = `Rata-rata di bawah batas (< ${state.thresh}%)`;
      else if(avg < (state.thresh + HYS)) threshMsg = `Rata-rata dekat batas (${state.thresh}%)`;
      else threshMsg = `Rata-rata aman (≥ ${state.thresh}%)`;
    }

    const lastTs = parseTs(lastO.t);
    let stale = false;
    let staleMsg = '';
    if(lastTs){
      const diffMin = (Date.now() - lastTs) / 60000;
      stale = diffMin >= STALE_MINUTES;
      staleMsg = stale
        ? `⚠️ Data sensor terdeteksi <b>stale</b> (terakhir update: ${lastO.t}, ${Math.floor(diffMin)} menit lalu).`
        : `Update terakhir: <b>${lastO.t}</b>.`;
    }else{
      staleMsg = `Update terakhir: <b>${lastO.t}</b>.`;
    }

    let proximity = 'unknown';
    if(Number.isFinite(state.thresh)){
      if(last < state.thresh) proximity = 'dry';
      else if(last < (state.thresh + HYS)) proximity = 'near';
      else proximity = 'ok';
    }

    return {
      avg, min, max, delta, first, last,
      lastLabel:lastO.t,
      trendText, trendLevel,
      threshMsg,
      stale, staleMsg,
      proximity,
      n: clean.length
    };
  }

  function renderSummary(s){
    const elAvg = document.getElementById('sum-avg');
    const elMin = document.getElementById('sum-min');
    const elMax = document.getElementById('sum-max');
    const elMinT= document.getElementById('sum-min-time');
    const elMaxT= document.getElementById('sum-max-time');
    const elTrend=document.getElementById('sum-trend');
    const elTh=document.getElementById('sum-thresh-msg');
    const elText=document.getElementById('sum-text');
    const elStale=document.getElementById('sum-stale-msg');
    const elAlert=document.getElementById('sum-alert');
    const elPill=document.getElementById('sum-pill');

    if(!s){
      if(elText) elText.textContent = 'Data belum cukup untuk ringkasan.';
      if(elStale) elStale.innerHTML = '';
      if(elAlert) elAlert.className = 'sg-callout';
      if(elPill){
        elPill.className = 'badge sg-pill sg-pill-off';
        elPill.textContent = 'update/5m';
      }
      return;
    }

    if(elAvg) elAvg.textContent = f0(s.avg);
    if(elMin) elMin.textContent = f0(s.min.v);
    if(elMax) elMax.textContent = f0(s.max.v);
    if(elMinT) elMinT.textContent = s.min.t;
    if(elMaxT) elMaxT.textContent = s.max.t;

    if(elTrend){
      elTrend.textContent = `${s.trendText}`;
      elTrend.className = 'fw-semibold ' + (s.trendLevel==='strong' ? (s.delta>0?'text-success':'text-danger') : (s.trendLevel==='slight' ? 'text-muted' : 'text-secondary'));
    }
    if(elTh) elTh.textContent = s.threshMsg;

    if(elStale){
      elStale.className = s.stale ? 'text-danger' : 'text-muted';
      elStale.innerHTML = s.staleMsg;
    }

    let msg = '';
    if(s.stale){
      msg = `Kelembapan tanah tidak dapat disimpulkan dengan baik karena data <b>stale</b>. Periksa koneksi sensor/bridge agar pembacaan kembali realtime.`;
    }else{
      let cond = '';
      if(s.proximity === 'dry') cond = `Saat ini tanah <b>kering</b> (di bawah batas ${state.thresh}%).`;
      else if(s.proximity === 'near') cond = `Saat ini kelembapan <b>mendekati batas</b> (${state.thresh}%).`;
      else if(s.proximity === 'ok') cond = `Saat ini kelembapan berada di <b>zona aman</b> (di atas batas ${state.thresh}%).`;
      else cond = `Kelembapan tanah terpantau.`;

      let rec = '';
      if(state.mode === 'manual'){
        rec = state.manual ? `Mode <b>MANUAL</b>: pompa dipaksa <b>ON</b>.` : `Mode <b>MANUAL</b>: pompa dipaksa <b>OFF</b>.`;
      }else{
        rec = state.pump ? `Mode <b>AUTO</b>: sistem menyalakan pompa untuk menaikkan kelembapan tanah.` : `Mode <b>AUTO</b>: sistem mematikan pompa karena kelembapan cukup.`;
      }

      let trend = '';
      if(s.trendLevel === 'strong'){
        trend = s.delta > 0 ? `Dalam periode terakhir, kelembapan tampak <b>meningkat</b> (tanah makin basah).` : `Dalam periode terakhir, kelembapan tampak <b>menurun</b> (tanah makin kering).`;
      }else if(s.trendLevel === 'slight'){
        trend = s.delta > 0 ? `Kelembapan <b>sedikit naik</b>, masih relatif stabil.` : `Kelembapan <b>sedikit turun</b>, masih relatif stabil.`;
      }else{
        trend = `Kelembapan cenderung <b>stabil</b>.`;
      }

      msg = `${trend} ${cond} ${rec}`;
    }

    if(elText) elText.innerHTML = msg;
    if(elAlert) elAlert.className = 'sg-callout ' + (s.stale ? 'sg-callout-warn' : '');

    if(elPill){
      elPill.className = 'badge sg-pill ' + (s.stale ? 'sg-pill-warn' : 'sg-pill-off');
      elPill.textContent = s.stale ? `STALE ≥ ${STALE_MINUTES}m` : 'update/5m';
    }
  }

  window.__sgPompaSummary = window.__sgPompaSummary || {
    data: [],
    labels: [],
    refresh(){
      try{ renderSummary(computeSummary(this.data, this.labels)); }catch(e){}
    }
  };

  (async function init(){
    try{
      await loadState();

      if(elThresh) elThresh.value = state.thresh;
      if(elThreshLbl) elThreshLbl.textContent = state.thresh;
      if(elThreshInline) elThreshInline.textContent = state.thresh;

      if(modeAuto) modeAuto.checked   = state.mode === 'auto';
      if(modeManual) modeManual.checked = state.mode === 'manual';

      if(swManual) swManual.checked = !!state.manual;
      if(lbManual) lbManual.textContent = state.manual ? 'ON' : 'OFF';

      setManualVisibility();
      updateBadges();
      refreshModeIndicator();
      refreshManualIndicator();

      refreshFill();
      refreshBubble();
      setBubbleVisible(false);

      const first = await sgFetchNoCache('/api/reading?sensor=kelembapan_tanah');
      g.set(first.value);

      state.lastDecision = first.value < state.thresh;
      updateBadges();

      setRT(['moist','chart','summary','control','auto','userpanel']);

      await pollSensorHealth();
    }catch(e){
      console.warn('init pompa error', e);
    }
  })();

  function setManualFromUI(on){
    if(!swManual) return;
    swManual.checked = !!on;
    refreshManualIndicator();
    swManual.dispatchEvent(new Event('change', { bubbles:true }));
  }
  manualOffBtn?.addEventListener('click', ()=> setManualFromUI(false));
  manualOnBtn?.addEventListener('click', ()=> setManualFromUI(true));

  if(!READONLY){
    elThresh?.addEventListener('pointerdown', ()=>{
      markInteract();
      refreshBubble(); refreshFill();
      setBubbleVisible(true);
      if(bubbleHideT) clearTimeout(bubbleHideT);
    });

    elThresh?.addEventListener('input', ()=>{
      markInteract();
      if(elThreshLbl) elThreshLbl.textContent = elThresh.value;
      if(elThreshInline) elThreshInline.textContent = elThresh.value;
      refreshBubble();
      refreshFill();
      showBubbleTemporarily();
    });

    window.addEventListener('pointerup', ()=>{
      if(!isThreshInteracting) return;
      lastInteractAt = Date.now();
      showBubbleTemporarily();
      unmarkInteractSoon();
    });

    elThresh?.addEventListener('touchend', ()=>{
      lastInteractAt = Date.now();
      showBubbleTemporarily();
      unmarkInteractSoon();
    });

    elThresh?.addEventListener('change', async ()=>{
      markInteract();
      state.thresh = Number(elThresh.value);
      if(elThreshLbl) elThreshLbl.textContent = state.thresh;
      if(elThreshInline) elThreshInline.textContent = state.thresh;

      refreshBubble();
      refreshFill();
      showBubbleTemporarily();

      await saveState({ threshold: state.thresh }, 'manual');
      window.dispatchEvent(new CustomEvent('audit:updated'));

      window.__sgPompaSummary?.refresh?.();
      setRT(['control','summary','auto']);

      unmarkInteractSoon();
    });

    modeAuto?.addEventListener('change', async ()=>{
      if(modeAuto.checked){
        state.mode = 'auto';
        state.manual = false;
        if(swManual) swManual.checked = false;
        if(lbManual) lbManual.textContent = 'OFF';

        setManualVisibility();
        updateBadges();
        refreshModeIndicator();
        refreshManualIndicator();

        await saveState({ mode:'auto', manual_override:false }, 'manual');
        window.dispatchEvent(new CustomEvent('audit:updated'));
        setRT(['control','auto']);
      }
    });

    modeManual?.addEventListener('change', async ()=>{
      if(modeManual.checked){
        state.mode = 'manual';
        setManualVisibility();
        updateBadges();
        refreshModeIndicator();
        refreshManualIndicator();

        await saveState({ mode:'manual' }, 'manual');
        window.dispatchEvent(new CustomEvent('audit:updated'));
        setRT(['control','auto']);
      }
    });

    swManual?.addEventListener('change', async ()=>{
      refreshManualIndicator();

      if(state.mode !== 'manual'){
        swManual.checked = false;
        refreshManualIndicator();
        return;
      }
      state.manual = swManual.checked;
      if(lbManual) lbManual.textContent = state.manual ? 'ON' : 'OFF';
      updateBadges();

      await saveState({ manual_override: state.manual }, 'manual');
      window.dispatchEvent(new CustomEvent('audit:updated'));
      setRT(['control','auto']);
    });
  } else {
    swManual?.addEventListener('change', refreshManualIndicator);
  }

  const SENSOR_POLL_MS = 1000;
  const SENSOR_TIMEOUT_MS = 2500;

  let sensorBusy = false;
  let sensorAbortCtrl = null;

  async function tickRealtimeSafe(){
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

    try{
      await loadState();
      refreshModeIndicator();

      if(swManual){
        const cur = !!swManual.checked;
        if(cur !== !!state.manual){
          swManual.checked = !!state.manual;
          refreshManualIndicator();
        }
      }

      if(elThresh){
        if(!isThreshInteracting){
          const cur = Number(elThresh.value);
          if(Number.isFinite(state.thresh) && cur !== Number(state.thresh)){
            elThresh.value = state.thresh;
            if(elThreshLbl) elThreshLbl.textContent = state.thresh;
            if(elThreshInline) elThreshInline.textContent = state.thresh;
            refreshBubble();
            refreshFill();
            setBubbleVisible(false);
          }else{
            refreshFill();
          }
        }else{
          refreshFill();
        }
      }

      const r = await sgFetchWithSignal('/api/reading?sensor=kelembapan_tanah', controller.signal);
      g.set(r.value);

      const sysOn = decidePump(r.value);
      const finalOn = (state.mode === 'manual') ? state.manual : sysOn;
      await applyActuator(finalOn, state.mode === 'manual' ? 'manual' : 'auto');

      setManualVisibility();
      refreshManualIndicator();
      updateBadges();

      setRT(['moist','summary','userpanel','control','auto']);

    }catch(e){
    } finally {
      clearTimeout(timeout);
      sensorBusy = false;
    }
  }

  async function startSensorLoop(){
    while(true){
      await tickRealtimeSafe();
      await new Promise(r => setTimeout(r, SENSOR_POLL_MS));
    }
  }
  startSensorLoop();

  setInterval(pollSensorHealth, HEALTH_POLL_MS);

  (async function(){
    const el = document.querySelector('#chart-kleb');
    el.querySelector('.skeleton')?.remove();

    const init = (typeof sgFetch === 'function')
      ? await sgFetch('/api/timeseries?sensor=kelembapan_tanah&points=24')
      : await sgFetchNoCache('/api/timeseries?sensor=kelembapan_tanah&points=24');

    let data = init.values.slice(), labels = init.labels.slice();

    window.__sgPompaSummary.data = data;
    window.__sgPompaSummary.labels = labels;

    const chart = new ApexCharts(el,{
      series:[{ name:'Kelembapan (%)', data }],
      chart:{
        type:'area',
        height:260,
        toolbar:{ show:true },
        zoom:{ enabled:true, type:'x', autoScaleYaxis:true }
      },
      dataLabels:{ enabled:false },
      stroke:{ curve:'smooth', width:3 },
      fill:{ type:'gradient', gradient:{ shadeIntensity:.3, opacityFrom:.35, opacityTo:.05, stops:[0,100]} },
      markers:{ size:0 },
      xaxis:{ categories:labels, tickAmount:6, labels:{ rotate:-45, style:{ fontSize:'11px' } } },
      yaxis:{ max:100, min:0, decimalsInFloat:1, labels:{ formatter:v=>v.toFixed(0)+'%' } },
      tooltip:{ y:{ formatter:v=>v.toFixed(1)+'%' } },
      grid:{ borderColor:'#eee', strokeDashArray:4 }
    });
    chart.render();

    renderSummary(computeSummary(data, labels));
    setRT(['chart','summary']);

    setInterval(async()=>{
      const r = (typeof sgFetch === 'function')
        ? await sgFetch('/api/reading?sensor=kelembapan_tanah')
        : await sgFetchNoCache('/api/reading?sensor=kelembapan_tanah');

      data.push(r.value); labels.push(r.time);
      if(data.length>24){ data.shift(); labels.shift(); }

      chart.updateSeries([{ data }], true);
      chart.updateOptions({ xaxis:{ categories:labels } });

      window.__sgPompaSummary.data = data;
      window.__sgPompaSummary.labels = labels;

      renderSummary(computeSummary(data, labels));
      setRT(['chart','summary']);
    }, 300000);
  })();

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
  .sg-ic-mini{
    width: 28px; height: 28px;
    border-radius: 10px;
    background: rgba(15, 23, 42, .05);
    color: rgba(15, 23, 42, .7);
  }
  .sg-ic-info{
    background: rgba(13,110,253,.12) !important;
    color: rgba(13,110,253,1) !important;
  }

  .sg-ic-green{
    background: rgba(34,197,94,.12);
    color: rgba(21,128,61,1);
  }

  .sg-compact-list .list-group-item{
    border: 0;
    padding-top: .35rem;
    padding-bottom: .35rem;
  }

  .sg-stat{
    border: 1px solid rgba(15, 23, 42, .08);
    border-radius: 14px;
    background: linear-gradient(180deg, rgba(15,23,42,.015), rgba(15,23,42,.00));
  }

  .sg-callout{
    border: 1px solid rgba(15, 23, 42, .08);
    border-radius: 14px;
    background: rgba(15, 23, 42, .02);
    padding: .75rem .85rem;
    color: rgba(15, 23, 42, .85);
  }
  .sg-callout-warn{
    border-color: rgba(245, 158, 11, .35);
    background: rgba(245, 158, 11, .10);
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

  .sg-pill-warn{
    color: rgba(15,23,42,.92) !important;
    background: linear-gradient(135deg, rgba(253,230,138,1) 0%, rgba(251,191,36,1) 55%, rgba(245,158,11,1) 100%) !important;
    border-color: rgba(245,158,11,.35) !important;
  }

  .sg-pill-green{
    color: #fff !important;
    background: linear-gradient(135deg, rgba(187,247,208,1) 0%, rgba(34,197,94,1) 60%, rgba(16,185,129,1) 100%) !important;
    border-color: rgba(34,197,94,.25) !important;
  }

  .sg-segtabs{
    position: relative;
    display: grid;
    grid-template-columns: 1fr 1fr;
    border-radius: 14px;
    padding: 4px;
    background: rgba(15, 23, 42, .04);
    border: 1px solid rgba(15, 23, 42, .08);
    overflow: hidden;
    user-select: none;
    min-height: 44px;
    align-items: stretch;
  }
  .sg-segtab{
    position: relative;
    z-index: 2;
    padding: .5rem .65rem;
    border-radius: 12px;
    text-align: center;
    font-weight: 800;
    font-size: .92rem;
    color: rgba(15,23,42,.75);
    cursor: pointer;
    transition: color .18s ease;
    display:flex;
    align-items:center;
    justify-content:center;
    border: 0;
    background: transparent;
  }
  .sg-segtabs input.btn-check{ position:absolute; opacity:0; pointer-events:none; }

  .sg-segtabs-indicator{
    position: absolute;
    z-index: 1;
    top: 4px; left: 4px;
    width: calc(50% - 4px);
    height: calc(100% - 8px);
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 10px 22px rgba(15,23,42,.08);
    border: 1px solid rgba(15,23,42,.06);
    transform: translateX(0%);
    transition: transform .22s ease;
  }
  #modePumpAuto:checked + label.sg-segtab,
  #modePumpManual:checked + label.sg-segtab{
    color: rgba(13,110,253,.95);
  }

  .sg-segtabs-override .sg-segtab{ color: rgba(15,23,42,.72); }
  .sg-segtabs-override .sg-segtab.is-active{ color: rgba(13,110,253,.95); }

  .sg-hidden-check{
    position:absolute;
    opacity:0;
    pointer-events:none;
    width:1px;height:1px;
  }

  .sg-control-grid{
    display:grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px 14px;
  }
  .sg-control-col{ min-width: 0; }
  .sg-control-slider{
    grid-column: 1 / -1;
    min-width: 0;
  }

  .sg-thresh-inline{
    border: 1px solid rgba(15,23,42,.08);
    background: rgba(15,23,42,.02);
    padding: .25rem .55rem;
    border-radius: 999px;
    line-height: 1.1;
  }

  .sg-rangewrap{ position: relative; padding-top: 18px; }
  .sg-range-track{
    position:absolute;
    left: 2px; right: 2px;
    top: 30px;
    height: 8px;
    border-radius: 999px;
    background: rgba(15,23,42,.08);
    overflow:hidden;
    pointer-events:none;
  }
  .sg-range-fill{
    height: 100%;
    width: 0%;
    border-radius: 999px;
    background: linear-gradient(90deg, rgba(13,110,253,.85) 0%, rgba(99,102,241,.85) 60%, rgba(16,185,129,.75) 100%);
  }
  .sg-range-fill-green{
    background: linear-gradient(90deg, rgba(34,197,94,.85) 0%, rgba(16,185,129,.85) 55%, rgba(13,110,253,.55) 100%);
  }

  .sg-range{
    width: 100%;
    margin: 0;
    padding: 0;
    background: transparent;
    outline: none;
    -webkit-appearance: none;
    appearance: none;
    position: relative;
    z-index: 2;
    height: 32px;
  }
  .sg-range::-webkit-slider-runnable-track{
    height: 8px;
    background: transparent;
    border: 0;
  }
  .sg-range::-webkit-slider-thumb{
    -webkit-appearance: none;
    appearance: none;
    width: 18px;
    height: 18px;
    border-radius: 999px;
    background: #22c55e;
    border: 3px solid #fff;
    box-shadow: 0 10px 18px rgba(15,23,42,.16);
    margin-top: -5px;
    cursor: pointer;
  }
  .sg-range:focus::-webkit-slider-thumb{
    box-shadow: 0 0 0 6px rgba(34,197,94,.18), 0 10px 18px rgba(15,23,42,.16);
  }
  .sg-range::-moz-range-track{
    height: 8px;
    background: transparent;
    border: 0;
  }
  .sg-range::-moz-range-thumb{
    width: 18px;
    height: 18px;
    border-radius: 999px;
    background: #22c55e;
    border: 3px solid #fff;
    box-shadow: 0 10px 18px rgba(15,23,42,.16);
    cursor: pointer;
  }
  .sg-range::-moz-focus-outer{ border: 0; }

  .sg-bubble{
    position: absolute;
    top: 0;
    transform: translateX(-50%);
    padding: .18rem .5rem;
    border-radius: 999px;
    font-size: .78rem;
    font-weight: 900;
    background: rgba(15, 23, 42, .92);
    color: #fff;
    box-shadow: 0 10px 22px rgba(15,23,42,.18);
    pointer-events: none;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    transition: opacity .12s ease, transform .12s ease, visibility .12s ease;
  }
  .sg-bubble::after{
    content:"";
    position:absolute;
    left:50%;
    bottom:-6px;
    transform: translateX(-50%);
    width:0; height:0;
    border-left:6px solid transparent;
    border-right:6px solid transparent;
    border-top:6px solid rgba(15, 23, 42, .92);
  }
  .sg-bubble.is-show{
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) translateY(-1px);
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
  .sg-live{
    display:inline-flex;
    align-items:center;
    gap:.45rem;
    font-weight: 800;
    font-size: .85rem;
    color: rgba(15,23,42,.75);
  }
  .sg-live-sm{ font-size: .8rem; font-weight: 800; }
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

</style>
@endpush
