@extends('admin.layout')

@section('title', 'Admin Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card card-primary mt-5">
            <div class="card-header text-center">
                <h3>Admin Login</h3>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                <form action="{{ route('admin.login.submit') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                    <p class="mt-2">Don't have an account? <a href="{{ route('admin.register.form') }}">Register</a></p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
