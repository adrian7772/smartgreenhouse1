@props(['title'=>'', 'value'=>'-', 'subtitle'=>'', 'icon'=>'ti ti-device-analytics'])
<div class="card w-100 h-100">
  <div class="card-body d-flex align-items-center justify-content-between">
    <div>
      <div class="text-muted small">{{ $title }}</div>
      <div class="fs-4 fw-semibold">{{ $value }}</div>
      @if($subtitle)<div class="small text-muted">{{ $subtitle }}</div>@endif
    </div>
    <div class="display-6"><i class="{{ $icon }}"></i></div>
  </div>
</div>
