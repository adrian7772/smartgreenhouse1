@extends('layouts.master')
@section('title','Profil - Smart Greenhouse')

@section('content')
@php
  $activeTab = request('tab', $tab ?? 'profil');
  $isAdmin = auth()->user()->is_admin ?? false;
  $roleLabel = $isAdmin ? 'Administrator' : 'User';

  $avatarUrl = $user->avatar
      ? Storage::url($user->avatar)
      : asset('assets/images/profile/user-1.jpg');
@endphp

<div class="container-fluid">

  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h4 class="mb-0">Profil</h4>
      <div class="text-muted small">Kelola informasi akun kamu</div>
    </div>

    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
      <i class="ti ti-arrow-left me-1"></i> Kembali
    </a>
  </div>

  @if(session('success'))
    <div class="alert alert-success d-flex align-items-center gap-2">
      <i class="ti ti-circle-check"></i>
      <div>{{ session('success') }}</div>
    </div>
  @endif

  <div class="row g-3">

    <div class="col-lg-4">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="d-flex align-items-center gap-3">
            <img src="{{ $avatarUrl }}" class="rounded-circle border" width="72" height="72" alt="avatar" style="object-fit:cover;">
            <div class="flex-grow-1">
              <div class="d-flex align-items-center gap-2">
                <h5 class="mb-0">{{ $user->name }}</h5>
                <span class="badge bg-primary-subtle text-primary">{{ $roleLabel }}</span>
              </div>
              <div class="text-muted small">{{ $user->email }}</div>
            </div>
          </div>

          <hr class="my-3">

          <div class="d-flex justify-content-between">
            <div>
              <div class="text-muted small">Bergabung</div>
              <div class="fw-semibold">{{ optional($user->created_at)->format('d M Y') }}</div>
            </div>
            <div class="text-end">
              <div class="text-muted small">Terakhir update</div>
              <div class="fw-semibold">{{ optional($user->updated_at)->format('d M Y') }}</div>
            </div>
          </div>

          <div class="mt-3">
            <a href="{{ route('profile.show', ['tab'=>'pengaturan']) }}" class="btn btn-primary w-100">
              <i class="ti ti-edit me-1"></i> Edit Profil
            </a>
          </div>
        </div>
      </div>

      <div class="card border-0 shadow-sm mt-3">
        <div class="card-body">
          <div class="d-flex gap-2">
            <i class="ti ti-shield-lock text-muted"></i>
            <div class="small text-muted">
              Gunakan password yang kuat dan jangan bagikan akun kamu ke orang lain.
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-8">

      <div class="card border-0 shadow-sm">
        <div class="card-body">

          <ul class="nav nav-pills gap-2 mb-3">
            <li class="nav-item">
              <a class="nav-link {{ $activeTab==='profil' ? 'active' : '' }}"
                 href="{{ route('profile.show', ['tab'=>'profil']) }}">
                <i class="ti ti-user me-1"></i> Ringkasan
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ $activeTab==='pengaturan' ? 'active' : '' }}"
                 href="{{ route('profile.show', ['tab'=>'pengaturan']) }}">
                <i class="ti ti-settings me-1"></i> Pengaturan Akun
              </a>
            </li>
          </ul>

          @if($activeTab === 'profil')
            <div class="row g-3">
              <div class="col-md-6">
                <div class="p-3 rounded-3 bg-light">
                  <div class="text-muted small mb-1">Nama</div>
                  <div class="fw-semibold">{{ $user->name }}</div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="p-3 rounded-3 bg-light">
                  <div class="text-muted small mb-1">Email</div>
                  <div class="fw-semibold">{{ $user->email }}</div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="p-3 rounded-3 bg-light">
                  <div class="text-muted small mb-1">Role</div>
                  <div class="fw-semibold">{{ $roleLabel }}</div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="p-3 rounded-3 bg-light">
                  <div class="text-muted small mb-1">Status</div>
                  <div class="fw-semibold">Aktif</div>
                </div>
              </div>
            </div>

          @else
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
              @csrf

              <div class="row g-3">

                <div class="col-12">
                  <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light">
                    <img src="{{ $avatarUrl }}" class="rounded-circle border" width="64" height="64" alt="avatar" style="object-fit:cover;">
                    <div class="flex-grow-1">
                      <div class="fw-semibold mb-1">Foto Profil</div>
                      <div class="text-muted small">JPG/PNG/WEBP, maks 2MB</div>
                      <input type="file" name="avatar_file"
                             class="form-control form-control-sm mt-2 @error('avatar_file') is-invalid @enderror"
                             accept="image/*">
                      @error('avatar_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                  </div>
                </div>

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

                <div class="col-12"><hr class="my-1"></div>

                <div class="col-12">
                  <div class="fw-semibold mb-1">Ganti Password (Opsional)</div>
                  <div class="text-muted small">Isi hanya jika ingin mengganti password.</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Password Saat Ini</label>
                  <input type="password" name="current_password"
                         class="form-control @error('current_password') is-invalid @enderror">
                  @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                  <label class="form-label">Password Baru</label>
                  <input type="password" name="password"
                         class="form-control @error('password') is-invalid @enderror">
                  @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                  <label class="form-label">Konfirmasi Password Baru</label>
                  <input type="password" name="password_confirmation" class="form-control">
                </div>

              </div>

              <div class="d-flex justify-content-end mt-3">
                <button class="btn btn-primary">
                  <i class="ti ti-device-floppy me-1"></i> Simpan Perubahan
                </button>
              </div>
            </form>
          @endif

        </div>
      </div>

    </div>
  </div>
</div>
@endsection
