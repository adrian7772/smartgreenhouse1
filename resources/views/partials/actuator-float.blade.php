
@php
  $READONLY = auth()->check() && !auth()->user()->is_admin;
@endphp

<style>

  .sg-fab{
    position: fixed;
    right: 14px;
    z-index: 99998;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 999px;
    border: 0;
    background: rgba(42,53,71,.92);
    color: #fff;
    box-shadow: 0 16px 40px rgba(42,53,71,.25);
    cursor: pointer;
    user-select: none;
  }
  .sg-fab i{ font-size: 18px; line-height: 1; }
  .sg-fab .txt{ font-size: 12.5px; font-weight: 900; }
  .sg-fab:active{ transform: translateY(1px); }

  #sgActFab{ top: 220px; }

  .sg-offcanvas{
    border: 0;
    box-shadow: -18px 0 60px rgba(42,53,71,.18);
  }
  .sg-offcanvas .offcanvas-header{
    border-bottom: 1px solid rgba(42,53,71,.08);
  }
  .sg-offcanvas .offcanvas-title{
    font-weight: 900;
    color: #2A3547;
    letter-spacing: .2px;
  }

  .sg-card{
    border: 1px solid rgba(42,53,71,.10);
    border-radius: 14px;
    background: rgba(236,242,255,.35);
    padding: 12px;
    margin-bottom: 12px;
  }
  .sg-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap: 10px;
  }
  .sg-name{
    display:flex;
    align-items:center;
    gap: 8px;
    font-weight: 900;
    color:#2A3547;
    margin:0;
    font-size: 13px;
  }
  .sg-pill{
    font-size: 12px;
    font-weight: 900;
    padding: 5px 10px;
    border-radius: 999px;
    background: rgba(42,53,71,.08);
    color:#2A3547;
    white-space: nowrap;
  }
  .sg-pill.on{ background: rgba(25,135,84,.12); color:#198754; }
  .sg-pill.off{ background: rgba(108,117,125,.12); color:#6c757d; }

  .sg-grid{
    display:grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-top: 10px;
  }
  .sg-label{ font-size: 12px; color:#5A6A85; margin-bottom: 4px; }
  .sg-muted{ font-size: 12px; color:#5A6A85; margin-top: 6px; }

  .sg-readonly{
    border: 1px solid rgba(13,110,253,.18);
    background: rgba(13,110,253,.06);
    color:#2A3547;
    border-radius: 12px;
    padding: 10px 12px;
    font-size: 12.5px;
    margin-bottom: 12px;
  }

  @media (max-width:576px){
    #sgActFab{ top: 200px; }
    .sg-grid{ grid-template-columns: 1fr; }
  }
</style>

<button
  id="sgActFab"
  class="sg-fab"
  type="button"
  data-bs-toggle="offcanvas"
  data-bs-target="#sgActOffcanvas"
  aria-controls="sgActOffcanvas"
>
  <i class="ti ti-settings"></i>
  <span class="txt">Kontrol alat</span>
</button>

<div class="offcanvas offcanvas-end sg-offcanvas" tabindex="-1" id="sgActOffcanvas" aria-labelledby="sgActOffcanvasLabel">
  <div class="offcanvas-header">
    <div>
      <h5 class="offcanvas-title" id="sgActOffcanvasLabel">Kontrol Alat</h5>
      <div id="sgActSub" class="sg-muted">Memuat status...</div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>

  <div class="offcanvas-body" data-sg-control="1">
    @if($READONLY)
      <div class="sg-readonly">
        Anda login sebagai <b>User</b>. Panel ini hanya untuk melihat status alat.
      </div>
    @endif

    <div class="sg-card">
      <div class="sg-row">
        <p class="sg-name"><i class="ti ti-wind"></i> Kipas</p>
        <span id="pill-fan" class="sg-pill">--</span>
      </div>

      <div class="sg-grid">
        <div>
          <div class="sg-label">Mode</div>
          <div class="btn-group" role="group" aria-label="Mode Fan">
            <input type="radio" class="btn-check" name="modeFan" id="modeFanAuto" autocomplete="off">
            <label class="btn btn-outline-success btn-sm" for="modeFanAuto">Auto</label>

            <input type="radio" class="btn-check" name="modeFan" id="modeFanManual" autocomplete="off">
            <label class="btn btn-outline-secondary btn-sm" for="modeFanManual">Manual</label>
          </div>
        </div>

        <div id="wrapFanManual">
          <div class="sg-label">Manual Override</div>
          <div class="form-check form-switch m-0">
            <input class="form-check-input" type="checkbox" role="switch" id="fanManualSwitch">
            <label class="form-check-label" id="fanManualLabel" for="fanManualSwitch">OFF</label>
          </div>
        </div>

        <div>
          <div class="sg-label">Threshold (°C)</div>
          <input type="range" class="form-range" min="20" max="40" step="0.5" id="fanThresh">
          <div class="sg-muted">Batas: <b><span id="fanThreshLbl">-</span>°C</b></div>
        </div>

        <div>
          <div class="sg-label">Update</div>
          <div class="fw-semibold" id="fanUpdated">-</div>
        </div>
      </div>
    </div>

    <div class="sg-card">
      <div class="sg-row">
        <p class="sg-name"><i class="ti ti-bulb"></i> Lampu</p>
        <span id="pill-lamp" class="sg-pill">--</span>
      </div>

      <div class="sg-grid">
        <div>
          <div class="sg-label">Mode</div>
          <div class="btn-group" role="group" aria-label="Mode Lamp">
            <input type="radio" class="btn-check" name="modeLamp" id="modeLampAuto" autocomplete="off">
            <label class="btn btn-outline-success btn-sm" for="modeLampAuto">Auto</label>

            <input type="radio" class="btn-check" name="modeLamp" id="modeLampManual" autocomplete="off">
            <label class="btn btn-outline-secondary btn-sm" for="modeLampManual">Manual</label>
          </div>
        </div>

        <div id="wrapLampManual">
          <div class="sg-label">Manual Override</div>
          <div class="form-check form-switch m-0">
            <input class="form-check-input" type="checkbox" role="switch" id="lampManualSwitch">
            <label class="form-check-label" id="lampManualLabel" for="lampManualSwitch">OFF</label>
          </div>
        </div>

        <div>
          <div class="sg-label">Batas Gelap (lux)</div>
          <input type="range" class="form-range" min="100" max="1500" step="50" id="lampThresh">
          <div class="sg-muted">Batas: <b><span id="lampThreshLbl">-</span> lux</b></div>
        </div>

        <div>
          <div class="sg-label">Update</div>
          <div class="fw-semibold" id="lampUpdated">-</div>
        </div>
      </div>
    </div>

    <div class="sg-card">
      <div class="sg-row">
        <p class="sg-name"><i class="ti ti-droplet"></i> Pompa</p>
        <span id="pill-pump" class="sg-pill">--</span>
      </div>

      <div class="sg-grid">
        <div>
          <div class="sg-label">Mode</div>
          <div class="btn-group" role="group" aria-label="Mode Pump">
            <input type="radio" class="btn-check" name="modePump" id="modePumpAuto" autocomplete="off">
            <label class="btn btn-outline-success btn-sm" for="modePumpAuto">Auto</label>

            <input type="radio" class="btn-check" name="modePump" id="modePumpManual" autocomplete="off">
            <label class="btn btn-outline-secondary btn-sm" for="modePumpManual">Manual</label>
          </div>
        </div>

        <div id="wrapPumpManual">
          <div class="sg-label">Manual Override</div>
          <div class="form-check form-switch m-0">
            <input class="form-check-input" type="checkbox" role="switch" id="pumpManualSwitch">
            <label class="form-check-label" id="pumpManualLabel" for="pumpManualSwitch">OFF</label>
          </div>
        </div>

        <div>
          <div class="sg-label">Batas Otomatis (%)</div>
          <input type="range" class="form-range" min="20" max="80" step="1" id="pumpThresh">
          <div class="sg-muted">Batas: <b><span id="pumpThreshLbl">-</span>%</b></div>
        </div>

        <div>
          <div class="sg-label">Update</div>
          <div class="fw-semibold" id="pumpUpdated">-</div>
        </div>
      </div>
    </div>

    <div class="d-flex gap-2">
      <button id="sgActHide5m" class="btn btn-outline-secondary btn-sm" type="button">Sembunyikan 5 menit</button>
    </div>

    <div class="sg-muted">Auto refresh tiap 30 detik.</div>
  </div>
</div>

<script>
(function(){
  const READONLY = @json($READONLY);
  const POLL_MS = 30000;

  const actEl = document.getElementById('sgActOffcanvas');
  const actFab = document.getElementById('sgActFab');
  const staleFab = document.getElementById('sgStaleFab');
  const staleEl = document.getElementById('sgStaleOffcanvas');

  const actOff = actEl ? bootstrap.Offcanvas.getOrCreateInstance(actEl) : null;

  async function sgFetchJSON(url){
    const r = await fetch(url, { headers:{'Accept':'application/json'}, cache:'no-store' });
    if(!r.ok) throw new Error('HTTP '+r.status);
    return r.json();
  }

  async function saveState(patch){
    if (READONLY) return;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    const r = await fetch('/api/actuators/state', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        ...(csrf ? {'X-CSRF-TOKEN': csrf} : {}),
      },
      body: JSON.stringify(patch),
    });

    if(!r.ok){
      const txt = await r.text().catch(()=> '');
      console.error('saveState failed', r.status, txt);
      throw new Error('SAVE_FAILED_'+r.status);
    }
    return r.json();
  }

  function setPill(id, isOn){
    const el = document.getElementById(id);
    if(!el) return;
    const on = !!isOn;
    el.textContent = on ? 'ON' : 'OFF';
    el.className = 'sg-pill ' + (on ? 'on' : 'off');
  }

  function setManualBlock(device, mode){
    const wrap = document.getElementById(`wrap${device}Manual`);
    const sw   = document.getElementById(`${device.toLowerCase()}ManualSwitch`);
    if(!wrap || !sw) return;

    if(mode === 'auto'){
      wrap.classList.add('d-none');
      sw.disabled = true;
    }else{
      wrap.classList.remove('d-none');
      sw.disabled = READONLY;
    }
  }

  function setManualSwitch(deviceLower, v){
    const sw = document.getElementById(`${deviceLower}ManualSwitch`);
    const lb = document.getElementById(`${deviceLower}ManualLabel`);
    if(sw) sw.checked = !!v;
    if(lb) lb.textContent = v ? 'ON' : 'OFF';
  }

  function setThresh(deviceLower, v){
    const el = document.getElementById(`${deviceLower}Thresh`);
    const lb = document.getElementById(`${deviceLower}ThreshLbl`);
    if(el) el.value = v;
    if(lb) lb.textContent = v;
  }

  function setUpdated(deviceLower, v){
    const el = document.getElementById(`${deviceLower}Updated`);
    if(el) el.textContent = v || '-';
  }

  function setModeRadio(device, mode){
    const a = document.getElementById(`mode${device}Auto`);
    const m = document.getElementById(`mode${device}Manual`);
    if(a) a.checked = (mode === 'auto');
    if(m) m.checked = (mode === 'manual');
    setManualBlock(device, mode);
  }

  async function loadDevice(device){
    const d = await sgFetchJSON(`/api/actuators/state?device=${device}`);
    setPill(`pill-${device}`, d.is_on);
    setModeRadio(device.charAt(0).toUpperCase()+device.slice(1), d.mode || 'auto');

    setManualSwitch(device, !!d.manual_override);
    if(d.threshold !== null && d.threshold !== undefined) setThresh(device, Number(d.threshold));
    setUpdated(device, d.updated_at || '-');
    return d;
  }

  async function poll(){
    try{
      await Promise.all([ loadDevice('fan'), loadDevice('lamp'), loadDevice('pump') ]);
      const sub = document.getElementById('sgActSub');
      if(sub) sub.textContent = READONLY ? 'Mode lihat saja (User)' : 'Siap dikontrol (Admin)';
    }catch(e){
      console.warn('actuator poll failed', e);
    }
  }

  const debounce = (fn, ms=500) => {
    let t=null; return (...args)=>{ clearTimeout(t); t=setTimeout(()=>fn(...args), ms); };
  };

  function wire(){

    actEl?.addEventListener('show.bs.offcanvas', () => {

      if(staleFab) staleFab.classList.add('d-none');

      if(staleEl){
        const st = bootstrap.Offcanvas.getInstance(staleEl);
        if(st) st.hide();
      }
    });

    actEl?.addEventListener('hidden.bs.offcanvas', () => {

      if(staleFab) staleFab.classList.remove('d-none');
    });

    const btn5 = document.getElementById('sgActHide5m');
    btn5?.addEventListener('click', ()=>{
      try{ localStorage.setItem('sg_act_hide_until', String(Date.now() + 5*60*1000)); }catch(e){}
      actOff?.hide();
    });

    actFab?.addEventListener('click', (e)=>{
      try{
        const until = parseInt(localStorage.getItem('sg_act_hide_until')||'0',10);
        if(until && Date.now() < until){
          e.preventDefault();
          e.stopPropagation();
          return false;
        }
      }catch(err){}
    });

    if(READONLY){

      document.querySelectorAll('#sgActOffcanvas button, #sgActOffcanvas input').forEach(el=>{
        el.disabled = true;
      });
      return;
    }

    const bindMode = (device, autoId, manId) => {
      const auto = document.getElementById(autoId);
      const man  = document.getElementById(manId);

      auto?.addEventListener('change', async ()=>{
        if(!auto.checked) return;
        await saveState({ device, mode:'auto', source:'frontend' });
        await poll();
      });

      man?.addEventListener('change', async ()=>{
        if(!man.checked) return;
        await saveState({ device, mode:'manual', source:'frontend' });
        await poll();
      });
    };
    bindMode('fan','modeFanAuto','modeFanManual');
    bindMode('lamp','modeLampAuto','modeLampManual');
    bindMode('pump','modePumpAuto','modePumpManual');

    const bindManual = (device, swId, lbId) => {
      const sw = document.getElementById(swId);
      const lb = document.getElementById(lbId);
      sw?.addEventListener('change', async ()=>{
        const v = !!sw.checked;
        if(lb) lb.textContent = v ? 'ON' : 'OFF';
        await saveState({ device, manual_override: v, source:'frontend' });
        await poll();
      });
    };
    bindManual('fan','fanManualSwitch','fanManualLabel');
    bindManual('lamp','lampManualSwitch','lampManualLabel');
    bindManual('pump','pumpManualSwitch','pumpManualLabel');

    const bindThresh = (device, sliderId, lblId) => {
      const el = document.getElementById(sliderId);
      const lb = document.getElementById(lblId);
      if(!el) return;

      el.addEventListener('input', ()=>{ if(lb) lb.textContent = el.value; });

      const send = debounce(async ()=>{
        const v = Number(el.value);
        if(lb) lb.textContent = v;
        await saveState({ device, threshold: v, source:'frontend' });
        await poll();
      }, 500);

      el.addEventListener('change', send);
    };
    bindThresh('fan','fanThresh','fanThreshLbl');
    bindThresh('lamp','lampThresh','lampThreshLbl');
    bindThresh('pump','pumpThresh','pumpThreshLbl');
  }

  // start
  wire();
  poll();
  setInterval(poll, POLL_MS);
})();
</script>
