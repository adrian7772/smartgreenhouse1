@extends('layouts.master')
@section('title', 'Kelembapan Tanah - Smart Greenhouse')
@section('content')
<div class="row g-3">
  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <div id="gauge-klemb" class="mb-2"></div>
        <div class="text-center text-muted small">Kelembapan Terkini</div>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="card-title fw-semibold mb-0">Grafik Kelembapan (per 5 menit)</h5>
          <span class="badge badge-sg">gauge/3s • chart/5m</span>
        </div>
        <div id="chart-kleb" style="height:320px;"><div class="skeleton w-100 h-100 rounded-3"></div></div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(async function(){

  const gauge = createGauge(document.querySelector('#gauge-klemb'), 100, 'Kelembapan', '%', colorKlemb);

  gauge.set((await sgFetch('/api/reading?sensor=kelembapan_tanah')).value);

  setInterval(async ()=>{
    const r = await sgFetch('/api/reading?sensor=kelembapan_tanah');
    gauge.set(r.value);
  }, 3000);

  const el=document.querySelector('#chart-kleb');
  el.querySelector('.skeleton')?.remove();

  const init = await sgFetch('/api/timeseries?sensor=kelembapan_tanah&points=24');
  let data = init.values.slice(), labels = init.labels.slice();

  const chart = new ApexCharts(el, {
    series:[{ name:'Kelembapan Tanah (%)', data }],
    chart:{
      type:'area',
      height:320,

      toolbar:{
        show:true,
        tools:{
          download:true,
          selection:true,
          zoom:true,
          zoomin:true,
          zoomout:true,
          pan:true,
          reset:true
        },
        autoSelected:'zoom'
      },

      zoom:{
        enabled:true,
        type:'x',
        autoScaleYaxis:true
      },

      selection:{
        enabled:false,
        fill:{ type:'solid', color:'#999', opacity:0.15 },
        stroke:{ width:1, dashArray:4, opacity:0.6 }
      },

      animations:{
        enabled:true,
        easing:'easeinout',
        speed:600,
        animateGradually:{enabled:true,delay:100},
        dynamicAnimation:{enabled:true,speed:400}
      }
    },
    stroke:{ curve:'smooth', width:3 },
    markers:{ size:0 },
    xaxis:{ categories: labels, tickAmount:6, labels:{ rotate:-45, style:{fontSize:'11px'} } },
    yaxis:{ max:100, min:0, decimalsInFloat:1, labels:{ formatter:v=>v.toFixed(1)+'%' } },
    tooltip:{ y:{ formatter:v=>v.toFixed(1)+'%' } },
    grid:{ borderColor:'#eee', strokeDashArray:4 }
  });

  chart.render();

  setInterval(async ()=>{
    const r = await sgFetch('/api/reading?sensor=kelembapan_tanah');
    data.push(r.value); labels.push(r.time);
    if(data.length>24){ data.shift(); labels.shift(); }
    chart.updateSeries([{ data }], true);
    chart.updateOptions({ xaxis:{ categories: labels } });
  }, 300000);
})();
</script>
@endpush
