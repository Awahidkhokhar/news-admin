@extends('admin.layouts.master')
@section('title', 'pending List')

@section('content')


    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            {{ $dataTable->table(['class' => 'table table-bordered table-striped w-100'], true) }}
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
