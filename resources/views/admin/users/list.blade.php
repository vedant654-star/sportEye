@extends('admin.layout')

@section('title', 'Users')
@section('page-title', 'Users')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
@endpush

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title d-inline">Users</h3>

        <!-- FLOAT RIGHT BUTTON -->
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm float-right">
            <i class="fas fa-plus"></i> Add User
        </a>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped" id="users-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
$(function () {
    $('#users-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.users.data') }}",
        columns: [
            { data: 'id' },
            { data: 'name' },
            { data: 'email' },
            { data: 'role' },
            { data: 'created_at' },
            { data: 'action', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush
