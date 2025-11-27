@extends('layouts.vertical_clean', ['title' => 'Users'])

@section('css')
<link rel="stylesheet" href="{{ asset('build/assets/dataTables.bootstrap5-C1-Il9J7.css') }}">
<link rel="stylesheet" href="{{ asset('build/assets/responsive.bootstrap5-D55EW9IB.css') }}">
<link rel="stylesheet" href="{{ asset('build/assets/buttons.bootstrap5-BEOTfDPq.css') }}">
<link rel="stylesheet" href="{{ asset('build/assets/keyTable.bootstrap5-BVOoAbXf.css') }}">
<link rel="stylesheet" href="{{ asset('build/assets/select.bootstrap5-OqJsTTUm.css') }}">
@endsection

@section('content')
<div class="container-fluid">
  <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
    <div class="flex-grow-1">
      <h4 class="fs-18 fw-semibold m-0">Users</h4>
      <p class="text-muted mb-0">Manajemen pengguna.</p>
    </div>
    <div class="text-end">
      <ol class="breadcrumb m-0 py-0">
        <li class="breadcrumb-item"><a href="javascript:void(0);">User Management</a></li>
        <li class="breadcrumb-item active">Users</li>
      </ol>
    </div>
  </div>

  @if(session('success'))
    @include('components.alert', ['type' => 'success', 'message' => session('success')])
  @endif
  @if(session('error'))
    @include('components.alert', ['type' => 'danger', 'message' => session('error')])
  @endif
  @if(session('info'))
    @include('components.alert', ['type' => 'info', 'message' => session('info')])
  @endif
  @if(session('warning'))
    @include('components.alert', ['type' => 'warning', 'message' => session('warning')])
  @endif

  <div class="card">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <button id="toggle-filters" type="button" class="btn btn-outline-secondary">Show Filters</button>
        </div>
        @can('manage-users')
          <a href="{{ route('users.create') }}" class="btn btn-primary">Create User</a>
        @endcan
      </div>

      <div id="filters" class="filter-panel border rounded p-3 mb-3 d-none">
        <div class="row g-2">
          <div class="col-md-3">
            <label class="form-label">Name</label>
            <input type="text" id="filter-name" class="form-control" placeholder="Search name">
          </div>
          <div class="col-md-3">
            <label class="form-label">Username</label>
            <input type="text" id="filter-username" class="form-control" placeholder="Search username">
          </div>
          <div class="col-md-3">
            <label class="form-label">Email</label>
            <input type="text" id="filter-email" class="form-control" placeholder="Search email">
          </div>
          <div class="col-md-3">
            <label class="form-label">Role</label>
            <select id="filter-role" class="form-select">
              <option value="">Semua</option>
              @foreach($roles as $r)
                <option value="{{ $r->name }}">{{ $r->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-12 d-flex justify-content-end mt-2">
            <button id="apply-filters" class="btn btn-primary me-2">Search</button>
            <button id="reset-filters" class="btn btn-outline-secondary">Reset</button>
          </div>
        </div>
      </div>

      <div class="table-responsive">
        <table id="users-table" class="table table-bordered dt-responsive nowrap w-100">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Username</th>
              <th>Email</th>
              <th>Role</th>
              <th>Last Login</th>
              <th width="80px">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($users as $u)
              <tr>
                <td>{{ $u->id }}</td>
                <td>{{ $u->name }}</td>
                <td>{{ $u->username }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ optional($u->role)->name ?? '-' }}</td>
                <td>{{ optional($u->last_login_at)->format('Y-m-d H:i') }}</td>
                <td class="text-center">
                  <div class="btn-group" role="group">
                    <a href="{{ route('users.show', $u) }}" class="btn btn-sm btn-info" title="View">
                      <i class="mdi mdi-eye-outline"></i>
                    </a>
                    @can('manage-users')
                      <a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-success" title="Edit">
                        <i class="mdi mdi-pencil-outline"></i>
                      </a>
                      <button type="button" class="btn btn-sm btn-danger btn-delete" title="Delete"
                        data-action="{{ route('users.destroy', $u) }}"
                        data-label="{{ $u->name ?? $u->email ?? $u->username }}">
                        <i class="mdi mdi-delete-outline"></i>
                      </button>
                    @endcan
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@section('script-bottom')
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Konfirmasi Hapus</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="deleteForm" method="POST">
        @csrf
        @method('DELETE')
        <div class="modal-body">
          <p>Anda yakin mau menghapus <strong id="deleteLabel"></strong>?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Hapus</button>
        </div>
      </form>
    </div>
  </div>
  </div>

<script type="module">
import { $ } from '/build/assets/jquery-m0X-EPcw.js';

document.addEventListener('DOMContentLoaded', function() {
  var modalEl = document.getElementById('confirmDeleteModal');
  var deleteForm = document.getElementById('deleteForm');
  var deleteLabel = document.getElementById('deleteLabel');
  document.querySelectorAll('.btn-delete').forEach(function(btn){
    btn.addEventListener('click', function(){
      deleteForm.setAttribute('action', btn.getAttribute('data-action'));
      deleteLabel.textContent = btn.getAttribute('data-label');
      var modal = new bootstrap.Modal(modalEl);
      modal.show();
    });
  });
});
</script>
@endsection

@section('script')
<script type="module">
import { $ } from '/build/assets/jquery-m0X-EPcw.js';
import '/build/assets/datatable.init-DxAoCgE9.js';

document.addEventListener('DOMContentLoaded', function() {
  var table = $('#users-table').DataTable({
    lengthMenu: [10, 25, 50, 100],
    pageLength: 10,
    order: [[0, 'desc']],
    responsive: true,
    stateSave: true,
    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6">><"row dt-row"<"col-sm-12"tr>><"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>'
  });

  function toggleFilters(forceShow) {
    var panel = document.getElementById('filters');
    var btn = document.getElementById('toggle-filters');
    // remove inline style to avoid race condition
    panel.removeAttribute('style');
    var hidden = panel.classList.contains('d-none');
    if (forceShow === true || hidden) {
      panel.classList.remove('d-none');
      btn.textContent = 'Hide Filters';
    } else {
      panel.classList.add('d-none');
      btn.textContent = 'Show Filters';
    }
  }
  document.getElementById('toggle-filters').addEventListener('click', function() { toggleFilters(); });

  function hasFilters() {
    return ['filter-name','filter-username','filter-email','filter-role']
      .map(function(id){return document.getElementById(id).value.trim();})
      .some(function(v){return v.length>0});
  }
  if (hasFilters()) { toggleFilters(true); }
  // built-in search box not rendered in dom config

  document.getElementById('apply-filters').addEventListener('click', function() {
    table.column(1).search(document.getElementById('filter-name').value).draw();
    table.column(2).search(document.getElementById('filter-username').value).draw();
    table.column(3).search(document.getElementById('filter-email').value).draw();
    var roleVal = document.getElementById('filter-role').value;
    if (roleVal) {
      table.column(4).search('^' + roleVal + '$', true, false).draw();
    } else {
      table.column(4).search('').draw();
    }
  });

  document.getElementById('reset-filters').addEventListener('click', function() {
    ['filter-name','filter-username','filter-email','filter-role'].forEach(function(id){
      document.getElementById(id).value = '';
    });
    table.columns().search('').draw();
  });
});
</script>
@endsection
