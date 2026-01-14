
@extends('layouts.master')
@section('title', 'Dashboard User - Smart Greenhouse')

@section('content')
<div class="row g-3">
  <div class="col-12">
    <div class="alert alert-info mb-0">
      Halo, <b>{{ Auth::user()->name }}</b>. Anda login sebagai <b>User</b>.
      Anda bisa membuka semua menu, tetapi kontrol perangkat (ON/OFF, mode, threshold) dinonaktifkan.
    </div>
  </div>

  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title fw-semibold mb-2">Ringkasan</h5>
        <p class="text-muted mb-0">
          Gunakan menu di sebelah kiri untuk melihat detail sensor (Suhu, Cahaya, Kelembapan Tanah) dan halaman lainnya.
        </p>
      </div>
    </div>
  </div>
</div>
@endsection
