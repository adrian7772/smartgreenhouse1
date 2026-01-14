
@php

@endphp

<div class="table-responsive">
  <table class="table align-middle mb-0">
    <thead>
      <tr>
        <th style="min-width: 180px;">Sensor</th>
        <th class="text-end" style="width: 80px;">N</th>
        <th class="text-end" style="width: 120px;">Avg</th>
        <th class="text-end" style="width: 120px;">Min</th>
        <th class="text-end" style="width: 120px;">Max</th>
      </tr>
    </thead>

    <tbody>
      @forelse($data as $label => $s)
        @php
          $n   = (int)($s->n ?? 0);
          $avg = ($s && $s->avg !== null) ? number_format($s->avg, 2) : '-';
          $min = ($s && $s->min !== null) ? number_format($s->min, 2) : '-';
          $max = ($s && $s->max !== null) ? number_format($s->max, 2) : '-';
        @endphp

        <tr>
          <td class="fw-semibold">{{ $label }}</td>
          <td class="text-end text-muted">{{ $n }}</td>
          <td class="text-end">{{ $avg }}</td>
          <td class="text-end">{{ $min }}</td>
          <td class="text-end">{{ $max }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="5" class="text-muted text-center py-4">
            Tidak ada data sensor pada periode ini.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
