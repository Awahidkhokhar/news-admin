@extends('admin.layouts.admin-master')
@section('title', 'Padding News')

@section('content')
    <div class="pagetitle d-flex justify-content-between align-items-center mb-3">
        <select id="langSelect" class="form-select w-auto">
            <option value="" {{ request('lang') == '' ? 'selected' : '' }}>All Languages</option>
            @foreach ($mediums as $medium)
                <option value="{{ $medium->code }}" {{ request('lang') == $medium->code ? 'selected' : '' }}>
                    {{ $medium->name }}
                </option>
            @endforeach
        </select>
        <a href="{{ route('reporter.news.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add</a>
    </div>
    <nav>
        <div class="nav nav-tabs" id="statusTabs" role="tablist">

            <button type="button" class="nav-link {{ request()->routeIs('reporter.news.active') ? 'active' : '' }}"
                onclick="window.location.href='{{ route('reporter.news.active') }}'">
                Active
            </button>

            <button type="button" class="nav-link {{ request()->routeIs('reporter.news.pending') ? 'active' : '' }}"
                onclick="window.location.href='{{ route('reporter.news.pending') }}'">
                Pending
            </button>

            <button type="button" class="nav-link {{ request()->routeIs('reporter.news.draft') ? 'active' : '' }}"
                onclick="window.location.href='{{ route('reporter.news.draft') }}'">
                Draft
            </button>
        </div>
    </nav>
    <div class="card border-0 shadow-sm rounded-4">
        <span class="m-3">Padding News</span>
        <div class="card-body">
            {{-- ✅ DataTable --}}
            {{ $dataTable->table(['id' => 'padding-table', 'class' => 'table table-bordered table-striped w-100'], true) }}
        </div>
    </div>
@endsection

@push('styles')
    <link href="{{ asset('assets/css/dataTables.dataTables.min.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/dataTables.min.js') }}"></script>
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
    <script>
        document.getElementById('langSelect').addEventListener('change', function() {
            let lang = this.value;
            window.location.href = '?lang=' + lang;
        });
    </script>
@endpush
