```blade
@extends('layouts.master')
@section('title','Recent Activity')

@section('content')
<div class="row g-3">
  <div class="col-12">
    <div class="card sg-card">
      <div class="card-body">

        <div class="d-flex justify-content-between align-items-start mb-3">
          <div class="d-flex align-items-start gap-2">
            <span class="sg-ic sg-ic-soft"><i class="ti ti-history"></i></span>
            <div class="pt-1">
              <h5 class="card-title fw-semibold mb-1">Perubahan Terakhir</h5>
              <div class="text-muted small">Riwayat perubahan terbaru pada sistem (dummy maupun database remote).</div>
            </div>
          </div>

          <span class="badge sg-pill sg-pill-off audit-live-pill">
            <i class="ti ti-wifi me-1"></i> Live update
          </span>
        </div>

        <div class="table-responsive">
          <table class="table align-middle mb-0 sg-table" id="audit-table">
            <thead>
              <tr>
                <th style="width:64px;" class="ps-3">Id</th>
                <th style="width:280px;">Assigned</th>
                <th>Name</th>
                <th style="width:240px;">Change</th>
                <th style="width:210px;" class="audit-hide-sm">Waktu</th>
                <th style="width:170px;" class="text-end pe-3">Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td colspan="6" class="text-muted text-center py-5">
                  Belum ada data audit.
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="sg-footnote mt-3">
          <span class="d-inline-flex align-items-center gap-2">
            <span class="sg-live">
              <span class="sg-live-dot"></span>
              <span>Realtime</span>
            </span>
            <span class="text-muted small">Auto refresh: <b>15 detik</b></span>
          </span>

          <div class="d-flex align-items-center gap-2">
            <div class="text-muted small me-2" id="audit-page-info">Page 1</div>
            <div class="btn-group" role="group" aria-label="audit-pagination">
              <button class="btn btn-sm btn-outline-secondary sg-btn" id="audit-prev" disabled>
                <i class="ti ti-chevron-left"></i> Prev
              </button>
              <button class="btn btn-sm btn-outline-secondary sg-btn" id="audit-next" disabled>
                Next <i class="ti ti-chevron-right"></i>
              </button>
            </div>
          </div>
        </div>

        <div class="text-muted small mt-2">
          <i class="ti ti-info-circle me-1"></i>
          *Tampilan ini otomatis menyesuaikan baik data dummy maupun database (remote).
        </div>

      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  const useAudit = window.Audit?.latest ? window.Audit : null;
  const tbody = document.querySelector('#audit-table tbody');
  if(!useAudit || !tbody){
    tbody.innerHTML = `<tr><td colspan="6" class="text-muted text-center py-5">Audit service belum siap (remote tidak aktif).</td></tr>`;
    return;
  }

  const PAGE_SIZE = 5;
  let page = 1;

  const btnPrev = document.getElementById('audit-prev');
  const btnNext = document.getElementById('audit-next');
  const pageInfo = document.getElementById('audit-page-info');

  function badgePriority(r){
    const action = (r?.action || '').toLowerCase();

    if(action === 'state_changed'){
      return `<span class="badge bg-success-subtle text-success sg-badge">Perubahan Status</span>`;
    }
    if(action === 'mode_changed'){
      return `<span class="badge bg-info-subtle text-info sg-badge">Perubahan Mode</span>`;
    }
    if(action === 'threshold_changed'){
      return `<span class="badge bg-warning-subtle text-warning sg-badge">Perubahan Ambang</span>`;
    }
    return `<span class="badge bg-secondary-subtle text-secondary sg-badge">Perubahan</span>`;
  }

  function smallRole(actor){
    return {admin:'Site Admin', user:'User', system:'Automation', frontend:'Frontend'}[(actor||'').toLowerCase()] || 'User';
  }

  function fmtTime(iso){
    try{
      const d = new Date(iso);
      if (isNaN(d.getTime())) return '-';
      return d.toLocaleString([], { year:'numeric', month:'short', day:'2-digit', hour:'2-digit', minute:'2-digit' });
    }catch(e){
      return '-';
    }
  }

  function pickOn(val){
    if(val === null || typeof val === 'undefined') return null;
    if(typeof val === 'boolean') return val;
    if(typeof val === 'object') {
      if(Object.prototype.hasOwnProperty.call(val, 'is_on')) return !!val.is_on;
      return true;
    }
    return null;
  }

  function pickThreshold(val){
    if(val === null || typeof val === 'undefined') return null;
    if(typeof val === 'object' && Object.prototype.hasOwnProperty.call(val, 'threshold')) {
      const n = Number(val.threshold);
      return Number.isFinite(n) ? n : null;
    }
    return null;
  }

  function pickMode(val){
    if(val && typeof val === 'object' && Object.prototype.hasOwnProperty.call(val, 'mode')) return String(val.mode);
    return null;
  }

  function pickManualOverride(val){
    if(val && typeof val === 'object' && Object.prototype.hasOwnProperty.call(val, 'manual_override')) return !!val.manual_override;
    return null;
  }

  function changeLabel(r){
    const action = (r.action || '').toLowerCase();

    if(action === 'threshold_changed'){
      const a = pickThreshold(r.from);
      const b = pickThreshold(r.to);
      return `Threshold: ${a ?? '-'} → ${b ?? '-'}`;
    }
    if(action === 'mode_changed'){
      const a = pickMode(r.from);
      const b = pickMode(r.to);
      return `Mode: ${(a||'-').toUpperCase()} → ${(b||'-').toUpperCase()}`;
    }
    if(action === 'manual_override_changed'){
      const a = pickManualOverride(r.from);
      const b = pickManualOverride(r.to);
      return `Override: ${(a===null?'-':(a?'ON':'OFF'))} → ${(b===null?'-':(b?'ON':'OFF'))}`;
    }
    if(action === 'state_changed'){
      return `State`;
    }

    return action ? action.replaceAll('_',' ') : 'Change';
  }

  function actorInitials(actor){
    actor = (actor || '').trim();
    if(!actor) return 'U';
    return (actor[0] || 'U').toUpperCase();
  }

  function actorIcon(actor){
    actor = (actor || '').toLowerCase();
    if(actor === 'admin') return 'ti ti-shield-check';
    if(actor === 'system') return 'ti ti-robot';
    if(actor === 'user') return 'ti ti-user';
    return 'ti ti-activity';
  }

  function actorClass(actor){
    actor = (actor || '').toLowerCase();
    if(actor === 'admin') return 'sg-ava-admin';
    if(actor === 'system') return 'sg-ava-system';
    return '';
  }

  function deviceNameId(raw){
    const key = String(raw || '').trim().toLowerCase();
    if(!key) return '-';

    const map = {
      'fan': 'Kipas',
      'kipas': 'Kipas',
      'pump': 'Pompa',
      'pompa': 'Pompa',
      'lamp': 'Lampu',
      'light': 'Lampu',
      'lampu': 'Lampu',
      'heater': 'Pemanas',
      'pemanas': 'Pemanas',
      'mist': 'Penyemprot Kabut',
      'mister': 'Penyemprot Kabut',
      'humidifier': 'Pelembap',
      'pelembap': 'Pelembap',
      'vent': 'Ventilasi',
      'ventilation': 'Ventilasi',
      'servo': 'Servo',
      'valve': 'Katup',
      'katup': 'Katup'
    };

    return map[key] || raw;
  }

  async function render(){
    const need = page * PAGE_SIZE;
    const all = await useAudit.latest(need);
    const total = all.length;

    const start = (page - 1) * PAGE_SIZE;
    const rows = all.slice(start, start + PAGE_SIZE);

    btnPrev.disabled = page <= 1;
    btnNext.disabled = total < need;
    pageInfo.textContent = `Page ${page}`;

    if(!rows.length){
      tbody.innerHTML = `<tr><td colspan="6" class="text-muted text-center py-5">Belum ada data audit.</td></tr>`;
      return;
    }

    tbody.innerHTML = rows.map((r,i)=>{
      const actor  = r.actor || r.actor_type || 'frontend';
      const device = deviceNameId(r.device || '-');

      const toOn = pickOn(r.to);
      const fromOn = pickOn(r.from);

      const toStr = (toOn === null) ? '-' : (toOn ? 'ON' : 'OFF');
      const fromStr = (fromOn === null) ? '-' : (fromOn ? 'ON' : 'OFF');

      const timeStr = fmtTime(r.created_at);
      const changeStr = changeLabel(r);

      const actorLabel = (actor[0]||'').toUpperCase()+actor.slice(1);

      return `
        <tr class="sg-row">
          <td class="ps-3">${start + i + 1}</td>

          <td>
            <div class="d-flex align-items-center gap-2">
              <span class="sg-ava ${actorClass(actor)}">
                <i class="${actorIcon(actor)}"></i>
              </span>
              <div class="min-w-0">
                <div class="fw-semibold text-truncate">${actorLabel}</div>
                <div class="text-muted small">${smallRole(actor)}</div>
              </div>
            </div>
          </td>

          <td>
            <div class="fw-semibold">${device}</div>
            <div class="text-muted small audit-hide-sm">Aktuator</div>
          </td>

          <td>
            <div class="d-flex align-items-center flex-wrap gap-2">
              <span class="fw-semibold">${changeStr}</span>
              ${badgePriority(r)}
            </div>
          </td>

          <td class="audit-hide-sm">
            <span class="text-nowrap">${timeStr}</span>
          </td>

          <td class="text-end pe-3">
            <div class="sg-status">
              <div class="sg-status-top">
                <span class="sg-dot ${toStr==='ON'?'on':(toStr==='OFF'?'off':'')}"></span>
                <strong>${toStr}</strong>
              </div>
              <div class="text-muted small">${fromStr==='-'?'':'from '+fromStr}</div>
            </div>
          </td>
        </tr>`;
    }).join('');
  }

  btnPrev?.addEventListener('click', ()=>{
    if(page > 1){ page -= 1; render(); }
  });
  btnNext?.addEventListener('click', ()=>{
    page += 1; render();
  });

  render();

  window.addEventListener('audit:updated', ()=>{
    page = 1;
    render();
  });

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
    color: rgba(15,23,42,.75);
    background: linear-gradient(135deg, rgba(241,245,249,1) 0%, rgba(226,232,240,1) 55%, rgba(203,213,225,1) 100%);
    border-color: rgba(148,163,184,.35);
  }

  .sg-table thead th{
    font-size: .75rem;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: rgba(15,23,42,.60);
    border-bottom: 1px solid rgba(15,23,42,.10) !important;
    padding-top: 14px;
    padding-bottom: 14px;
    white-space: nowrap;
  }
  .sg-table tbody td{
    border-top: 1px solid rgba(15,23,42,.06) !important;
    padding-top: 14px;
    padding-bottom: 14px;
    vertical-align: middle;
  }
  .sg-row{
    transition: background-color .15s ease, transform .15s ease;
  }
  .sg-row:hover{
    background: rgba(13,110,253,.04);
  }

  .sg-ava{
    width: 34px; height: 34px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    border-radius: 12px;
    background: rgba(15,23,42,.04);
    border: 1px solid rgba(15,23,42,.08);
    color: rgba(15,23,42,.70);
    box-shadow: 0 8px 16px rgba(15,23,42,.05);
    flex: 0 0 auto;
  }

  .sg-ava.sg-ava-admin{
    color: rgba(34,197,94,1) !important;
    background: rgba(34,197,94,.10) !important;
    border-color: rgba(34,197,94,.25) !important;
    box-shadow:
      0 10px 22px rgba(34,197,94,.10),
      0 0 0 6px rgba(34,197,94,.12);
  }
  .sg-ava.sg-ava-system{
    color: rgba(59,130,246,1) !important;
    background: rgba(59,130,246,.10) !important;
    border-color: rgba(59,130,246,.25) !important;
    box-shadow:
      0 10px 22px rgba(59,130,246,.10),
      0 0 0 6px rgba(59,130,246,.12);
  }
  .sg-ava.sg-ava-admin i,
  .sg-ava.sg-ava-system i{
    color: inherit !important;
  }

  .sg-badge{
    border-radius: 999px;
    padding: 6px 10px;
    font-weight: 800;
    letter-spacing: .12px;
  }

  .sg-status{
    display: inline-flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 2px;
  }
  .sg-status-top{
    display:inline-flex;
    align-items:center;
    gap: 8px;
    justify-content:flex-end;
  }
  .sg-dot{
    width: 9px;
    height: 9px;
    border-radius: 999px;
    background: rgba(148,163,184,.9);
    box-shadow: 0 0 0 6px rgba(148,163,184,.16);
  }
  .sg-dot.on{
    background: rgba(34,197,94,1);
    box-shadow: 0 0 0 6px rgba(34,197,94,.16);
  }
  .sg-dot.off{
    background: rgba(239,68,68,1);
    box-shadow: 0 0 0 6px rgba(239,68,68,.14);
  }

  .sg-btn{
    border-radius: 10px !important;
    padding: 8px 12px;
  }
  .sg-btn:disabled{
    opacity: .55;
  }

  @media (max-width: 768px){
    .audit-hide-sm{ display:none; }
  }
</style>
@endpush
```
