@extends('admin.layout')

@section('title', 'Sports')
@section('page-title', 'Sports')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
@endpush

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title d-inline">Sports</h3>

        <a href="{{ route('admin.sports.create') }}"
           class="btn btn-primary btn-sm float-right">
            <i class="fas fa-plus"></i> Add Sport
        </a>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped" id="sports-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th width="120">Action</th>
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
    $('#sports-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.sports.data') }}",
        columns: [
            { data: 'id' },
            { data: 'name' },
            { data: 'description' },
            { data: 'action', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush
