@extends('admin.layout')

@section('title', 'Add User')
@section('page-title', 'Add User')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Create User</h3>
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="card-body">

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    <option value="">-- Select Role --</option>
                    <option value="user">User</option>
                    <option value="expert">Expert</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

        </div>

        <div class="card-footer">
            <button class="btn btn-success">
                <i class="fas fa-save"></i> Save
            </button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                Back
            </a>
        </div>
    </form>
</div>
@endsection
