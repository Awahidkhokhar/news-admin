    @extends('admin.layouts.master')
    @section('title', 'Categories')

    @section('content')
        <div class="pagetitle d-flex justify-content-between align-items-center">
            <h1>Categories</h1>
            <div>
                <a href="{{ route('categories.add') }}" class="btn btn-light">
                    <i class="bi bi-person-plus"></i> Add
                </a>
            </div>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body">
                            {{-- Render DataTable --}}
                            {!! $dataTable->table(['class' => 'table table-striped table-bordered'], true) !!}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endsection


    @push('styles')
        <link href="{{ asset('assets/css/dataTables.dataTables.min.css') }}" rel="stylesheet">
    @endpush

    @push('scripts')
        <script src="{{ asset('assets/js/dataTables.min.js') }}"></script>
        {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
    @endpush
