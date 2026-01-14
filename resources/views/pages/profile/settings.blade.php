@extends('layouts.master')
@section('title','Pengaturan Akun - Smart Greenhouse')

@section('content')
@php
  use Illuminate\Support\Facades\Storage;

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

    .sg-pillbtn{
      border-radius: 999px !important;
      font-weight: 900 !important;
      padding: .42rem .8rem !important;
    }

    .sg-soft-alert{
      border: 1px solid rgba(34,197,94,.18);
      background: rgba(34,197,94,.08);
      color: rgba(15,23,42,.80);
      border-radius: 14px;
      padding: 12px 12px;
      display:flex;
      align-items:flex-start;
      gap: 10px;
    }
    .sg-soft-alert .ic{
      width: 34px; height: 34px;
      border-radius: 12px;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      background: rgba(34,197,94,.12);
      color: rgba(22,163,74,.98);
      flex: 0 0 auto;
    }

    .sg-section{
      border: 1px solid rgba(15,23,42,.06);
      background: rgba(241,245,249,.70);
      border-radius: 16px;
      padding: 14px 14px;
    }

    .sg-section-head{
      display:flex;
      align-items:flex-start;
      justify-content:space-between;
      gap: 12px;
      margin-bottom: 12px;
    }

    .sg-section-title{
      margin:0;
      font-weight: 900;
      color: rgba(15,23,42,.90);
      letter-spacing: .15px;
    }
    .sg-section-sub{
      margin-top: 2px;
      font-size: 12.5px;
      color: rgba(15,23,42,.60);
    }

    .sg-avatarbox{
      border: 1px solid rgba(15,23,42,.06);
      background: #fff;
      border-radius: 16px;
      padding: 12px 12px;
      display:flex;
      align-items:center;
      gap: 12px;
    }
    .sg-avatar{
      width: 64px; height: 64px;
      border-radius: 999px;
      object-fit: cover;
      border: 3px solid #fff;
      box-shadow: 0 12px 26px rgba(15,23,42,.10);
      background: #fff;
    }

    .sg-help{
      font-size: 12.5px;
      color: rgba(15,23,42,.62);
      margin-top: 4px;
    }

    .sg-divider{
      border-top: 1px dashed rgba(15,23,42,.14);
      margin: 14px 0;
    }

    .sg-actions{
      display:flex;
      justify-content:flex-end;
      gap: 10px;
      margin-top: 14px;
      padding-top: 12px;
      border-top: 1px dashed rgba(15,23,42,.12);
    }
    .form-label{
      font-weight: 800;
      color: rgba(15,23,42,.78);
    }
    .form-control, .form-control-sm{
      border-radius: 12px;
    }
    .form-control:focus{
      box-shadow: 0 0 0 .22rem rgba(99,102,241,.14);
      border-color: rgba(99,102,241,.40);
    }

    @media (max-width: 576px){
      .sg-avatar{ width: 56px; height: 56px; }
    }
  </style>

  <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
    <div class="d-flex align-items-start gap-2">
      <span class="sg-ic"><i class="ti ti-settings"></i></span>
      <div class="pt-1">
        <h4 class="mb-0 fw-semibold">Pengaturan Akun</h4>
        <div class="text-muted small">Ubah profil dan keamanan akun</div>
      </div>
    </div>

    <a href="{{ route('profile.index') }}" class="btn btn-outline-secondary btn-sm sg-pillbtn">
      <i class="ti ti-arrow-left me-1"></i> Kembali
    </a>
  </div>

  @if(session('success'))
    <div class="sg-soft-alert mb-3">
      <span class="ic"><i class="ti ti-circle-check"></i></span>
      <div class="min-w-0">
        <div class="fw-semibold">Berhasil</div>
        <div class="small">{{ session('success') }}</div>
      </div>
    </div>
  @endif

  <div class="card sg-card">
    <div class="card-body">
      <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf

        <div class="sg-section">
          <div class="sg-section-head">
            <div>
              <h6 class="sg-section-title">Profil</h6>
              <div class="sg-section-sub">Perbarui identitas akun & foto profil.</div>
            </div>
            <span class="text-muted small d-inline-flex align-items-center gap-1">
              <i class="ti ti-lock"></i> Data aman
            </span>
          </div>

          <div class="sg-avatarbox">
            <img src="{{ $avatarUrl }}" class="sg-avatar" alt="avatar">
            <div class="flex-grow-1">
              <div class="fw-semibold">Foto Profil</div>
              <div class="sg-help">JPG/PNG/WEBP, maks 2MB</div>

              <input type="file" name="avatar_file"
                     class="form-control form-control-sm mt-2 @error('avatar_file') is-invalid @enderror"
                     accept="image/*">
              @error('avatar_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="row g-3 mt-1">
            <div class="col-md-6">
              <label class="form-label">Nama</label>
              <input type="text" name="name"
                     class="form-control @error('name') is-invalid @enderror"
                     value="{{ old('name', $user->name) }}">
              @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email"
                     class="form-control @error('email') is-invalid @enderror"
                     value="{{ old('email', $user->email) }}">
              @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
          </div>
        </div>

        <div class="sg-divider"></div>

        <div class="sg-section">
          <div class="sg-section-head">
            <div>
              <h6 class="sg-section-title">Keamanan</h6>
              <div class="sg-section-sub">Ganti password (opsional). Isi hanya jika ingin mengganti.</div>
            </div>
            <span class="text-muted small d-inline-flex align-items-center gap-1">
              <i class="ti ti-shield-lock"></i> Disarankan
            </span>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Password Saat Ini</label>
              <input type="password" name="current_password"
                     class="form-control @error('current_password') is-invalid @enderror">
              @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
              <div class="sg-help">Wajib diisi jika mengganti password.</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Password Baru</label>
              <input type="password" name="password"
                     class="form-control @error('password') is-invalid @enderror">
              @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
              <div class="sg-help">Gunakan kombinasi huruf besar, kecil, angka, dan simbol.</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Konfirmasi Password Baru</label>
              <input type="password" name="password_confirmation" class="form-control">
              <div class="sg-help">Harus sama persis dengan password baru.</div>
            </div>
          </div>
        </div>

        <div class="sg-actions">
          <button class="btn btn-primary sg-pillbtn" type="submit">
            <i class="ti ti-device-floppy me-1"></i> Simpan Perubahan
          </button>
        </div>

      </form>
    </div>
  </div>
</div>
@endsection
