@extends('admin.layouts.master')
@section('title', 'Dashboard')

@section('content')
    <div class="pagetitle d-flex justify-content-between align-items-center">
        <div>
            <h1>Add Categories</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('categories') }}">Tables</a></li>
                    <li class="breadcrumb-item active">Data</li>
                </ol>
            </nav>
        </div>
        <div>

        </div>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body mt-4">
                        <form id="myForm" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold">English Title</label>
                                <input type="text" name="english_title" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Sindhi Title</label>
                                <input type="text" name="sindhi_title" class="form-control" dir="rtl">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Urdu Title</label>
                                <input type="text" name="urdu_title" class="form-control" dir="rtl">
                            </div>

                            <div class="modal-footer bg-light  rounded-bottom-4">

                                <button type="submit"
                                    class="btn btn-primary submit-form px-4 d-flex align-items-center gap-2">
                                    <div class="spinner-border isloading d-none" role="status"
                                        style="width: 1.5rem; height: 1.5rem;">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    save
                                </button>

                            </div>
                        </form>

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
    <script>
        let table = new DataTable('#categories');

        document.querySelector('#myForm').addEventListener('submit', async function(event) {
            event.preventDefault();

            // Remove old error messages first
            document.querySelectorAll('.text-danger').forEach(el => el.remove());

            const form = this;
            const formData = new FormData(form);

            // ✅ Show spinner before request
            document.querySelector(".submit-form").classList.add("disabled");
            document.querySelector(".isloading").classList.remove("d-none");

            try {
                const response = await fetch("{{ route('categories.store') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: formData
                });

                const data = await response.json();

                // ✅ Handle validation errors
                if (!response.ok && response.status === 422) {
                    const errors = data.errors;
                    for (const fieldName in errors) {
                        const input = form.querySelector(`[name="${fieldName}"]`);
                        if (input) {
                            const errorDiv = document.createElement('div');
                            errorDiv.classList.add('text-danger', 'mt-1', 'small');
                            errorDiv.textContent = errors[fieldName][0];
                            input.insertAdjacentElement('afterend', errorDiv);
                        }
                    }
                    document.querySelector(".submit-form").classList.remove("disabled");
                    document.querySelector(".isloading").classList.add("d-none");

                    return;
                }


                toastr.success(data.message);
                form.reset();

            } catch (error) {
                console.error('Error:', error);
                alert('Unexpected error occurred.');
            } finally {
                // ✅ Always hide spinner after everything
                document.querySelector(".submit-form").classList.remove("disabled");
                document.querySelector(".isloading").classList.add("d-none");
            }
        });
    </script>
@endpush
