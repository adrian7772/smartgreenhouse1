@extends('layouts.master')
@section('title','Profil - Smart Greenhouse')

@section('content')
@php
  use Illuminate\Support\Facades\Storage;

  $isAdmin   = auth()->user()->is_admin ?? false;
  $roleLabel = $isAdmin ? 'Administrator' : 'User';

  $avatarUrl = $user->avatar
      ? Storage::url($user->avatar)
      : asset('assets/images/profile/user-1.jpg');
@endphp

<div class="container-fluid">
  <style>
    .sg-card{
      border: 1px solid rgba(15,23,42,.08);
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(15,23,42,.05);
      background: #fff;
      overflow:hidden;
    }

    .sg-ic{
      width: 34px; height: 34px;
      display:inline-flex; align-items:center; justify-content:center;
      border-radius: 10px;
      background: rgba(99,102,241,.10);
      color: rgba(99,102,241,.95);
      flex: 0 0 auto;
    }

    .sg-profile-hero{
      background: linear-gradient(135deg,
        rgba(99,102,241,.14) 0%,
        rgba(13,110,253,.10) 45%,
        rgba(34,197,94,.08) 100%);
      border-bottom: 1px solid rgba(15,23,42,.06);
      padding: 14px 14px 18px;
    }

    .sg-avatar{
      width: 78px; height: 78px;
      border-radius: 999px;
      object-fit: cover;
      border: 3px solid #fff;
      box-shadow: 0 12px 26px rgba(15,23,42,.12);
    }

    .sg-name-row{
      display:flex;
      align-items:center;
      gap:8px;
      flex-wrap: wrap;
    }

    .sg-role-badge{
      border-radius: 999px;
      padding: 5px 9px;
      font-size: 11px;
      font-weight: 900;
      display:inline-flex;
      align-items:center;
      gap:4px;
      border: 1px solid;
      white-space: nowrap;
    }
    .sg-role-badge.admin{
      background: rgba(220,53,69,.12);
      border-color: rgba(220,53,69,.20);
      color:#b91c1c;
    }
    .sg-role-badge.user{
      background: rgba(13,110,253,.12);
      border-color: rgba(13,110,253,.20);
      color:#1d4ed8;
    }

    .sg-mini{
      background: rgba(241,245,249,1);
      border: 1px solid rgba(15,23,42,.06);
      border-radius: 14px;
      padding: 10px 12px;
    }
    .sg-mini .k{ font-size: 12px; color: rgba(15,23,42,.60); }
    .sg-mini .v{ font-weight: 900; }

    .sg-tip{
      display:flex;
      gap:10px;
      align-items:flex-start;
      background: rgba(13,110,253,.06);
      border: 1px solid rgba(13,110,253,.10);
      border-radius: 14px;
      padding: 12px;
      color: rgba(15,23,42,.75);
    }
    .sg-tip .ic{
      width: 34px; height: 34px;
      border-radius: 12px;
      display:flex;
      align-items:center;
      justify-content:center;
      background: rgba(13,110,253,.12);
      color: rgba(13,110,253,.95);
    }

    .sg-grid{
      display:grid;
      grid-template-columns: repeat(2, minmax(0,1fr));
      gap: 12px;
    }
    @media (max-width: 576px){
      .sg-grid{ grid-template-columns: 1fr; }
      .sg-avatar{ width: 68px; height: 68px; }
    }

    .sg-tile{
      border: 1px solid rgba(15,23,42,.06);
      background: rgba(241,245,249,.85);
      border-radius: 16px;
      padding: 12px;
      display:flex;
      gap:10px;
      align-items:flex-start;
    }

    .sg-tile-ic{
      width: 38px; height: 38px;
      border-radius: 14px;
      display:flex;
      align-items:center;
      justify-content:center;
      background: #fff;
      border: 1px solid rgba(15,23,42,.08);
    }

    .sg-k{ font-size: 12px; color: rgba(15,23,42,.60); }
    .sg-v{ font-weight: 900; color: rgba(15,23,42,.90); }

    .sg-actions{
      display:flex;
      justify-content:flex-end;
      margin-top: 16px;
      padding-top: 12px;
      border-top: 1px dashed rgba(15,23,42,.10);
    }

    .sg-pillbtn{
      border-radius: 999px !important;
      font-weight: 900 !important;
      padding: .42rem .8rem !important;
    }
  </style>

  <div class="d-flex align-items-start gap-2 mb-3">
    <span class="sg-ic"><i class="ti ti-user-circle"></i></span>
    <div>
      <h4 class="mb-0 fw-semibold">Profil</h4>
      <div class="text-muted small">Informasi akun kamu</div>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-lg-4">
      <div class="card sg-card">
        <div class="sg-profile-hero">
          <div class="d-flex align-items-center gap-3">
            <img src="{{ $avatarUrl }}" class="sg-avatar" alt="avatar">

            <div>
              <div class="sg-name-row">
                <h5 class="mb-0 fw-semibold">{{ $user->name }}</h5>
                <span class="sg-role-badge {{ $isAdmin ? 'admin' : 'user' }}">
                  <i class="ti {{ $isAdmin ? 'ti-shield-check' : 'ti-user' }}"></i>
                  {{ $roleLabel }}
                </span>
              </div>

              <div class="text-muted small mt-1">
                <i class="ti ti-mail me-1"></i>{{ $user->email }}
              </div>
            </div>
          </div>
        </div>

        <div class="card-body">
          <div class="row g-2">
            <div class="col-6">
              <div class="sg-mini">
                <div class="k">Bergabung</div>
                <div class="v">{{ optional($user->created_at)->format('d M Y') }}</div>
              </div>
            </div>
            <div class="col-6">
              <div class="sg-mini">
                <div class="k">Terakhir Update</div>
                <div class="v">{{ optional($user->updated_at)->format('d M Y') }}</div>
              </div>
            </div>
          </div>

          <div class="sg-tip mt-3">
            <span class="ic"><i class="ti ti-shield-lock"></i></span>
            <div class="small">
              Untuk keamanan, gunakan password kuat dan jangan berbagi akun.
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="card sg-card">
        <div class="card-body">
          <div class="d-flex align-items-start gap-2 mb-3">
            <span class="sg-ic"><i class="ti ti-id"></i></span>
            <div>
              <h5 class="mb-0 fw-semibold">Ringkasan Akun</h5>
              <div class="text-muted small">Detail identitas akun di sistem</div>
            </div>
          </div>

          <div class="sg-grid">
            <div class="sg-tile">
              <div class="sg-tile-ic" style="color:#1d4ed8;"><i class="ti ti-user"></i></div>
              <div>
                <div class="sg-k">Nama</div>
                <div class="sg-v">{{ $user->name }}</div>
              </div>
            </div>

            <div class="sg-tile">
              <div class="sg-tile-ic" style="color:#4f46e5;"><i class="ti ti-mail"></i></div>
              <div>
                <div class="sg-k">Email</div>
                <div class="sg-v">{{ $user->email }}</div>
              </div>
            </div>

            <div class="sg-tile">
              <div class="sg-tile-ic" style="color:#16a34a;">
                <i class="ti {{ $isAdmin ? 'ti-shield-check' : 'ti-user-check' }}"></i>
              </div>
              <div>
                <div class="sg-k">Role</div>
                <div class="sg-v">{{ $roleLabel }}</div>
              </div>
            </div>

            <div class="sg-tile">
              <div class="sg-tile-ic" style="color:#f59e0b;"><i class="ti ti-activity"></i></div>
              <div>
                <div class="sg-k">Status</div>
                <div class="sg-v">Aktif</div>
              </div>
            </div>
          </div>

          <div class="sg-actions">
            <a href="{{ route('profile.settings') }}"
               class="btn btn-outline-primary sg-pillbtn">
              <i class="ti ti-settings me-1"></i> Pengaturan Akun
            </a>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
