@extends('admin.layouts.master')
@section('title', 'Manage Users')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-semibold">Manage Users</h3>
            <a href="{{ route('users.create') }}" class="btn btn-primary">
                <i class="bi bi-person-plus"></i> Add New User
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                {{ $dataTable->table(['class' => 'table table-hover w-100']) }}
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href="{{ asset('assets/css/dataTables.dataTables.min.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/dataTables.min.js') }}"></script>
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
@endpush
