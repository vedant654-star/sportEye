@extends('admin.layout')

@section('title', 'Experts')
@section('page-title', 'Experts')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
@endpush

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title d-inline">Experts</h3>
        <a href="{{ route('admin.experts.create') }}" class="btn btn-primary btn-sm float-right">
            <i class="fas fa-plus"></i> Add Expert
        </a>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped" id="experts-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Avatar</th>
                    <th>Expert Name</th>
                    <th>Sport</th>
                    <th>Experience</th>
                    <th>Ratings</th>
                    <th>About</th>
                    <th>Address</th>
                    <th>Available Time</th>
                    <th width="150">Action</th>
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
    $('#experts-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.experts.data') }}",
        columns: [
            { data: 'id' },
            { data: 'avatar', orderable: false, searchable: false },
            { data: 'expert_name' },
            { data: 'sport' },
            { data: 'experience' },
            { data: 'ratings' },
            { data: 'about' },
            { data: 'address' },
            { data: 'available_time', orderable: false, searchable: false },
            { data: 'action', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush
