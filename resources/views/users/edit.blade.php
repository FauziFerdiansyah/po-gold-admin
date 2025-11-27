@extends('layouts.vertical_clean', ['title' => 'Edit User'])

@section('content')
<div class="container-fluid">
  <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold m-0">Edit User</h4>
      <p class="text-muted mb-0">Perbarui data pengguna.</p>
    </div>
    <div class="text-end">
      <ol class="breadcrumb m-0 py-0">
        <li class="breadcrumb-item"><a href="javascript:void(0);">User Management</a></li>
        <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
        <li class="breadcrumb-item active">Edit</li>
      </ol>
    </div>
  </div>
  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')
        @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
        <div class="row">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" value="{{ $user->username }}" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Phone</label>
              <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
            </div>
            <div class="mb-3">
              <label class="form-label">Password (biarkan kosong jika tidak diubah)</label>
              <div class="input-group">
                <input type="password" id="password" name="password" class="form-control">
                <button class="btn btn-outline-secondary" type="button" id="togglePassword">Show</button>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Role</label>
              <select name="role_id" class="form-select">
                <option value="">-</option>
                @foreach($roles as $r)
                  <option value="{{ $r->id }}" @if($user->role_id==$r->id) selected @endif>{{ $r->name }}</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
        <div class="mt-3">
          <button class="btn btn-primary" type="submit">Update</button>
          <a href="{{ route('users.show', $user) }}" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('script-bottom')
<script>
document.addEventListener('DOMContentLoaded', function(){
  var btn = document.getElementById('togglePassword');
  var input = document.getElementById('password');
  if (btn && input) {
    btn.addEventListener('click', function(){
      var isPassword = input.getAttribute('type') === 'password';
      input.setAttribute('type', isPassword ? 'text' : 'password');
      btn.textContent = isPassword ? 'Hide' : 'Show';
    });
  }
});
</script>
@endsection
