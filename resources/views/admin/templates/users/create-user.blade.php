@extends('admin.layouts.master')
@section('title', 'Create User')

@section('content')
    <section class="section">
        <div class="row">

            <div class="col-lg-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <h5 class="card-title pb-2 mb-4 fw-semibold text-dark">User Information</h5>

                        <form id="createUserForm" enctype="multipart/form-data" novalidate>
                            @csrf

                            <div class="row g-3">
                                {{-- Name --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter name">
                                    <small class="text-danger error-message"></small>
                                </div>

                                {{-- Email --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" name="email" class="form-control"
                                        placeholder="Enter email address">
                                    <small class="text-danger error-message"></small>
                                </div>

                                {{-- Password --}}
                                {{-- <div class="col-md-6">
                                    <label class="form-label fw-semibold">Password</label>
                                    <input type="password" name="password" class="form-control" placeholder="Enter password"
                                        value="{{ str()->random(8) }}">
                                    <small class="text-danger error-message"></small>
                                </div> --}}

                                {{-- Phone --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone</label>
                                    <input type="text" name="phone" class="form-control"
                                        placeholder="Enter phone number">
                                    <small class="text-danger error-message"></small>
                                </div>

                                {{-- Role --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Role</label>
                                    <select name="role" class="form-select">
                                        <option value="">Select Role</option>
                                        <option value="admin">Admin</option>
                                        <option value="editor">Editor</option>
                                        <option value="user">User</option>
                                    </select>
                                    <small class="text-danger error-message"></small>
                                </div>

                                {{-- Photo --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Profile Photo</label>
                                    <input type="file" name="photo" class="form-control">
                                    <small class="text-danger error-message"></small>
                                </div>

                                {{-- Description --}}
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Description</label>
                                    <textarea class="form-control" name="description" rows="3" placeholder="Enter description..."></textarea>
                                    <small class="text-danger error-message"></small>
                                </div>

                                <div class="col-12 mt-3 d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary px-4 me-2">
                                        <i class="bi bi-save me-1"></i> Save
                                    </button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
    <script>
        document.getElementById('createUserForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = e.target;
            const formData = new FormData(form);

            // clear old errors
            document.querySelectorAll('.error-message').forEach(el => el.textContent = '');

            fetch("{{ route('users.store') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('input[name=_token]').value,
                    },
                    body: formData
                })
                .then(async (response) => {
                    const data = await response.json().catch(() => null);
                    if (!data) throw new Error("Invalid JSON from server");
                    return data;
                })
                .then((data) => {
                    if (data.success) {
                        alert(data.message);
                        form.reset();
                    } else if (data.errors) {
                        for (let field in data.errors) {
                            let input = form.querySelector(`[name="${field}"]`);
                            if (input) {
                                input.nextElementSibling.textContent = data.errors[field][0];
                            }
                        }
                    } else {
                        alert(data.message || "Unexpected error occurred.");
                    }
                })
                .catch(error => console.error("Error:", error));

        });
    </script>
@endpush
