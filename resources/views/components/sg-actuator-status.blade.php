@props([
  'title' => 'Status',
  'icon' => 'ti ti-device-desktop-analytics',
  'device' => 'fan',
  'unit' => '',
])

<div class="card w-100">
  <div class="card-body">
    <div class="d-flex align-items-center justify-content-between mb-2">
      <div class="d-flex align-items-center gap-2">
        <i class="{{ $icon }} fs-5"></i>
        <h5 class="card-title fw-semibold mb-0">{{ $title }}</h5>
      </div>

      <span class="badge bg-secondary" id="sg-{{ $device }}-on">--</span>
    </div>

    <div class="row g-2 mt-1">
      <div class="col-6">
        <div class="text-muted small">Mode</div>
        <div class="fw-semibold" id="sg-{{ $device }}-mode">--</div>
      </div>
      <div class="col-6">
        <div class="text-muted small">Manual Override</div>
        <div class="fw-semibold" id="sg-{{ $device }}-override">--</div>
      </div>

      <div class="col-6">
        <div class="text-muted small">Threshold</div>
        <div class="fw-semibold" id="sg-{{ $device }}-threshold">--</div>
      </div>
      <div class="col-6">
        <div class="text-muted small">Keputusan Terakhir</div>
        <div class="fw-semibold" id="sg-{{ $device }}-decision">--</div>
      </div>

      <div class="col-12">
        <div class="text-muted small">Update Terakhir</div>
        <div class="fw-semibold" id="sg-{{ $device }}-updated">--</div>
      </div>
    </div>

    <div class="alert alert-info mt-3 mb-0 py-2">
      Mode <b>Read-only</b>: akun User hanya dapat melihat status.
    </div>
  </div>
</div>

@once
@push('scripts')
<script>
  async function sgFetchJSON(url) {
    const r = await fetch(url, { headers: { 'Accept': 'application/json' }});
    if (!r.ok) throw new Error(`HTTP ${r.status}`);
    return await r.json();
  }

  function sgFmt(val, fallback='--') {
    return (val === null || val === undefined || val === '') ? fallback : val;
  }

  function sgBoolText(v) {
    const b = (v === true || v === 1 || v === "1");
    return b ? 'Ya' : 'Tidak';
  }

  function sgOnBadge(el, isOn) {
    const b = (isOn === true || isOn === 1 || isOn === "1");
    el.textContent = b ? 'ON' : 'OFF';
    el.className = 'badge ' + (b ? 'bg-success' : 'bg-secondary');
  }

  async function sgRefreshActuator(device) {
    const data = await sgFetchJSON(`/api/actuators/state?device=${device}`);

    const onEl = document.getElementById(`sg-${device}-on`);
    const modeEl = document.getElementById(`sg-${device}-mode`);
    const ovEl = document.getElementById(`sg-${device}-override`);
    const thEl = document.getElementById(`sg-${device}-threshold`);
    const decEl = document.getElementById(`sg-${device}-decision`);
    const upEl = document.getElementById(`sg-${device}-updated`);

    if (onEl) sgOnBadge(onEl, data.is_on);
    if (modeEl) modeEl.textContent = sgFmt((data.mode || '').toUpperCase(), '--');
    if (ovEl) ovEl.textContent = sgBoolText(data.manual_override);
    if (thEl) thEl.textContent = sgFmt(data.threshold, '--');
    if (decEl) decEl.textContent = sgBoolText(data.last_decision);
    if (upEl) upEl.textContent = sgFmt(data.updated_at, '--');
  }

  window.sgRefreshActuator = sgRefreshActuator;
</script>
@endpush
@endonce
