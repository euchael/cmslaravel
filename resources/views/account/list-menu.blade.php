@extends('layouts.app')

@section('title', 'List Menu')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Account Settings /</span> List Menu
  </h4>

  @if (session('success'))
    <div class="alert alert-success alert-dismissible mb-4" role="alert">
      <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
      <h5 class="mb-0">Menu List</h5>
      <div class="d-flex align-items-center gap-2">
        <form method="GET" action="{{ route('account.list-menu') }}" class="d-flex">
          <div class="input-group input-group-sm" style="width: 220px;">
            <span class="input-group-text"><i class="bx bx-search"></i></span>
            <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search menu..." />
          </div>
          @if(request('search'))
            <a href="{{ route('account.list-menu') }}" class="btn btn-sm btn-outline-secondary ms-1"><i class="bx bx-x"></i></a>
          @endif
        </form>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#menuModal" id="addMenuBtn">
          <i class="bx bx-plus me-1"></i> Add Menu
        </button>
      </div>
    </div>

    <div class="table-responsive text-nowrap">
      <table class="table">
        <thead>
          <tr>
            <th>#</th>
            <th>Menu Name</th>
            <th>Group</th>
            <th>Icon</th>
            <th>Path</th>
            <th>Permission</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse ($menus as $index => $menu)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td><strong>{{ $menu->name }}</strong></td>
            <td>
              @if($menu->group)
                <span class="badge bg-label-info">{{ $menu->group }}</span>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td>
              <span class="avatar avatar-xs me-2">
                <span class="avatar-initial rounded bg-label-primary">
                  <i class="bx {{ $menu->icon }}"></i>
                </span>
              </span>
              <code class="text-muted">{{ $menu->icon }}</code>
            </td>
            <td><code>{{ $menu->path }}</code></td>
            <td>
              @if($menu->permission)
                <span class="badge bg-label-warning">{{ $menu->permission }}</span>
              @else
                <span class="badge bg-label-secondary">Semua user</span>
              @endif
            </td>
            <td>
              <span class="badge {{ $menu->status === 'Active' ? 'bg-label-success' : 'bg-label-secondary' }}">
                {{ $menu->status }}
              </span>
            </td>
            <td>
              <div class="dropdown">
                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                  <i class="bx bx-dots-vertical-rounded"></i>
                </button>
                <div class="dropdown-menu">
                  <button type="button" class="dropdown-item edit-menu-btn"
                    data-bs-toggle="modal" data-bs-target="#menuModal"
                    data-id="{{ $menu->id }}"
                    data-name="{{ $menu->name }}"
                    data-icon="{{ $menu->icon }}"
                    data-path="{{ $menu->path }}"
                    data-group="{{ $menu->group }}"
                    data-permission="{{ $menu->permission }}"
                    data-status="{{ $menu->status }}">
                    <i class="bx bx-edit-alt me-1"></i> Edit
                  </button>
                  <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Hapus menu \'{{ $menu->name }}\'?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="dropdown-item text-danger">
                      <i class="bx bx-trash me-1"></i> Delete
                    </button>
                  </form>
                </div>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center text-muted py-4">Belum ada menu.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add/Edit Menu Modal -->
<div class="modal fade" id="menuModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="menuModalTitle">Add Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="menuForm" method="POST" action="{{ route('menus.store') }}">
        @csrf
        <input type="hidden" name="_method" id="formMethod" value="POST" />
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Menu Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="name" id="modalName" placeholder="e.g. User List" required />
          </div>
          <div class="mb-3">
            <label class="form-label">Group <small class="text-muted">(kosongkan jika top-level)</small></label>
            <input type="text" class="form-control" name="group" id="modalGroup" placeholder="e.g. User Management" />
          </div>
          <div class="mb-3">
            <label class="form-label">Icon <small class="text-muted">(Boxicons)</small></label>
            <input type="text" class="form-control" name="icon" id="modalIcon" placeholder="e.g. bx-group" />
          </div>
          <div class="mb-3">
            <label class="form-label">Path <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="path" id="modalPath" placeholder="e.g. /users" required />
          </div>
          <div class="mb-3">
            <label class="form-label">Permission</label>
            <select class="form-select" name="permission" id="modalPermission">
              <option value="">— Semua user login (tanpa permission) —</option>
              @foreach ($permissions as $perm)
                <option value="{{ $perm->name }}">{{ $perm->name }}</option>
              @endforeach
            </select>
            <small class="text-muted">Pilih permission yang dibutuhkan untuk melihat menu ini</small>
          </div>
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" name="status" id="modalStatus">
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="modalSubmitBtn">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  var addMenuBtn = document.getElementById('addMenuBtn');
  var menuForm   = document.getElementById('menuForm');
  var formMethod = document.getElementById('formMethod');
  var modalTitle = document.getElementById('menuModalTitle');
  var submitBtn  = document.getElementById('modalSubmitBtn');
  var storeUrl   = '{{ route("menus.store") }}';

  addMenuBtn.addEventListener('click', function () {
    modalTitle.textContent = 'Add Menu';
    submitBtn.textContent  = 'Save';
    menuForm.action        = storeUrl;
    formMethod.value       = 'POST';
    document.getElementById('modalName').value       = '';
    document.getElementById('modalGroup').value      = '';
    document.getElementById('modalIcon').value       = 'bx-circle';
    document.getElementById('modalPath').value       = '';
    document.getElementById('modalPermission').value = '';
    document.getElementById('modalStatus').value     = 'Active';
  });

  document.querySelectorAll('.edit-menu-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var base = '{{ url("/account/list-menu") }}';
      modalTitle.textContent = 'Edit Menu';
      submitBtn.textContent  = 'Update';
      menuForm.action        = base + '/' + this.dataset.id;
      formMethod.value       = 'PUT';
      document.getElementById('modalName').value       = this.dataset.name;
      document.getElementById('modalGroup').value      = this.dataset.group || '';
      document.getElementById('modalIcon').value       = this.dataset.icon;
      document.getElementById('modalPath').value       = this.dataset.path;
      document.getElementById('modalPermission').value = this.dataset.permission || '';
      document.getElementById('modalStatus').value     = this.dataset.status;
    });
  });
</script>
@endpush
