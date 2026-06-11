@extends('layouts.app')

@section('title', 'User List')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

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

  <!-- Stat Cards -->
  <div class="row g-6 mb-6">
    <div class="col-sm-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span class="text-heading">Total Users</span>
              <div class="d-flex align-items-center my-1"><h4 class="mb-0 me-2">{{ $total }}</h4></div>
              <small class="mb-0">Semua pengguna terdaftar</small>
            </div>
            <div class="avatar"><span class="avatar-initial rounded bg-label-primary"><i class="bx bx-group fs-4"></i></span></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span class="text-heading">Active Users</span>
              <div class="d-flex align-items-center my-1"><h4 class="mb-0 me-2">{{ $active }}</h4></div>
              <small class="mb-0">Email sudah terverifikasi</small>
            </div>
            <div class="avatar"><span class="avatar-initial rounded bg-label-success"><i class="bx bx-user-check fs-4"></i></span></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span class="text-heading">Pending Users</span>
              <div class="d-flex align-items-center my-1"><h4 class="mb-0 me-2">{{ $pending }}</h4></div>
              <small class="mb-0">Belum terverifikasi</small>
            </div>
            <div class="avatar"><span class="avatar-initial rounded bg-label-warning"><i class="bx bx-user-voice fs-4"></i></span></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span class="text-heading">New Today</span>
              <div class="d-flex align-items-center my-1"><h4 class="mb-0 me-2">{{ $today }}</h4></div>
              <small class="mb-0">Daftar hari ini</small>
            </div>
            <div class="avatar"><span class="avatar-initial rounded bg-label-info"><i class="bx bx-user-plus fs-4"></i></span></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- User List Table -->
  <div class="card">
    <!-- Filter Header -->
    <div class="card-header border-bottom">
      <h5 class="card-title mb-0">Search Filters</h5>
      <form method="GET" action="{{ route('users.list') }}" id="filterForm">
        <input type="hidden" name="search" value="{{ request('search') }}" id="hiddenSearch">
        <div class="d-flex justify-content-between align-items-center row pt-4 gap-md-0 g-6">
          <!-- Role filter dari DB -->
          <div class="col-md-4 user_role">
            <select name="role" class="form-select text-capitalize" onchange="document.getElementById('filterForm').submit()">
              <option value="">Select Role</option>
              @foreach ($roles as $r)
                <option value="{{ $r->name }}" {{ request('role') === $r->name ? 'selected' : '' }}>
                  {{ $r->name }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4 user_status">
            <select name="status" class="form-select text-capitalize" onchange="document.getElementById('filterForm').submit()">
              <option value="">Select Status</option>
              <option value="Active"   {{ request('status') === 'Active'   ? 'selected' : '' }}>Active</option>
              <option value="Pending"  {{ request('status') === 'Pending'  ? 'selected' : '' }}>Pending</option>
            </select>
          </div>
        </div>
      </form>
    </div>

    <div class="card-datatable">
      <div class="row mx-3 my-3 justify-content-between align-items-center">
        <div class="col-md-auto me-auto">
          <form method="GET" action="{{ route('users.list') }}" class="d-flex">
            @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
            @if(request('role'))   <input type="hidden" name="role"   value="{{ request('role') }}">   @endif
            <input type="search" name="search" class="form-control" placeholder="Search User"
              value="{{ request('search') }}">
          </form>
        </div>
        @role('Administrator')
        <div class="col-md-auto ms-auto">
          <button class="btn btn-primary" type="button"
            data-bs-toggle="offcanvas" data-bs-target="#offcanvasAddUser">
            <i class="bx bx-plus me-1"></i> Add New User
          </button>
        </div>
        @endrole
      </div>

      <div class="table-responsive text-nowrap">
        <table class="table border-top">
          <thead>
            <tr>
              <th><input class="form-check-input" type="checkbox" id="selectAll"></th>
              <th>User</th>
              <th>Role</th>
              <th>Plan</th>
              <th>Billing</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody class="table-border-bottom-0">
            @php $avatarFiles = ['1.png','2.png','5.png','6.png','7.png','9.png']; @endphp
            @forelse ($users as $user)
            <tr>
              <td><input class="form-check-input" type="checkbox" aria-label="Select row"></td>
              <td>
                <div class="d-flex justify-content-start align-items-center user-name">
                  <div class="avatar-wrapper">
                    <div class="avatar avatar-sm me-4">
                      <img src="{{ asset('assets/img/avatars/' . $avatarFiles[$user->id % count($avatarFiles)]) }}"
                        alt="{{ $user->name }}" class="rounded-circle">
                    </div>
                  </div>
                  <div class="d-flex flex-column">
                    <span class="fw-medium text-heading">{{ $user->name }}</span>
                    <small>{{ $user->email }}</small>
                  </div>
                </div>
              </td>
              <td>
                <span class="text-truncate d-flex align-items-center text-heading">
                  <i class="bx bx-user me-2 text-primary"></i>{{ $user->role_name }}
                </span>
              </td>
              <td><span class="text-heading">-</span></td>
              <td>-</td>
              <td>
                @if($user->email_verified_at)
                  <span class="badge bg-label-success">Active</span>
                @else
                  <span class="badge bg-label-warning">Pending</span>
                @endif
              </td>
              <td>
                <div class="d-flex align-items-center">
                  @role('Administrator')
                  <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                    onsubmit="return confirm('Hapus user {{ addslashes($user->name) }}?')" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-icon" {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                      <i class="bx bx-trash icon-md"></i>
                    </button>
                  </form>
                  @endrole
                  <a href="#" class="btn btn-icon"><i class="bx bx-show icon-md"></i></a>
                  <a href="javascript:;" class="btn btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                    <i class="bx bx-dots-vertical-rounded icon-md"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end m-0">
                    @role('Administrator')
                    <button type="button" class="dropdown-item edit-user-btn"
                      data-bs-toggle="offcanvas" data-bs-target="#offcanvasEditUser"
                      data-id="{{ $user->id }}"
                      data-name="{{ $user->name }}"
                      data-email="{{ $user->email }}"
                      data-role="{{ $user->role_name }}">
                      Edit
                    </button>
                    @endrole
                    <a href="javascript:;" class="dropdown-item">Suspend</a>
                  </div>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="7" class="text-center text-muted py-4">
                <i class="bx bx-user-x fs-1 d-block mb-2"></i>Tidak ada user ditemukan.
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="row mx-3 my-3 justify-content-between align-items-center">
        <div class="col-auto">
          @if($users->total() > 0)
            <small class="text-muted">Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} entries</small>
          @endif
        </div>
        <div class="col-auto">{{ $users->links('pagination::bootstrap-5') }}</div>
      </div>
    </div>
  </div>

</div>

@role('Administrator')
<!-- Offcanvas: Add New User -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAddUser" aria-labelledby="offcanvasAddUserLabel">
  <div class="offcanvas-header border-bottom">
    <h5 id="offcanvasAddUserLabel" class="offcanvas-title">Add New User</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body mx-0 flex-grow-0 p-6 h-100">
    <form method="POST" action="{{ route('users.store') }}">
      @csrf
      <div class="mb-4">
        <label class="form-label">Full Name</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror"
          name="name" placeholder="John Doe" value="{{ old('name') }}" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>
      <div class="mb-4">
        <label class="form-label">Email</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror"
          name="email" placeholder="john@example.com" value="{{ old('email') }}" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>
      <div class="mb-4">
        <label class="form-label">Role</label>
        <select class="form-select" name="role">
          <option value="">No Role</option>
          @foreach ($roles as $r)
            <option value="{{ $r->name }}" {{ old('role') === $r->name ? 'selected' : '' }}>{{ $r->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="mb-4">
        <label class="form-label">Password</label>
        <input type="password" class="form-control @error('password') is-invalid @enderror"
          name="password" placeholder="••••••••" required>
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>
      <div class="mb-6">
        <label class="form-label">Confirm Password</label>
        <input type="password" class="form-control" name="password_confirmation" placeholder="••••••••" required>
      </div>
      <div class="d-flex gap-3">
        <button type="submit" class="btn btn-primary">Save</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">Cancel</button>
      </div>
    </form>
  </div>
</div>

<!-- Offcanvas: Edit User -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEditUser" aria-labelledby="offcanvasEditUserLabel">
  <div class="offcanvas-header border-bottom">
    <h5 id="offcanvasEditUserLabel" class="offcanvas-title">Edit User</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body mx-0 flex-grow-0 p-6 h-100">
    <form method="POST" id="editUserForm" action="">
      @csrf @method('PUT')
      <div class="mb-4">
        <label class="form-label">Full Name</label>
        <input type="text" class="form-control" id="edit-user-name" name="name" required>
      </div>
      <div class="mb-4">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" id="edit-user-email" name="email" required>
      </div>
      <div class="mb-6">
        <label class="form-label">Role</label>
        <select class="form-select" id="edit-user-role" name="role">
          <option value="">No Role</option>
          @foreach ($roles as $r)
            <option value="{{ $r->name }}">{{ $r->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="d-flex gap-3">
        <button type="submit" class="btn btn-primary">Update</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">Cancel</button>
      </div>
    </form>
  </div>
</div>
@endrole
@endsection

@push('scripts')
<script>
  @if ($errors->any())
    var addCanvas = new bootstrap.Offcanvas(document.getElementById('offcanvasAddUser'));
    addCanvas.show();
  @endif

  var selectAll = document.getElementById('selectAll');
  if (selectAll) {
    selectAll.addEventListener('change', function() {
      document.querySelectorAll('tbody .form-check-input').forEach(cb => cb.checked = this.checked);
    });
  }

  document.querySelectorAll('.edit-user-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      var base = '{{ url("/users") }}';
      document.getElementById('editUserForm').action    = base + '/' + this.dataset.id;
      document.getElementById('edit-user-name').value  = this.dataset.name;
      document.getElementById('edit-user-email').value = this.dataset.email;
      var roleSelect = document.getElementById('edit-user-role');
      if (roleSelect) roleSelect.value = this.dataset.role !== 'No Role' ? this.dataset.role : '';
    });
  });
</script>
@endpush
