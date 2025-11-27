@extends('layouts.vertical_clean', ['title' => 'My Profile'])

@section('content')
<div class="container-fluid">
  <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold m-0">My Profile</h4>
      <p class="text-muted mb-0">Informasi akun Anda.</p>
    </div>
    <div class="text-end">
      <ol class="breadcrumb m-0 py-0">
        <li class="breadcrumb-item"><a href="javascript:void(0);">Account</a></li>
        <li class="breadcrumb-item active">Profile</li>
      </ol>
    </div>
  </div>
  <div class="row">
    <div class="col-md-4">
      <div class="card">
        <div class="card-body text-center">
          <img src="/images/users/user-5.jpg" alt="avatar" class="rounded-circle mb-2" style="width:96px;height:96px;object-fit:cover;">
          <h5 class="mb-0">{{ $user->name }}</h5>
          <p class="text-muted mb-2">@{{ $user->username }}</p>
          <span class="badge bg-primary">{{ optional($user->role)->name ?? 'Tanpa Role' }}</span>
        </div>
      </div>
    </div>
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title mb-3">Detail Akun</h5>
          <dl class="row mb-0">
            <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ $user->email }}</dd>
            <dt class="col-sm-4">Telepon</dt><dd class="col-sm-8">{{ $user->phone ?? '-' }}</dd>
            <dt class="col-sm-4">Terakhir Login</dt><dd class="col-sm-8">{{ optional($user->last_login_at)->format('Y-m-d H:i') ?? '-' }}</dd>
            <dt class="col-sm-4">Dibuat</dt><dd class="col-sm-8">{{ optional($user->created_at)->format('Y-m-d H:i') }}</dd>
            <dt class="col-sm-4">Diperbarui</dt><dd class="col-sm-8">{{ optional($user->updated_at)->format('Y-m-d H:i') }}</dd>
          </dl>
          <div class="mt-3 d-flex gap-2">
            <a href="{{ route('users.edit', $user) }}" class="btn btn-success">Edit Profile</a>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
