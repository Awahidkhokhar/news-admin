@extends('admin.layouts.master')
@section('title', 'Edit Category')

@section('content')
    <div class="card">
        <div class="card-body">
            <h4>Edit Category</h4>
            <form id="editForm">
                @csrf
                <div class="mb-3">
                    <label>English Title</label>
                    <input type="text" name="english_title" value="{{ $category->english_title }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Sindhi Title</label>
                    <input type="text" name="sindhi_title" value="{{ $category->sindhi_title }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Urdu Title</label>
                    <input type="text" name="urdu_title" value="{{ $category->urdu_title }}" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary submit-form px-4 d-flex align-items-center gap-2">
                    <div class="spinner-border isloading d-none" role="status" style="width: 1.5rem; height: 1.5rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    Update
                </button>
            </form>
        </div>
    </div>
@endsection
@push('styles')
@endpush
@push('scripts')
    <script>
        const form = document.getElementById('editForm');

        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            // 🧹 Remove old validation errors
            document.querySelectorAll('.text-danger').forEach(el => el.remove());

            const formData = new FormData(form);

            document.querySelector(".submit-form").classList.add("disabled");
            document.querySelector(".isloading").classList.remove("d-none");


            try {
                const response = await fetch(
                    "{{ route('categories.update', $category->id) }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: formData
                    }
                );


                const data = await response.json();

                // ⚠️ Validation Errors
                if (response.status === 422) {
                    const errors = data.errors;
                    for (const field in errors) {
                        const input = form.querySelector(`[name="${field}"]`);
                        if (input) {
                            const errorDiv = document.createElement('div');
                            errorDiv.classList.add('text-danger', 'mt-1', 'small');
                            errorDiv.textContent = errors[field][0];
                            input.insertAdjacentElement('afterend', errorDiv);
                        }
                    }
                    document.querySelector(".submit-form").classList.add("disabled");
                    document.querySelector(".isloading").classList.remove("d-none");

                    return;
                }

                // ✅ Success
                if (data.success) {
                    toastr.success(data.message);

                } else {
                    toastr.success(data.message || "Something went wrong");
                }

            } catch (error) {
                console.error('Error:', error);
                toastr.success("Unexpected error occurred.");
            } finally {
                document.querySelector(".submit-form").classList.remove("disabled");
                document.querySelector(".isloading").classList.add("d-none");
            }
        });
    </script>
@endpush
