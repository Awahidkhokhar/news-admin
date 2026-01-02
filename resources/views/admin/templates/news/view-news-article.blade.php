@extends('admin.layouts.master')
@section('title', 'News List')

@section('content')
    <div class="pagetitle d-flex justify-content-between align-items-center mb-3">
        <h1>News Articles</h1>

        <div class="d-flex align-items-center gap-2">
            <select id="langSelect" class="form-select w-auto">
                <option value="">All Languages</option>
                @foreach ($mediums as $medium)
                    <option value="{{ $medium->code }}" {{ app()->getLocale() == $medium->code ? 'selected' : '' }}>
                        {{ $medium->name }}
                    </option>
                @endforeach
            </select>

            <a href="{{ route('news.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add News
            </a>
        </div>
    </div>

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

    <script>
        document.querySelector('#langSelect').addEventListener('change', function() {
            let lang = this.value;
            window.location.href = '?lang=' + lang;
        });
    </script>
@endpush
