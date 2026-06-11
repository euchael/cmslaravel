@extends('layouts.app')

@section('title', 'Permission List')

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

  <div class="card">
    <div class="card-datatable">

      <!-- Toolbar -->
      <div class="row mx-3 my-3 justify-content-between align-items-center">
        <div class="col-md-auto me-auto">
          <div class="input-group">
            <span class="input-group-text"><i class="bx bx-search"></i></span>
            <input type="search" id="permSearch" class="form-control" placeholder="Search Permission">
          </div>
        </div>
        @role('Administrator')
        <div class="col-md-auto ms-auto">
          <button type="button" class="btn btn-primary add-perm-btn"
            data-bs-toggle="modal" data-bs-target="#permissionModal">
            <i class="bx bx-plus me-1"></i> Add Permission
          </button>
        </div>
        @endrole
      </div>

      <!-- Table -->
      <div class="table-responsive text-nowrap">
        <table class="table border-top" id="permTable">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Linked Menu</th>
              <th>Assigned To</th>
              <th>Created Date</th>
              @role('Administrator')<th>Actions</th>@endrole
            </tr>
          </thead>
          <tbody class="table-border-bottom-0">
            @forelse ($permissions as $i => $perm)
            <tr>
              <td>{{ $i + 1 }}</td>
              <td><span class="fw-medium text-heading text-nowrap">{{ $perm->name }}</span></td>
              <td>
                @if(isset($menuMap[$perm->name]))
                  <span class="badge bg-label-primary">{{ $menuMap[$perm->name] }}</span>
                @else
                  <span class="text-muted fst-italic">Belum di-link</span>
                @endif
              </td>
              <td>
                <div class="d-flex flex-wrap gap-2">
                  @forelse ($perm->roles as $role)
                    <span class="badge {{ $roleColors[$role->name] ?? 'bg-label-secondary' }} text-capitalize">
                      {{ $role->name }}
                    </span>
                  @empty
                    <span class="text-muted fst-italic">Belum di-assign</span>
                  @endforelse
                </div>
              </td>
              <td>{{ $perm->created_at->format('d M Y') }}</td>
              @role('Administrator')
              <td>
                <div class="d-flex align-items-center">
                  <button type="button" class="btn btn-icon edit-perm-btn"
                    data-id="{{ $perm->id }}"
                    data-name="{{ $perm->name }}"
                    data-bs-toggle="modal" data-bs-target="#permissionModal"
                    title="Edit">
                    <i class="bx bx-edit icon-md"></i>
                  </button>
                  <form action="{{ route('permissions.destroy', $perm->id) }}" method="POST"
                    onsubmit="return confirm('Hapus permission \'{{ addslashes($perm->name) }}\'?')" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-icon text-danger" title="Delete">
                      <i class="bx bx-trash icon-md"></i>
                    </button>
                  </form>
                </div>
              </td>
              @endrole
            </tr>
            @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">
                <i class="bx bx-key fs-1 d-block mb-2"></i>
                Belum ada permission. Klik <strong>Add Permission</strong> untuk membuat.
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="row mx-3 my-3">
        <div class="col">
          <small class="text-muted">Showing {{ $permissions->count() }} permissions</small>
        </div>
      </div>
    </div>
  </div>

</div>

@role('Administrator')
<!-- Add / Edit Permission Modal -->
<div class="modal fade" id="permissionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title perm-modal-title">Add a new permission</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" id="permForm" action="{{ route('permissions.store') }}">
        @csrf
        <input type="hidden" name="_method" id="permFormMethod" value="POST">
        <div class="modal-body">
          <p class="text-muted">
            Nama permission bebas — gunakan nama yang mudah dikenali, contoh: <code>userpage</code>, <code>rolespage</code>, <code>laporan-keuangan</code>.
          </p>
          <div class="mb-3">
            <label class="form-label" for="permName">Permission Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="permName" name="name"
              placeholder="Contoh: userpage" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="permSubmitBtn">Create Permission</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endrole
@endsection

@push('scripts')
<script>
  // Live search
  document.getElementById('permSearch').addEventListener('input', function () {
    var q = this.value.toLowerCase();
    document.querySelectorAll('#permTable tbody tr').forEach(function (row) {
      row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });

  // Reset modal → Add mode
  document.querySelectorAll('.add-perm-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelector('.perm-modal-title').textContent = 'Add a new permission';
      document.getElementById('permForm').action              = '{{ route("permissions.store") }}';
      document.getElementById('permFormMethod').value         = 'POST';
      document.getElementById('permName').value               = '';
      document.getElementById('permSubmitBtn').textContent    = 'Create Permission';
    });
  });

  // Pre-fill modal → Edit mode
  document.querySelectorAll('.edit-perm-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id   = this.dataset.id;
      var name = this.dataset.name;
      var base = '{{ url("/permissions") }}';
      document.querySelector('.perm-modal-title').textContent = 'Edit Permission';
      document.getElementById('permForm').action              = base + '/' + id;
      document.getElementById('permFormMethod').value         = 'PUT';
      document.getElementById('permName').value               = name;
      document.getElementById('permSubmitBtn').textContent    = 'Update Permission';
    });
  });
</script>
@endpush
