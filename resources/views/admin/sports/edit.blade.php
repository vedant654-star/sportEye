@extends('admin.layout')

@section('title', 'Edit Sport')
@section('page-title', 'Edit Sport')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Edit Sport</h3>
            </div>

            <form action="{{ route('admin.sports.update', $sport->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-body">

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Sport Name --}}
                    <div class="form-group">
                        <label>Sport Name</label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name', $sport->name) }}"
                               required>
                    </div>

                    {{-- Description --}}
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="3">{{ old('description', $sport->description) }}</textarea>
                    </div>

                </div>

                <div class="card-footer text-right">
                    <a href="{{ route('admin.sports.index') }}" class="btn btn-secondary">
                        Back
                    </a>
                    <button type="submit" class="btn btn-warning">
                        Update Sport
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection
