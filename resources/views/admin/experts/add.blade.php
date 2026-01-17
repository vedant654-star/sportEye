@extends('admin.layout')

@section('title','Add Expert')
@section('page-title','Add Expert')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Add Expert</h3>
            </div>

            <form action="{{ route('admin.experts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <div class="form-group">
                        <label>Expert Name</label>
                        <input type="text" name="expert_name" class="form-control" value="{{ old('expert_name') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Sport</label>
                        <select name="sport_id" class="form-control" required>
                            <option value="">Select Sport</option>
                            @foreach($sports as $sport)
                                <option value="{{ $sport->id }}" {{ old('sport_id') == $sport->id ? 'selected' : '' }}>{{ $sport->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Experience (Years)</label>
                        <input type="number" name="experience" class="form-control" value="{{ old('experience') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Ratings</label>
                        <input type="number" step="0.1" min="0" max="5" name="ratings" class="form-control" value="{{ old('ratings') }}">
                    </div>

                    <div class="form-group">
                        <label>Avatar</label>
                        <input type="file" name="avatar" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>About</label>
                        <textarea name="about" class="form-control" rows="3">{{ old('about') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Available Time Slots</label>
                        <small class="text-muted d-block mb-2">Select multiple slots (morning/afternoon/evening, 30-min gap)</small>
                        <select name="available_time[]" class="form-control" multiple>
                            @php
                                $slots = ['09:00','09:30','10:00','10:30','11:00','11:30','12:00','12:30',
                                          '13:00','13:30','14:00','14:30','15:00','15:30','16:00','16:30','17:00','17:30'];
                            @endphp
                            @foreach($slots as $slot)
                                <option value="{{ $slot }}" {{ is_array(old('available_time')) && in_array($slot, old('available_time')) ? 'selected' : '' }}>
                                    {{ $slot }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="card-footer text-right">
                    <a href="{{ route('admin.experts.index') }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-primary">Save Expert</button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection
