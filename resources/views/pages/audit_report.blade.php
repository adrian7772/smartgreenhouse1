@extends('layouts.master')
@section('title','Audit')

@section('content')
<div class="container-fluid">

  <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
    <div class="d-flex align-items-start gap-2">
      <span class="sg-ic sg-ic-soft"><i class="ti ti-shield-check"></i></span>
      <div class="pt-1">
        <h4 class="mb-1 fw-semibold">Audit (Ringkasan Sistem)</h4>
        <div class="text-muted small">
          Range: <span class="fw-semibold">{{ $rangeLabel }}</span>
          <span class="mx-1">•</span>
          {{ $since }} → {{ $now }}
        </div>
      </div>
    </div>

    <div class="d-flex gap-2 flex-wrap align-items-center">
      <form method="GET" action="{{ route('audit') }}" class="d-flex align-items-center gap-2">
        <span class="text-muted small d-none d-md-inline"><i class="ti ti-clock me-1"></i>Range</span>
        <select name="range" class="form-select form-select-sm sg-select" onchange="this.form.submit()">
          <option value="10m" {{ $range==='10m'?'selected':'' }}>10 menit</option>
          <option value="1h"  {{ $range==='1h'?'selected':'' }}>1 jam</option>
          <option value="24h" {{ $range==='24h'?'selected':'' }}>24 jam</option>
        </select>
      </form>

      <a class="btn btn-sm btn-outline-secondary sg-btn"
         href="{{ route('audit.export', ['range' => $range]) }}">
        <i class="ti ti-download me-1"></i> Export CSV
      </a>

      <button class="btn btn-sm btn-outline-secondary sg-btn" onclick="window.print()">
        <i class="ti ti-printer me-1"></i> Cetak
      </button>
    </div>
  </div>

  <div class="card sg-card mb-3">
    <div class="card-body">
      <div class="d-flex align-items-start gap-2 mb-2">
        <span class="sg-ic"><i class="ti ti-notes"></i></span>
        <div class="pt-1">
          <h6 class="mb-0 fw-semibold">Laporan Singkat</h6>
          <div class="text-muted small">Ringkasan naratif dan interpretasi sistem.</div>
        </div>
      </div>

      <div class="text-muted small sg-prose" style="white-space: pre-line;">
        {!! \Illuminate\Support\Str::markdown($desc ?? '') !!}
      </div>

      @if(!empty($interpretation) && is_array($interpretation))
        <hr class="my-3">
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="sg-ic sg-ic-mini sg-ic-info"><i class="ti ti-info-circle"></i></span>
          <div class="text-muted small fw-semibold">Interpretasi Sistem</div>
        </div>

        <ul class="mb-0 small text-muted sg-bullets">
          @foreach($interpretation as $line)
            <li>{!! $line !!}</li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>

  <div class="row g-3">

    <div class="col-lg-4 d-flex">
      <div class="card sg-card w-100">
        <div class="card-body d-flex flex-column">

          <div class="d-flex align-items-start gap-2 mb-3">
            <span class="sg-ic"><i class="ti ti-clock-play"></i></span>
            <div class="pt-1">
              <h6 class="mb-0 fw-semibold">Durasi Aktuator Menyala</h6>
              <div class="text-muted small">Total waktu perangkat berada pada kondisi <b>ON</b>.</div>
            </div>
          </div>

          <div class="vstack gap-2">
            @foreach(($act['durations'] ?? []) as $device => $sec)
              @php
                $d = strtolower((string)$device);
                $label = $d === 'fan' ? 'Kipas' : ($d === 'lamp' ? 'Lampu' : ($d === 'pump' ? 'Pompa' : strtoupper((string)$device)));
                $icon  = $d === 'fan' ? 'ti ti-wind' : ($d === 'lamp' ? 'ti ti-bulb' : ($d === 'pump' ? 'ti ti-droplet' : 'ti ti-activity'));
                $mins  = round(((int)($sec ?? 0))/60, 1);
              @endphp

              <div class="sg-kv sg-kv-ic">
                <div class="d-flex justify-content-between align-items-center">
                  <span class="d-inline-flex align-items-center gap-2">
                    <span class="sg-ic sg-ic-mini"><i class="{{ $icon }}"></i></span>
                    <span class="text-muted fw-semibold">{{ $label }}</span>
                  </span>

                  <span class="fw-semibold">{{ $mins }} menit</span>
                </div>
              </div>
            @endforeach
          </div>

          <div class="sg-footnote mt-auto">
            <span class="d-inline-flex align-items-center gap-2">
              <span class="sg-ic sg-ic-mini sg-ic-info"><i class="ti ti-info-circle"></i></span>
              <span class="text-muted small">Durasi dihitung dari log perubahan state (state_changed).</span>
            </span>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-8 d-flex">
      <div class="card sg-card w-100">
        <div class="card-body">
          <div class="d-flex align-items-start gap-2 mb-3">
            <span class="sg-ic sg-ic-soft"><i class="ti ti-chart-bar"></i></span>
            <div class="pt-1">
              <h6 class="mb-0 fw-semibold">Ringkasan Sensor (Avg / Min / Max)</h6>
              <div class="text-muted small">Rekap nilai sensor dalam periode.</div>
            </div>
          </div>

          <div class="sg-table-wrap">
            @include('partials.audit_sensor_table', ['data' => $sensor['period']])
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4 d-flex">
      <div class="card sg-card w-100">
        <div class="card-body">
          <div class="d-flex align-items-start gap-2 mb-3">
            <span class="sg-ic"><i class="ti ti-bell-ringing"></i></span>
            <div class="pt-1">
              <h6 class="mb-0 fw-semibold">Rekap Alert ({{ $rangeLabel }})</h6>
              <div class="text-muted small">Jumlah alert per jenis.</div>
            </div>
          </div>

          <div class="vstack gap-2">
            @php $totalAlerts = (int) collect($alertCounts ?? [])->sum('total'); @endphp

            <div class="d-flex justify-content-between align-items-center sg-kv">
              <span class="text-muted">Total</span>
              <span class="fw-semibold">{{ $totalAlerts }}</span>
            </div>

            <hr class="my-2">

            @forelse(($alertCounts ?? []) as $a)
              <div class="d-flex justify-content-between align-items-center sg-kv">
                <span class="text-muted">{{ $a->type }}</span>
                <span class="fw-semibold">{{ $a->total }}</span>
              </div>
            @empty
              <div class="text-muted">Tidak ada alert.</div>
            @endforelse
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-8 d-flex">
      <div class="card sg-card w-100">
        <div class="card-body d-flex flex-column">
          <div class="d-flex align-items-start gap-2 mb-3">
            <span class="sg-ic sg-ic-soft"><i class="ti ti-list-details"></i></span>
            <div class="pt-1">
              <h6 class="mb-0 fw-semibold">Log Aktuator ({{ $rangeLabel }})</h6>
              <div class="text-muted small">Riwayat aksi aktuator pada periode terpilih.</div>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table align-middle mb-0 sg-table">
              <thead>
                <tr>
                  <th style="width:190px;">Waktu</th>
                  <th style="width:130px;">Device</th>
                  <th>Action</th>
                  <th style="width:130px;">Actor</th>
                  <th style="width:140px;">Source</th>
                </tr>
              </thead>
              <tbody>
                @forelse(($act['logs'] ?? []) as $r)
                  <tr class="sg-row">
                    <td class="text-muted small">{{ $r->created_at }}</td>
                    <td class="fw-semibold text-uppercase">{{ $r->device }}</td>
                    <td>
                      <span class="fw-semibold">{{ $r->action }}</span>
                    </td>
                    <td>{{ $r->actor_type }}</td>
                    <td class="text-muted small">{{ $r->source }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="text-muted text-center py-4">Tidak ada log.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <div class="sg-footnote mt-3">
            <span class="d-inline-flex align-items-center gap-2">
              <span class="sg-ic sg-ic-mini sg-ic-info"><i class="ti ti-info-circle"></i></span>
              <span class="text-muted small">
                Export CSV menyertakan: threshold, ringkasan sensor, durasi ON, dan log aktuator.
              </span>
            </span>
          </div>
        </div>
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

  .sg-footnote{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap: .75rem;
    padding-top: .75rem;
    border-top: 1px dashed rgba(15,23,42,.10);
  }

  .sg-btn{
    border-radius: 10px !important;
    padding: 8px 12px;
  }

  .sg-select{
    border-radius: 10px;
    border-color: rgba(15,23,42,.12);
    box-shadow: none;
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
    transition: background-color .15s ease;
  }
  .sg-row:hover{
    background: rgba(13,110,253,.04);
  }

  .sg-kv{
    padding: .45rem .55rem;
    border-radius: 12px;
    border: 1px solid rgba(15,23,42,.08);
    background: linear-gradient(180deg, rgba(15,23,42,.015), rgba(15,23,42,0));
  }
  .sg-kv-ic{
    padding: .55rem .6rem;
  }

  .sg-prose :is(p, ul, ol){
    margin-bottom: .55rem;
  }
  .sg-prose :is(h1,h2,h3,h4,h5,h6){
    margin: .5rem 0 .35rem;
  }
  .sg-prose code{
    font-size: .85em;
    background: rgba(15,23,42,.06);
    padding: .1rem .35rem;
    border-radius: 8px;
  }

  .sg-bullets{
    padding-left: 1.1rem;
  }
  .sg-bullets li{
    margin-bottom: .35rem;
  }

  .sg-table-wrap table{
    margin-bottom: 0;
  }
  .sg-table-wrap .table thead th{
    font-size: .75rem;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: rgba(15,23,42,.60);
    border-bottom: 1px solid rgba(15,23,42,.10) !important;
    padding-top: 14px;
    padding-bottom: 14px;
    white-space: nowrap;
  }
  .sg-table-wrap .table tbody td{
    border-top: 1px solid rgba(15,23,42,.06) !important;
    padding-top: 14px;
    padding-bottom: 14px;
    vertical-align: middle;
  }

  @media print{
    .btn, .sg-btn, select { display:none !important; }
    .sg-card{ box-shadow:none !important; }
  }
</style>
@endpush
