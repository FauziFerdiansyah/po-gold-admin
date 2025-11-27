@extends('layouts.vertical_clean', ['title' => 'View Role'])

@section('content')
<div class="container-fluid">
  <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold m-0">View Role</h4>
      <p class="text-muted mb-0">Detail role.</p>
    </div>
    <div class="text-end">
      <ol class="breadcrumb m-0 py-0">
        <li class="breadcrumb-item"><a href="javascript:void(0);">Role Management</a></li>
        <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">Roles</a></li>
        <li class="breadcrumb-item active">View</li>
      </ol>
    </div>
  </div>
  <div class="row">
    <div class="col-md-4">
      <div class="card">
        <div class="card-body text-center">
          <div class="mb-2">
            <span class="badge bg-primary">{{ $role->name }}</span>
          </div>
          <p class="text-muted mb-2">Slug: {{ $role->slug }}</p>
          <p class="mb-0">Users: <strong>{{ $role->users_count ?? 0 }}</strong></p>
        </div>
      </div>
    </div>
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title mb-3">Informasi Role</h5>
          <dl class="row mb-0">
            <dt class="col-sm-3">ID</dt><dd class="col-sm-9">{{ $role->id }}</dd>
            <dt class="col-sm-3">Name</dt><dd class="col-sm-9">{{ $role->name }}</dd>
            <dt class="col-sm-3">Slug</dt><dd class="col-sm-9">{{ $role->slug }}</dd>
            <dt class="col-sm-3">Users Count</dt><dd class="col-sm-9">{{ $role->users_count ?? 0 }}</dd>
          </dl>
          <div class="mt-3">
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Back</a>
            @can('manage-roles')
              <a href="{{ route('roles.edit', $role) }}" class="btn btn-success">Edit</a>
            @endcan
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
