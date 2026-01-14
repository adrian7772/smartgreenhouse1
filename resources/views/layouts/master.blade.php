<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title','Smart Greenhouse Dashboard')</title>

  <script>
    (function(){
      try{ if(localStorage.getItem('sg-mini')==='1'){ document.documentElement.classList.add('sg-mini'); } }
      catch(e){}
    })();
  </script>

  <style>
    #sg-page-loader{
      position: fixed;
      inset: 0;
      z-index: 999999;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(248, 250, 252, .92);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
    }
    #sg-page-loader .sg-loader-card{
      width: min(420px, calc(100vw - 40px));
      border-radius: 16px;
      padding: 18px 18px 16px;
      background: rgba(255,255,255,.82);
      border: 1px solid rgba(15,23,42,.10);
      box-shadow: 0 18px 50px rgba(2,6,23,.12);
    }
    #sg-page-loader .sg-top{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap: 12px;
      margin-bottom: 12px;
    }
    #sg-page-loader .sg-brand{
      display:flex;
      align-items:center;
      gap: 10px;
      min-width: 0;
    }
    #sg-page-loader .sg-dot{
      width: 10px;
      height: 10px;
      border-radius: 999px;
      background: linear-gradient(135deg, #22c55e, #2e7d32);
      box-shadow: 0 0 0 6px rgba(34,197,94,.12);
      flex: 0 0 auto;
    }
    #sg-page-loader .sg-title{
      margin: 0;
      font-weight: 800;
      font-size: 14px;
      color: #0f172a;
      letter-spacing: .2px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    #sg-page-loader .sg-sub{
      margin: 2px 0 0;
      font-size: 12px;
      color: rgba(15,23,42,.62);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    #sg-page-loader .sg-spinner{
      width: 34px;
      height: 34px;
      border-radius: 999px;
      border: 3px solid rgba(15,23,42,.10);
      border-top-color: rgba(34,197,94,.95);
      border-right-color: rgba(59,130,246,.55);
      animation: sgSpin 1s linear infinite;
      flex: 0 0 auto;
    }
    @keyframes sgSpin { to { transform: rotate(360deg); } }

    #sg-page-loader .sg-progress{
      width: 100%;
      height: 10px;
      border-radius: 999px;
      background: rgba(2,6,23,.06);
      border: 1px solid rgba(2,6,23,.08);
      overflow: hidden;
      position: relative;
    }
    #sg-page-loader .sg-bar{
      position:absolute;
      inset: 0;
      width: 38%;
      border-radius: 999px;
      background: linear-gradient(90deg,
        rgba(34,197,94,.20),
        rgba(34,197,94,.90),
        rgba(59,130,246,.55)
      );
      animation: sgSlide 1.25s ease-in-out infinite;
      opacity: .95;
    }
    @keyframes sgSlide {
      0%   { transform: translateX(-80%); }
      50%  { transform: translateX(80%); }
      100% { transform: translateX(180%); }
    }

    #sg-page-loader .sg-meta{
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap: 10px;
      margin-top: 10px;
      font-size: 12px;
      color: rgba(15,23,42,.60);
    }
    #sg-page-loader .sg-pill{
      display:inline-flex;
      align-items:center;
      gap: 6px;
      padding: 6px 10px;
      border-radius: 999px;
      background: rgba(2,6,23,.04);
      border: 1px solid rgba(2,6,23,.07);
      white-space: nowrap;
    }
    #sg-page-loader .sg-pill b{
      color: rgba(15,23,42,.85);
      font-weight: 800;
    }

    #sg-page-loader.sg-hide{
      opacity: 0;
      pointer-events: none;
      transition: opacity .22s ease;
    }
  </style>

  <script>
    (function(){
      const state = {
        pending: 0,
        pageLoaded: false,
        minShowUntil: Date.now() + 260,
        watchdogMs: 15000,
        watchdogTimer: null,
      };

      function byId(id){ return document.getElementById(id); }
      function setPendingUI(){
        const el = byId('sg-loader-pending');
        if (el) el.textContent = String(state.pending);
      }

      function showLoader(){
        const loader = byId('sg-page-loader');
        if (loader) loader.classList.remove('sg-hide');
        clearTimeout(state.watchdogTimer);
        state.watchdogTimer = setTimeout(()=> hideLoader(true), state.watchdogMs);
        setPendingUI();
      }

      function hideLoader(force){
        if (!force){
          if (!state.pageLoaded) return;
          if (state.pending > 0) return;
          if (Date.now() < state.minShowUntil) return setTimeout(()=>hideLoader(false), 80);
        }
        const loader = byId('sg-page-loader');
        if (!loader) return;
        loader.classList.add('sg-hide');
        setTimeout(()=>{ try{ loader.remove(); }catch(e){} }, 260);
      }

      function inc(){
        state.pending++;
        showLoader();
      }
      function dec(){
        state.pending = Math.max(0, state.pending - 1);
        setPendingUI();
        if (state.pending === 0) hideLoader(false);
      }

      (function(){
        const XHR = window.XMLHttpRequest;
        if (!XHR || !XHR.prototype) return;

        const _open = XHR.prototype.open;
        const _send = XHR.prototype.send;

        XHR.prototype.open = function(){
          try{ this.__sg_tracked = true; }catch(e){}
          return _open.apply(this, arguments);
        };

        XHR.prototype.send = function(){
          if (this.__sg_tracked){
            inc();
            const done = ()=>{ try{ this.removeEventListener('loadend', done); }catch(e){} dec(); };
            try{ this.addEventListener('loadend', done); }catch(e){ dec(); }
          }
          return _send.apply(this, arguments);
        };
      })();

      function wrapFetch(fn){
        if (typeof fn !== 'function') return fn;
        if (fn.__sg_wrapped) return fn;

        const wrapped = function(){
          let didInc = false;

          try{
            const init = arguments[1] || {};
            const h = init.headers || {};
            const silent = (h['X-SG-Silent'] === '1' || h['X-SG-Silent'] === 1);

            if(!silent){
              didInc = true;
              inc();
            }
          } catch(e){
            didInc = true;
            inc();
          }

          try{
            return Promise.resolve(fn.apply(this, arguments))
              .then((res)=>{ if(didInc) dec(); return res; })
              .catch((err)=>{ if(didInc) dec(); throw err; });
          } catch(e){
            if(didInc) dec();
            throw e;
          }
        };

        wrapped.__sg_wrapped = true;
        return wrapped;
      }

      if (typeof window.fetch === 'function'){
        window.fetch = wrapFetch(window.fetch);
      }

      try{
        let current = window.fetch;
        Object.defineProperty(window, 'fetch', {
          configurable: true,
          enumerable: true,
          get(){ return current; },
          set(v){ current = wrapFetch(v); }
        });
      } catch(e){}

      document.addEventListener('click', function(e){
        const a = e.target.closest('a');
        if (!a) return;

        const href = a.getAttribute('href');
        if (!href) return;

        if (
          href.startsWith('#') ||
          href.startsWith('javascript') ||
          a.getAttribute('target') === '_blank' ||
          a.hasAttribute('data-bs-toggle') ||
          a.hasAttribute('data-bs-target')
        ) return;

        if (a.getAttribute('aria-disabled') === 'true') return;

        showLoader();
      }, { passive:true });

      window.addEventListener('load', function(){
        state.pageLoaded = true;
        hideLoader(false);
      });

      window.SG_LOADER = { hold: inc, release: dec, show: showLoader, hide: ()=>hideLoader(true), state };
    })();
  </script>

  <link rel="shortcut icon" href="{{ asset('assets/images/logos/favicon.png') }}" type="image/png"/>
  <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}"/>
  <link rel="stylesheet" href="{{ asset('assets/css/overrides.css') }}"/>
  @stack('styles')
</head>
<body>

  <div id="sg-page-loader" aria-live="polite" aria-busy="true">
    <div class="sg-loader-card">
      <div class="sg-top">
        <div class="sg-brand">
          <span class="sg-dot"></span>
          <div style="min-width:0">
            <p class="sg-title">Smart Greenhouse</p>
            <p class="sg-sub">Memuat data sensor & dashboard…</p>
          </div>
        </div>
        <div class="sg-spinner" aria-hidden="true"></div>
      </div>

      <div class="sg-progress" role="progressbar" aria-label="Loading">
        <div class="sg-bar"></div>
      </div>

      <div class="sg-meta">
        <span class="sg-pill">Request aktif: <b id="sg-loader-pending">0</b></span>
        <span class="sg-pill">Mohon tunggu…</span>
      </div>
    </div>
  </div>

  @php
    $SG_READONLY = auth()->check() && !auth()->user()->is_admin;
  @endphp

  <div class="page-wrapper" id="main-wrapper"
       data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
       data-sidebar-position="fixed" data-header-position="fixed">

    @include('partials.sidebar')

    <div class="body-wrapper">
      @include('partials.header')

      <div class="container-fluid">
        @yield('content')
      </div>

      @include('partials.footer')
    </div>
  </div>

  <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/sidebarmenu.js') }}"></script>
  <script src="{{ asset('assets/js/app.min.js') }}"></script>
  <script src="{{ asset('assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
  <script src="{{ asset('assets/libs/simplebar/dist/simplebar.js') }}"></script>

  @if($SG_READONLY)
  <script>
    (function(){
      function lockControls(){
        document.querySelectorAll('[data-sg-control="1"]').forEach((wrap)=>{
          wrap.style.opacity = '0.72';
          wrap.querySelectorAll('button, input, select, textarea').forEach((el)=>{
            if (el.hasAttribute('data-sg-allow')) return;
            el.disabled = true;
            el.setAttribute('aria-disabled','true');
          });

          wrap.querySelectorAll('form').forEach((f)=>{
            f.addEventListener('submit', (e)=>{
              e.preventDefault();
              alert('Mode read-only: akun User tidak dapat mengontrol perangkat.');
            });
          });

          wrap.querySelectorAll('[onclick]').forEach((el)=>{
            el.removeAttribute('onclick');
          });
        });
      }

      document.addEventListener('DOMContentLoaded', lockControls);
      const mo = new MutationObserver(()=> lockControls());
      mo.observe(document.documentElement, { subtree:true, childList:true });

      const _fetch = window.fetch;
      window.fetch = function(input, init){
        try{
          const url = (typeof input === 'string') ? input : (input && input.url ? input.url : '');
          const method = (init && init.method) ? String(init.method).toUpperCase() : 'GET';
          const isControlApi = (
            url.includes('/api/actuators/state') && method !== 'GET'
          ) || (
            url.includes('/api/dummy/pump-toggle')
          );

          if (isControlApi){
            return Promise.reject(new Error('READ_ONLY_BLOCK'));
          }
        } catch(e) {}
        return _fetch.apply(this, arguments);
      };
    })();
  </script>
  @endif

  <script>

    window.sgToggleSidebar = function(){
      const htmlEl = document.documentElement;
      const k = 'sg-mini';
      const ANIM_MS = 320;

      const mini = !htmlEl.classList.contains(k);

      htmlEl.setAttribute('data-sg-state', mini ? 'collapsing' : 'expanding');
      htmlEl.classList.add('sg-animating');

      htmlEl.classList.toggle(k, mini);
      try{ localStorage.setItem(k, mini ? '1' : '0'); }catch(e){}

      setTimeout(()=>{
        htmlEl.removeAttribute('data-sg-state');
        htmlEl.classList.remove('sg-animating');
      }, ANIM_MS);
    };

    window.sgFetch = async function(url){
    const u = new URL(url, window.location.origin);

    u.searchParams.set('t', Date.now().toString());

    const r = await fetch(u.toString(), {
      cache: 'no-store',
      headers: { 'Accept':'application/json' }
    });

    if(!r.ok) throw new Error('HTTP ' + r.status);
    return r.json();
  };

    window.createGauge = function(el, max, label, suffix, colorFn){
      let currentValue = 0;
      let displayValue = 0;
      let lastPct = 0;
      let rafId = null;

      const options = {
        series: [0],
        chart: { type: 'radialBar', height: 180, sparkline: { enabled: true }, animations: { enabled: false } },
        colors: ['#2e7d32'],
        plotOptions: {
          radialBar: {
            startAngle: -90, endAngle: 90,
            hollow: { size: '70%' },
            track: { background: '#eef2f7' },
            dataLabels: {
              name:  { show: false },
              value: {
                show: true,
                fontSize: '20px',
                offsetY: 0,
                formatter: () => (suffix ? Number(displayValue).toFixed(1)+suffix : Number(displayValue).toFixed(1))
              }
            }
          }
        },
        stroke: { lineCap: 'round' },
        tooltip: { enabled: false }
      };

      const chart = new ApexCharts(el, options);
      chart.render();

      function setColor(v){
        const c = (typeof colorFn === 'function') ? colorFn(v) : '#2e7d32';
        chart.updateOptions({ colors: [c] }, false, true);
      }

      function easeInOutCubic(t){ return t<0.5 ? 4*t*t*t : 1 - Math.pow(-2*t+2,3)/2; }

      function animateTo(targetValue){
        if(rafId) { cancelAnimationFrame(rafId); rafId = null; }

        const startValue = currentValue;
        const startPct = lastPct;
        const maxVal = Number(max) || 1;
        const endPct = Math.max(0, Math.min(100, (targetValue/maxVal)*100));
        const duration = 650;
        const startTime = performance.now();

        function frame(now){
          const t = Math.min(1, (now - startTime) / duration);
          const k = easeInOutCubic(t);

          const pct = startPct + (endPct - startPct) * k;
          displayValue = startValue + (targetValue - startValue) * k;

          chart.updateSeries([pct], false);

          chart.updateOptions({
            plotOptions: { radialBar: { dataLabels: {
              value: { formatter: () => (suffix ? displayValue.toFixed(1)+suffix : displayValue.toFixed(1)) }
            }}}
          }, false, true);

          if(t < 1){
            rafId = requestAnimationFrame(frame);
          } else {
            lastPct = endPct;
            currentValue = targetValue;
            displayValue = targetValue;
          }
        }
        rafId = requestAnimationFrame(frame);
      }

      return { set(v){ const next = Number(v) || 0; setColor(next); animateTo(next); } };
    };

    window.colorSuhu   = v => (v>32 ? '#ef4444' : (v<25 ? '#3b82f6' : '#22c55e'));
    window.colorCahaya = v => (v>1000? '#eab308' : (v<500 ? '#64748b' : '#22c55e'));
    window.colorKlemb  = v => (v<50 ? '#ef4444' : (v>80 ? '#3b82f6' : '#22c55e'));
  </script>

  <script src="{{ asset('assets/js/audit-remote.js') }}"></script>

  @if($SG_READONLY)
  <script>
    (function(){
      const READONLY = true;

      function disableControlAreas(){
        document.querySelectorAll('[data-sg-control="1"]').forEach(area => {
          area.style.opacity = '0.65';
          area.style.pointerEvents = 'none';
          area.querySelectorAll('input,select,textarea,button,a').forEach(el => {
            if ('disabled' in el) el.disabled = true;
            el.setAttribute('aria-disabled', 'true');
          });
        });
      }

      const _fetch = window.fetch.bind(window);
      window.fetch = function(input, init){
        try{
          const url = (typeof input === 'string') ? input : (input && input.url);
          const method = (init && init.method) ? String(init.method).toUpperCase() : 'GET';

          const block = (
            method !== 'GET' && (
              String(url || '').includes('/api/actuators/state') ||
              String(url || '').includes('/api/dummy/pump-toggle')
            )
          );

          if (READONLY && block){
            return Promise.resolve(new Response(JSON.stringify({
              message: 'Mode read-only: akun User tidak dapat mengontrol perangkat.'
            }), {
              status: 403,
              headers: { 'Content-Type':'application/json' }
            }));
          }
        }catch(e){}
        return _fetch(input, init);
      };

      document.addEventListener('DOMContentLoaded', disableControlAreas);
    })();
  </script>
  @endif

  <script>
  (function(){
    function escapeHtml(str){
      return String(str ?? '')
        .replaceAll('&','&amp;')
        .replaceAll('<','&lt;')
        .replaceAll('>','&gt;')
        .replaceAll('"','&quot;')
        .replaceAll("'","&#039;");
    }

    async function pollNotif(){
      try{
        const badge = document.getElementById('sg-notif-badge');
        const list  = document.getElementById('sg-notif-list');
        if(!badge || !list) return;

        const url = "{{ route('notifications.poll') }}" + "?t=" + Date.now();
        const res = await fetch(url, {
          cache: 'no-store',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-SG-Silent': '1'
          }
        });
        const ct = (res.headers.get('content-type') || '').toLowerCase();
        if(!res.ok || !ct.includes('application/json')) return;

        const data = await res.json();
        const unread = Number(data.unread || 0);

        if(unread > 0) badge.classList.remove('d-none');
        else badge.classList.add('d-none');

        if(Array.isArray(data.items) && data.items.length){
          list.innerHTML = data.items.map(n => {
            const rowClass = n.is_read ? '' : 'bg-light';
            const badgeBaru = n.is_read ? '' : `
              <a href="${escapeHtml(n.go_url)}"
                 class="badge bg-primary-subtle text-primary border border-primary-subtle text-decoration-none">
                Baru
              </a>
            `;
            return `
              <div class="dropdown-item d-flex justify-content-between align-items-start ${rowClass}">
                <div>
                  <div class="fw-semibold">${escapeHtml(n.title)}</div>
                  <div class="small text-muted">${escapeHtml(n.time)}</div>
                </div>
                ${badgeBaru}
              </div>
            `;
          }).join('');
        } else {
          list.innerHTML = `<div class="p-3 text-muted small">Belum ada notifikasi.</div>`;
        }
      } catch(e){}
    }

    document.addEventListener('DOMContentLoaded', function(){
      pollNotif();
      setInterval(pollNotif, 5000);
    });
  })();
  </script>

  @stack('scripts')
</body>
</html>
