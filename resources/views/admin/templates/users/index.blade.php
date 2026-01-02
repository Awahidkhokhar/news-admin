@extends('admin.layouts.master')
@section('title', 'Manage Users')

@section('content')
    <div class="container">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-primary text-white fw-semibold">
                Manage Users
            </div>
            <div class="card-body">
                {{ $dataTable->table(['class' => 'table table-striped table-bordered w-100']) }}
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css" rel="stylesheet">
@endpush

@push('scripts')
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
@endpush
