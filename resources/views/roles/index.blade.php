@extends('layouts.app')

@section('title', 'Roles List')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-6">
    <div>
      <h4 class="mb-1">Roles List</h4>
      <p class="mb-0">Total {{ $totalUsers }} users with their roles</p>
    </div>
    @role('Administrator')
    <button type="button" class="btn btn-primary"
      data-bs-toggle="modal" data-bs-target="#addRoleModal">
      <i class="bx bx-plus me-1"></i> Add New Role
    </button>
    @endrole
  </div>

  @if (session('success'))
    <div class="alert alert-success alert-dismissible mb-4" role="alert">
      <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger alert-dismissible mb-4" role="alert">
      <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <!-- Role Cards -->
  <div class="row g-6 mb-6">
    @php $avatarFiles = ['1.png','2.png','5.png','6.png','7.png','9.png']; @endphp

    @foreach ($roles as $role)
    @php $roleUsers = $role->users->take(4); @endphp
    <div class="col-xl-4 col-lg-6 col-md-6">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start mb-4">
            <h6 class="fw-normal mb-0 text-heading">Total {{ $role->users->count() }} users</h6>
            <div class="d-flex">
              @foreach ($roleUsers->take(3) as $u)
              <div class="avatar avatar-sm pull-up me-n2" title="{{ $u->name }}">
                <img src="{{ asset('assets/img/avatars/' . $avatarFiles[$u->id % count($avatarFiles)]) }}"
                  alt="{{ $u->name }}" class="rounded-circle">
              </div>
              @endforeach
              @if ($role->users->count() > 3)
              <div class="avatar avatar-sm pull-up">
                <span class="avatar-initial rounded-circle bg-label-secondary">
                  +{{ $role->users->count() - 3 }}
                </span>
              </div>
              @endif
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mt-1">
            <div>
              <h5 class="mb-0">{{ $role->name }}</h5>
              @role('Administrator')
              <a href="javascript:void(0);" class="role-edit-modal text-primary"
                data-id="{{ $role->id }}"
                data-name="{{ $role->name }}"
                data-permissions="{{ $role->permissions->pluck('name')->toJson() }}"
                data-bs-toggle="modal" data-bs-target="#addRoleModal">
                Edit Role
              </a>
              @endrole
            </div>
            @role('Administrator')
            @if ($role->name !== 'Administrator')
            <form action="{{ route('roles.destroy', $role->id) }}" method="POST"
              onsubmit="return confirm('Hapus role \'{{ $role->name }}\'?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-icon text-danger p-0">
                <i class="bx bx-trash icon-md"></i>
              </button>
            </form>
            @else
            <span class="text-muted" title="Role ini tidak bisa dihapus">
              <i class="bx bx-lock icon-md"></i>
            </span>
            @endif
            @endrole
          </div>
        </div>
      </div>
    </div>
    @endforeach

    <!-- Add New Role Card -->
    @role('Administrator')
    <div class="col-xl-4 col-lg-6 col-md-6">
      <div class="card h-100">
        <div class="row h-100">
          <div class="col-sm-5">
            <div class="d-flex align-items-end h-100 justify-content-center mt-sm-0 mt-4">
              <img src="{{ asset('assets/img/illustrations/add-new-roles.png') }}"
                class="img-fluid" alt="add-new-roles" style="max-width: 100px;"
                onerror="this.style.display='none'">
            </div>
          </div>
          <div class="col-sm-7">
            <div class="card-body d-flex flex-column align-items-start justify-content-center">
              <h5 class="card-title fw-semibold">Add New Role</h5>
              <p class="card-text mb-4">Add new role, if it does not exist</p>
              <button type="button" class="btn btn-primary btn-sm"
                data-bs-toggle="modal" data-bs-target="#addRoleModal">
                Add New Role
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
    @endrole
  </div>

  <!-- Users Table with Roles -->
  <div class="card">
    <div class="card-header border-bottom">
      <h5 class="card-title mb-0">Users with their Roles</h5>
    </div>
    <div class="card-datatable">
      <div class="row mx-3 my-3 justify-content-between align-items-center">
        <div class="col-md-auto me-auto">
          <form method="GET" action="{{ route('roles.index') }}">
            <div class="input-group">
              <span class="input-group-text"><i class="bx bx-search"></i></span>
              <input type="search" name="search" class="form-control"
                placeholder="Search User" value="{{ request('search') }}">
            </div>
          </form>
        </div>
      </div>

      <div class="table-responsive text-nowrap">
        <table class="table border-top">
          <thead>
            <tr>
              <th><input class="form-check-input" type="checkbox" id="selectAll"></th>
              <th>User</th>
              <th>Role</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody class="table-border-bottom-0">
            @forelse ($users as $user)
            <tr>
              <td><input class="form-check-input" type="checkbox"></td>
              <td>
                <div class="d-flex justify-content-start align-items-center">
                  <div class="avatar avatar-sm me-4">
                    <img src="{{ asset('assets/img/avatars/' . $avatarFiles[$user->id % count($avatarFiles)]) }}"
                      alt="{{ $user->name }}" class="rounded-circle">
                  </div>
                  <div class="d-flex flex-column">
                    <span class="fw-medium text-heading">{{ $user->name }}</span>
                    <small>{{ $user->email }}</small>
                  </div>
                </div>
              </td>
              <td><span class="fw-medium">{{ $user->role_name }}</span></td>
              <td>
                @if($user->email_verified_at)
                  <span class="badge bg-label-success">Active</span>
                @else
                  <span class="badge bg-label-warning">Pending</span>
                @endif
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <a href="{{ route('users.list') }}" class="btn btn-icon">
                    <i class="bx bx-show icon-md"></i>
                  </a>
                  @role('Administrator')
                  <a href="javascript:;" class="btn btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                    <i class="bx bx-dots-vertical-rounded icon-md"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end m-0">
                    <a href="javascript:;" class="dropdown-item">Edit</a>
                    <a href="javascript:;" class="dropdown-item">Suspend</a>
                  </div>
                  @endrole
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">Tidak ada user ditemukan.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="row mx-3 my-3">
        <div class="col">
          <small class="text-muted">Showing {{ $users->count() }} entries</small>
        </div>
      </div>
    </div>
  </div>

</div>

@role('Administrator')
<!-- Add / Edit Role Modal -->
<div class="modal fade" id="addRoleModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content p-3 p-md-5">
      <div class="modal-header mb-6 pb-0">
        <h4 class="role-title fw-semibold">Add New Role</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <form method="POST" id="roleForm" action="{{ route('roles.store') }}">
          @csrf
          <input type="hidden" name="_method" id="roleFormMethod" value="POST">

          <div class="mb-6">
            <label class="form-label" for="modalRoleName">Role Name <span class="text-danger">*</span></label>
            <input type="text" id="modalRoleName" name="name"
              class="form-control" placeholder="Enter a role name">
          </div>

          <h5 class="mb-4">Role Permissions</h5>

          @if ($permissions->count() > 0)
          <div class="table-responsive">
            <table class="table table-flush-spacing">
              <tbody>
                <tr>
                  <td class="text-nowrap fw-semibold">Select All</td>
                  <td>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="selectAllPerms">
                      <label class="form-check-label" for="selectAllPerms">Centang semua permission</label>
                    </div>
                  </td>
                </tr>
                @foreach ($permissions as $perm)
                <tr>
                  <td class="text-nowrap fw-medium text-heading">{{ $perm->name }}</td>
                  <td>
                    <div class="form-check">
                      <input class="form-check-input perm-check" type="checkbox"
                        name="permissions[]"
                        value="{{ $perm->name }}"
                        id="perm-{{ $perm->id }}">
                      <label class="form-check-label" for="perm-{{ $perm->id }}">Aktifkan</label>
                    </div>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          @else
          <div class="alert alert-info">
            Belum ada permission. <a href="{{ route('permissions.index') }}">Buat permission dulu</a> sebelum assign ke role.
          </div>
          @endif

          <div class="d-flex gap-4 mt-4">
            <button type="submit" class="btn btn-primary">Submit</button>
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endrole
@endsection

@push('scripts')
<script>
  // Select all table checkboxes
  var selectAll = document.getElementById('selectAll');
  if (selectAll) {
    selectAll.addEventListener('change', function () {
      document.querySelectorAll('tbody .form-check-input').forEach(cb => cb.checked = this.checked);
    });
  }

  // Select all permissions
  var selectAllPerms = document.getElementById('selectAllPerms');
  if (selectAllPerms) {
    selectAllPerms.addEventListener('change', function () {
      document.querySelectorAll('.perm-check').forEach(cb => cb.checked = this.checked);
    });
  }

  // Reset modal saat Add New Role diklik
  document.querySelectorAll('[data-bs-target="#addRoleModal"]:not(.role-edit-modal)').forEach(function (el) {
    el.addEventListener('click', function () {
      document.querySelector('.role-title').textContent   = 'Add New Role';
      document.getElementById('roleForm').action          = '{{ route("roles.store") }}';
      document.getElementById('roleFormMethod').value     = 'POST';
      document.getElementById('modalRoleName').value      = '';
      document.querySelectorAll('.perm-check').forEach(cb => cb.checked = false);
      if (selectAllPerms) selectAllPerms.checked = false;
    });
  });

  // Pre-fill modal saat Edit Role diklik
  document.querySelectorAll('.role-edit-modal').forEach(function (el) {
    el.addEventListener('click', function () {
      var id          = this.dataset.id;
      var name        = this.dataset.name;
      var perms       = JSON.parse(this.dataset.permissions || '[]');
      var base        = '{{ url("/roles") }}';

      document.querySelector('.role-title').textContent   = 'Edit Role';
      document.getElementById('roleForm').action          = base + '/' + id;
      document.getElementById('roleFormMethod').value     = 'PUT';
      document.getElementById('modalRoleName').value      = name;

      // Uncheck semua, lalu centang yang sesuai
      document.querySelectorAll('.perm-check').forEach(function (cb) {
        cb.checked = perms.includes(cb.value);
      });

      // Update select all state
      var allChecked = document.querySelectorAll('.perm-check').length > 0 &&
        Array.from(document.querySelectorAll('.perm-check')).every(cb => cb.checked);
      if (selectAllPerms) selectAllPerms.checked = allChecked;
    });
  });
</script>
@endpush
