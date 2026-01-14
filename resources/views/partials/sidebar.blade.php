
<aside class="left-sidebar" id="sg-sidebar">
  <div>
    <div class="brand-logo d-flex align-items-center justify-content-between px-3">
      <a href="{{ url('/') }}" class="text-nowrap logo-img d-flex align-items-center">
        <img
          src="{{ asset('assets/images/logos/logo.gif') }}"
          width="28"
          height="28"
          class="me-2 sg-logo-gif"
          alt="Smart Greenhouse Logo">

        <span class="sg-brand-text">SmartGreenhouse</span>
      </a>
    </div>

    <nav class="sidebar-nav" data-simplebar>
      <ul id="sidebarnav" class="sg-nav">
        <li class="nav-small-cap px-3">
          <span class="hide-menu">HOME</span>
        </li>

        <li class="sidebar-item">
          <a aria-label="Dashboard"
             class="sidebar-link {{ request()->is('/') ? 'active' : '' }}"
             href="{{ url('/') }}">
            <i class="ti ti-layout-grid"></i>
            <span class="hide-menu">Dashboard</span>
          </a>
        </li>
        <li class="nav-small-cap px-3">
          <span class="hide-menu">SENSOR</span>
        </li>

        <li class="sidebar-item">
          <a aria-label="Suhu"
             class="sidebar-link {{ request()->routeIs('suhu') ? 'active' : '' }}"
             href="{{ route('suhu') }}">
            <i class="ti ti-temperature"></i>
            <span class="hide-menu">Suhu</span>
          </a>
        </li>

        <li class="sidebar-item">
          <a aria-label="Cahaya"
             class="sidebar-link {{ request()->routeIs('cahaya') ? 'active' : '' }}"
             href="{{ route('cahaya') }}">
            <i class="ti ti-sun"></i>
            <span class="hide-menu">Cahaya</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a aria-label="Kelembapan Tanah"
             class="sidebar-link {{ request()->routeIs('pompa') ? 'active' : '' }}"
             href="{{ route('pompa') }}">
            <i class="ti ti-droplet"></i>
            <span class="hide-menu">Kelembapan Tanah</span>
          </a>
        </li>
        @if(auth()->check() && auth()->user()->is_admin)
          <li class="nav-small-cap px-3">
            <span class="hide-menu">SISTEM</span>
          </li>

          <li class="sidebar-item">
            <a aria-label="Recent Activity"
               class="sidebar-link {{ request()->routeIs('activity') ? 'active' : '' }}"
               href="{{ route('activity') }}">
              <i class="ti ti-activity"></i>
              <span class="hide-menu">Recent Activity</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a aria-label="Audit"
               class="sidebar-link {{ request()->routeIs('audit') ? 'active' : '' }}"
               href="{{ route('audit') }}">
              <i class="ti ti-clipboard-list"></i>
              <span class="hide-menu">Audit</span>
            </a>
          </li>
        @endif

      </ul>
    </nav>
  </div>
</aside>

<div class="sg-scrim" id="sg-scrim"></div>

<style>
  .sg-logo-gif{
    object-fit: contain;
    image-rendering: auto;
    transition: transform .25s ease;
  }

  .brand-logo:hover .sg-logo-gif{
    transform: scale(1.08);
  }

.sg-brand-text{
  font-weight: 800;
  letter-spacing: .2px;
  color: #366460;
}

</style>
