@extends('dashboard.layouts.main')

@section('container')
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">User Management</h1>
  </div>

  <a href="{{ url('/dashboard/users/create') }}" class="btn btn-primary mb-3">
    <i class="bi bi-person-plus-fill me-1"></i> Tambah User
  </a>

  <div class="table-responsive col-lg-10">
    <table class="table table-striped table-bordered align-middle">
      <thead class="table-dark text-center">
        <tr>
          <th scope="col">#</th>
          <th scope="col">Name</th>
          <th scope="col">Username</th>
          <th scope="col">Email</th>
          <th scope="col">Role</th>
          <th scope="col">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($users as $user)
        <tr>
          <td class="text-center">{{ $loop->iteration }}</td>
          <td>{{ $user->name }}</td>
          <td>{{ $user->username }}</td>
          <td>{{ $user->email }}</td>
          <td class="text-center">
            @if ($user->is_superadmin && $user->is_admin)
              <span class="badge bg-danger">Superadmin + Admin</span>
            @elseif ($user->is_superadmin)
              <span class="badge bg-danger">Superadmin</span>
            @elseif ($user->is_admin)
              <span class="badge bg-success">Admin</span>
            @else
              <span class="badge bg-secondary">User</span>
            @endif
          </td>
          <td>
            <div class="d-flex gap-2">
              <a href="{{ url('/dashboard/users/' . $user->id . '/edit') }}"
                class="btn btn-warning btn-sm d-inline-flex align-items-center" data-bs-toggle="tooltip" title="Edit">
                <i class="bi bi-pencil-square me-1"></i> Edit
              </a>

              <form action="{{ url('/dashboard/users/' . $user->id) }}" method="POST"
                onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm d-inline-flex align-items-center" data-bs-toggle="tooltip"
                  title="Hapus">
                  <i class="bi bi-trash me-1"></i> Hapus
                </button>
              </form>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

</main>
@endsection
