
<style>
  :root{
    --sg-text: #2A3547;
    --sg-muted: #5A6A85;
    --sg-line: rgba(42,53,71,.10);

    --sg-danger: #DC3545;
    --sg-danger-ink: #B42318;
    --sg-danger-bg: rgba(220,53,69,.10);

    --sg-surface: rgba(255,255,255,.92);
    --sg-surface-strong: rgba(255,255,255,.98);
    --sg-shadow: 0 18px 50px rgba(42,53,71,.16);
    --sg-radius: 16px;
  }

  .sg-stale-panel{
    position: fixed;
    right: 18px;
    top: 88px;
    z-index: 99999;
    width: 400px;
    max-width: calc(100vw - 36px);

    transform: translateX(120%);
    opacity: 0;
    transition: transform .28s ease, opacity .28s ease;
    pointer-events: none;
  }
  .sg-stale-panel.sg-open{
    transform: translateX(0);
    opacity: 1;
  }

  .sg-stale-card{
    pointer-events: auto;
    border-radius: var(--sg-radius);
    overflow: hidden;
    border: 1px solid var(--sg-line);
    background: linear-gradient(180deg, var(--sg-surface-strong), var(--sg-surface));
    box-shadow: var(--sg-shadow);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
  }

  @keyframes sgPulse {
    0%   { transform: scale(1);   box-shadow: 0 0 0 0 rgba(220,53,69,.35); }
    70%  { transform: scale(1.03); box-shadow: 0 0 0 10px rgba(220,53,69,0); }
    100% { transform: scale(1);   box-shadow: 0 0 0 0 rgba(220,53,69,0); }
  }
  @keyframes sgItemIn {
    from { opacity: 0; transform: translateY(6px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .sg-stale-head{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap: 12px;
    padding: 14px 14px 12px 14px;
    border-bottom: 1px solid rgba(42,53,71,.08);
  }

  .sg-stale-head-left{
    display:flex;
    gap: 10px;
    min-width: 0;
    align-items:flex-start;
  }

  .sg-stale-hero{
    width: 38px; height: 38px;
    border-radius: 12px;
    display:flex;
    align-items:center;
    justify-content:center;
    background: var(--sg-danger-bg);
    color: var(--sg-danger);
    flex: 0 0 auto;
    animation: sgPulse 2.2s ease-in-out infinite;
  }
  .sg-stale-hero i{ font-size: 20px; }

  .sg-stale-title{
    margin:0;
    font-size: 14px;
    font-weight: 900;
    color: var(--sg-text);
    line-height: 1.2;
    letter-spacing: .2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 260px;
  }

  .sg-stale-sub{
    margin-top:4px;
    font-size: 12.5px;
    color: var(--sg-muted);
    line-height: 1.3;
  }

  .sg-stale-meta{
    margin-top: 8px;
    display:flex;
    gap:8px;
    flex-wrap: wrap;
  }

  .sg-pill{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding: 5px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 800;
    border: 1px solid rgba(42,53,71,.10);
    background: rgba(236,242,255,.55);
    color: var(--sg-text);
  }
  .sg-pill i{ font-size: 14px; opacity:.9; }

  .sg-pill--danger{
    border-color: rgba(220,53,69,.20);
    background: rgba(220,53,69,.10);
    color: var(--sg-danger-ink);
  }

  .sg-stale-x{
    width: 34px; height: 34px;
    border-radius: 12px;
    display:flex;
    align-items:center;
    justify-content:center;
    border: 1px solid rgba(42,53,71,.10);
    background: rgba(255,255,255,.75);
    color: var(--sg-muted);
    cursor:pointer;
    flex: 0 0 auto;
  }
  .sg-stale-x:hover{
    background: rgba(236,242,255,.85);
    color: var(--sg-text);
  }

  .sg-stale-body{
    padding: 12px 14px 14px 14px;
  }

  .sg-stale-list{
    display:grid;
    gap:10px;
    margin: 10px 0 0 0;
    padding:0;
    list-style:none;
  }

  .sg-stale-item{
    background: rgba(236,242,255,.55);
    border: 1px solid rgba(93,135,255,.10);
    border-radius: 14px;
    padding: 10px 12px;
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:10px;
    animation: sgItemIn .24s ease both;
  }

  .sg-stale-item-left{
    min-width:0;
    flex: 1 1 auto;
  }

  .sg-stale-name{
    display:flex;
    align-items:center;
    gap:8px;
    min-width:0;
  }
  .sg-stale-name .ic{
    width: 22px;
    height: 22px;
    border-radius: 8px;
    display:flex;
    align-items:center;
    justify-content:center;
    background: rgba(93,135,255,.10);
    color: #5D87FF;
    flex: 0 0 auto;
  }
  .sg-stale-name .ic i{ font-size: 14px; }

  .sg-stale-item .l1{
    font-size: 13px;
    font-weight: 900;
    margin:0;
    color: var(--sg-text);
    line-height: 1.2;

    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .sg-stale-item .l2{
    margin-top:6px;
    font-size: 12px;
    color: var(--sg-muted);
    white-space: nowrap;
    overflow:hidden;
    text-overflow: ellipsis;
    max-width: 250px;
  }

  .sg-stale-badge{
    font-size: 12px;
    font-weight: 900;
    padding: 6px 10px;
    border-radius: 999px;
    background: rgba(220,53,69,.10);
    color: var(--sg-danger-ink);
    border: 1px solid rgba(220,53,69,.18);

    max-width: 150px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    flex: 0 0 auto;
  }

.sg-stale-name .ic-default{
  background: rgba(93,135,255,.12);
  color: #5D87FF;
}

.sg-stale-name .ic-light{
  background: rgba(245,158,11,.18);
  color: #F59E0B;
}

.sg-stale-name .ic-soil{
  background: rgba(34,197,94,.18);
  color: #22C55E;
}

  @media (max-width: 420px){
    .sg-stale-badge{
      white-space: normal;
      line-height: 1.15;
      max-width: 140px;
    }
  }

  .sg-stale-actions{
    display:flex;
    gap:8px;
    margin-top: 12px;
  }

  .sg-stale-btn{
    border: 1px solid rgba(42,53,71,.12);
    background: rgba(255,255,255,.85);
    color: var(--sg-text);
    border-radius: 12px;
    padding: 8px 10px;
    font-size: 12.5px;
    font-weight: 800;
    display:inline-flex;
    align-items:center;
    gap:8px;
  }
  .sg-stale-btn:hover{ background: rgba(236,242,255,.85); }

  .sg-stale-btn--danger{
    border-color: rgba(220,53,69,.18);
    background: rgba(220,53,69,.10);
    color: var(--sg-danger-ink);
  }
  .sg-stale-btn--danger:hover{ background: rgba(220,53,69,.14); }

  .sg-stale-handle{
    position: fixed;
    right: 12px;
    top: 160px;
    z-index: 99999;

    display: none;
    align-items: center;
    gap: 10px;

    padding: 10px 12px;
    border-radius: 999px;
    border: 1px solid rgba(220,53,69,.35);
    background: rgba(220,53,69,.95);
    color: #fff;
    box-shadow: 0 16px 40px rgba(220,53,69,.25);
    cursor: pointer;
    user-select: none;
    pointer-events: auto;
  }
  .sg-stale-handle i{
    font-size: 18px; line-height: 1;
    animation: sgPulse 2.2s ease-in-out infinite;
  }
  .sg-stale-handle .txt{ font-size: 12.5px; font-weight: 900; }
  .sg-stale-handle .count{
    font-size: 12px;
    font-weight: 900;
    padding: 3px 8px;
    border-radius: 999px;
    background: rgba(255,255,255,.18);
    border: 1px solid rgba(255,255,255,.22);
  }

  @media (max-width: 576px){
    .sg-stale-panel{
      right: 12px;
      left: 12px;
      width:auto;
      max-width:none;
      top: 76px;
    }
    .sg-stale-handle{
      top: 120px;
      right: 10px;
    }
    .sg-stale-item .l2{ max-width: 200px; }
    .sg-stale-title{ max-width: 210px; }
  }
</style>

<div id="sgStalePanel" class="sg-stale-panel" aria-live="polite" aria-atomic="true">
  <div class="sg-stale-card">
    <div class="sg-stale-head">
      <div class="sg-stale-head-left">
        <div class="sg-stale-hero" aria-hidden="true">
          <i class="ti ti-alert-triangle"></i>
        </div>

        <div style="min-width:0;">
          <p class="sg-stale-title">Sensor tidak mengirim data</p>
          <div id="sgStaleMsg" class="sg-stale-sub">Sedang mengecek status...</div>

          <div class="sg-stale-meta">
            <span id="sgStaleCountPill" class="sg-pill sg-pill--danger" style="display:none;">
              <i class="ti ti-bell-ringing"></i>
              <span id="sgStaleCountText">0</span> sensor
            </span>
          </div>
        </div>
      </div>

      <button id="sgStaleHideBtn" class="sg-stale-x" type="button" aria-label="Hide">
        <i class="ti ti-x"></i>
      </button>
    </div>

    <div class="sg-stale-body">
      <ul id="sgStaleList" class="sg-stale-list"></ul>

      <div class="sg-stale-actions">
        <button id="sgStaleClose5m" class="sg-stale-btn sg-stale-btn--danger" type="button">
          <i class="ti ti-eye-off"></i>
          Sembunyikan 5 menit
        </button>
      </div>
    </div>
  </div>
</div>

<div id="sgStaleHandle" class="sg-stale-handle" title="Klik untuk buka">
  <i class="ti ti-alert-triangle"></i>
  <span class="txt">Sensor Error</span>
  <span id="sgStaleHandleCount" class="count" style="display:none;">0</span>
</div>

<script>
(function(){
  const panel   = document.getElementById('sgStalePanel');
  const handle  = document.getElementById('sgStaleHandle');

  const msg     = document.getElementById('sgStaleMsg');
  const listEl  = document.getElementById('sgStaleList');

  const btnHide   = document.getElementById('sgStaleHideBtn');
  const btnClose5 = document.getElementById('sgStaleClose5m');

  const countPill = document.getElementById('sgStaleCountPill');
  const countText = document.getElementById('sgStaleCountText');
  const handleCount = document.getElementById('sgStaleHandleCount');

  const LS_HIDE = 'sg_stale_ui_hidden';
  const LS_DISMISS_AT = 'sg_stale_dismiss_at';

  const DISMISS_MIN = 5;
  const POLL_MS = 10000;

  function nowMs(){ return Date.now(); }

  function isDismissed(){
    try{
      const t = parseInt(localStorage.getItem(LS_DISMISS_AT) || '0', 10);
      if(!t) return false;
      return (nowMs() - t) < (DISMISS_MIN * 60 * 1000);
    }catch(e){ return false; }
  }

  function setDismiss(){
    try{ localStorage.setItem(LS_DISMISS_AT, String(nowMs())); }catch(e){}
  }

  function isHiddenUI(){
    try{ return localStorage.getItem(LS_HIDE) === '1'; }catch(e){ return false; }
  }

  function setHiddenUI(v){
    try{ localStorage.setItem(LS_HIDE, v ? '1' : '0'); }catch(e){}
  }

  function openPanel(){
    if(panel) panel.classList.add('sg-open');
    if(handle) handle.style.display = 'none';
    setHiddenUI(false);
  }

  function hideToHandle(){
    if(panel) panel.classList.remove('sg-open');
    if(handle) handle.style.display = 'flex';
    setHiddenUI(true);
  }

  function closeAll(){
    if(panel) panel.classList.remove('sg-open');
    if(handle) handle.style.display = 'none';
    if(countPill) countPill.style.display = 'none';
    if(handleCount) handleCount.style.display = 'none';
  }

  function esc(s){
    if(s === null || s === undefined) return '';
    return String(s)
      .replaceAll('&','&amp;')
      .replaceAll('<','&lt;')
      .replaceAll('>','&gt;')
      .replaceAll('"','&quot;')
      .replaceAll("'","&#039;");
  }

  function setCounts(n){
    if(!countPill || !countText || !handleCount) return;
    if(n > 0){
      countText.textContent = String(n);
      countPill.style.display = 'inline-flex';
      handleCount.textContent = String(n);
      handleCount.style.display = 'inline-flex';
    }else{
      countPill.style.display = 'none';
      handleCount.style.display = 'none';
    }
  }

  function iconFor(sensor){
    const key = String(sensor.key || '').toLowerCase();
    const label = String(sensor.label || '').toLowerCase();

    const s = key + ' ' + label;

    if (s.includes('suhu') || s.includes('temp')) return 'ti ti-temperature';
    if (s.includes('kelembapan tanah') || s.includes('soil')) return 'ti ti-plant-2';
    if (s.includes('kelembapan') || s.includes('humid')) return 'ti ti-droplet';
    if (s.includes('cahaya') || s.includes('light') || s.includes('lux')) return 'ti ti-sun';

    return 'ti ti-sensor';
  }

  function renderList(staleSensors){
    if(!listEl) return;
    listEl.innerHTML = '';

    staleSensors.forEach((s, idx) => {
      const label = esc(s.label ?? s.key ?? 'Sensor');
      const staleFor = esc(s.stale_for_human ?? (s.minutes_since_last + ' menit'));
      const lastLocal = s.last_at_local ? esc(s.last_at_local) : '';
      const ic = iconFor(s);
const typeClass = (() => {
  const key = String(s.key || '').toLowerCase();
  const label = String(s.label || '').toLowerCase();
  const t = key + ' ' + label;

  if (t.includes('cahaya') || t.includes('light') || t.includes('lux')) {
    return 'ic-light';
  }

  if (t.includes('kelembapan tanah') || t.includes('soil')) {
    return 'ic-soil';
  }

  return 'ic-default';
})();



      const li = document.createElement('li');
      li.className = 'sg-stale-item';
      li.style.animationDelay = (Math.min(idx, 8) * 25) + 'ms';

      li.innerHTML = `
        <div class="sg-stale-item-left">
          <div class="sg-stale-name">
            <span class="ic ${typeClass}"><i class="${ic}"></i></span>
            <p class="l1">${label}</p>
          </div>
          <div class="l2">${s.is_never ? 'Belum pernah mengirim data' : ('Terakhir: ' + (lastLocal || '-'))}</div>
        </div>
        <div class="sg-stale-badge" title="${s.is_never ? 'Belum ada' : staleFor}">
          ${s.is_never ? 'Belum ada' : staleFor}
        </div>
      `;
      listEl.appendChild(li);
    });
  }

  async function poll(){
    if(isDismissed()){
      closeAll();
      return;
    }

    try{
      const res = await fetch('/api/sensor-health', {
        headers: { 'Accept':'application/json' },
        cache: 'no-store'
      });
      if(!res.ok) throw new Error('fetch fail');
      const j = await res.json();

      const any = !!j.any_stale;
      const staleMinutes = j.stale_minutes ?? 3;
      const list = Array.isArray(j.stale_sensors) ? j.stale_sensors : [];

      if(!any || list.length === 0){
        closeAll();
        return;
      }

      if(msg) msg.textContent = `Tidak ada update ≥ ${staleMinutes} menit.`;
      setCounts(list.length);
      renderList(list);

      if(isHiddenUI()){
        if(handle) handle.style.display = 'flex';
        if(panel) panel.classList.remove('sg-open');
      }else{
        openPanel();
      }
    }catch(e){
      closeAll();
    }
  }

  if(btnHide) btnHide.addEventListener('click', hideToHandle);
  if(handle) handle.addEventListener('click', openPanel);

  if(btnClose5) btnClose5.addEventListener('click', function(){
    setDismiss();
    closeAll();
  });

  closeAll();
  poll();
  setInterval(poll, POLL_MS);
})();
</script>
