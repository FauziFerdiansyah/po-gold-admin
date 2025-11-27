@extends('layouts.vertical_clean', ['title' => 'Dashboard'])

@section('content')

<div class="container-fluid">
  <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold m-0">Dashboard</h4>
      <p class="text-muted mb-0">Ringkasan singkat sistem Anda.</p>
    </div>
  </div>

  <div class="row">
    <div class="col-xl-4 col-md-6">
      <div class="card">
        <div class="card-body">
          <h5 class="text-black">Users</h5>
          <p class="text-muted mb-2">Kelola pengguna sistem.</p>
          <a href="{{ route('users.index') }}" class="btn btn-primary btn-sm">Manage Users</a>
        </div>
      </div>
    </div>
    <div class="col-xl-4 col-md-6">
      <div class="card">
        <div class="card-body">
          <h5 class="text-black">Roles</h5>
          <p class="text-muted mb-2">Kelola peran dan otorisasi.</p>
          <a href="{{ route('roles.index') }}" class="btn btn-primary btn-sm">Manage Roles</a>
        </div>
      </div>
    </div>
    <div class="col-xl-4 col-md-6">
      <div class="card">
        <div class="card-body">
          <h5 class="text-black">Dokumentasi</h5>
          <p class="text-muted mb-2">Akses menu original untuk dokumentasi.</p>
          <a href="{{ route('docs.dashboard') }}" class="btn btn-secondary btn-sm" target="_blank" rel="noopener noreferrer">Original Dashboard</a>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
