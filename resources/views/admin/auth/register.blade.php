@extends('admin.layout')

@section('title', 'Admin Register')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card card-success mt-5">
            <div class="card-header text-center">
                <h3>Admin Register</h3>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('admin.register.submit') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <!-- Role Dropdown -->
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" class="form-control" required>
                            <option value="">Select Role</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                            <option value="expert" {{ old('role') == 'expert' ? 'selected' : '' }}>Expert</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success btn-block">Register</button>
                    <p class="mt-2">Already have an account? <a href="{{ route('admin.login.form') }}">Login</a></p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
