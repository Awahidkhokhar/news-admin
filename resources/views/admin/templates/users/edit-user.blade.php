@extends('admin.layouts.master')
@section('title', isset($user) ? 'Edit User' : 'Create User')

@section('content')
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <h5 class="card-title pb-2 mb-4 fw-semibold text-dark">
                            {{ isset($user) ? 'Edit User' : 'User Information' }}
                        </h5>

                        <form id="userForm" enctype="multipart/form-data" novalidate>
                            @csrf
                            @if (isset($user))
                                @method('PUT')
                            @endif

                            <div class="row g-3">
                                {{-- Name --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Name</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ $user->name ?? '' }}" placeholder="Enter name">
                                    <small class="text-danger error-message"></small>
                                </div>

                                {{-- Email --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ $user->email ?? '' }}" placeholder="Enter email address">
                                    <small class="text-danger error-message"></small>
                                </div>

                                {{-- Phone --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone</label>
                                    <input type="text" name="phone" class="form-control"
                                        value="{{ $user->phone ?? '' }}" placeholder="Enter phone number">
                                    <small class="text-danger error-message"></small>
                                </div>

                                {{-- Role --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Role</label>
                                    <select name="role" class="form-select">
                                        <option value="">Select Role</option>
                                        <option value="admin"
                                            {{ isset($user) && $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="editor"
                                            {{ isset($user) && $user->role == 'editor' ? 'selected' : '' }}>Editor
                                        </option>
                                        <option value="user"
                                            {{ isset($user) && $user->role == 'user' ? 'selected' : '' }}>User</option>
                                    </select>
                                    <small class="text-danger error-message"></small>
                                </div>

                                {{-- Photo --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Profile Photo</label>
                                    <input type="file" name="photo" class="form-control">
                                    <small class="text-danger error-message"></small>

                                    @if (isset($user) && $user->photo)
                                        <img src="{{ asset('storage/' . $user->photo) }}" alt="User Photo" width="70"
                                            class="mt-2 rounded">
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold d-block">Status</label>
                                    <input type="checkbox" name='status' data-toggle="toggle" data-onlabel="Active"
                                        data-offlabel="Inactive" {{ $user->status == 1 ? 'checked' : '' }}>

                                </div>
                                {{-- Description --}}
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Description</label>
                                    <textarea class="form-control" name="description" rows="3" placeholder="Enter description...">{{ $user->description ?? '' }}</textarea>
                                    <small class="text-danger error-message"></small>
                                </div>

                                <div class="col-12 mt-3 d-flex justify-content-end">

                                    <button type="submit"
                                        class="btn btn-primary submit-form px-4 d-flex align-items-center gap-2">
                                        <div class="spinner-border isloading d-none" role="status"
                                            style="width: 1.5rem; height: 1.5rem;">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        Update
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
@push('styles')
    <link href="{{ asset('assets/css/bootstrap5-toggle.min.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/bootstrap5-toggle.ecmas.min.js') }}"></script>

    <script>
        document.getElementById('userForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);
            document.querySelector(".submit-form").classList.add("disabled");
            document.querySelector(".isloading").classList.remove("d-none");

            document.querySelectorAll('.error-message').forEach(el => el.textContent = '');

            try {
                const response = await fetch(
                    "{{ isset($user) ? route('users.update', $user->id ?? 0) : route('users.store') }}", {
                        method: "{{ isset($user) ? 'POST' : 'POST' }}",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('input[name=_token]').value,
                        },
                        body: formData
                    }
                );

                if (!response.ok) {
                    throw new Error(`Server Error: ${response.status} ${response.statusText}`);
                }

                const data = await response.json();

                if (data.success) {
                    toastr.success(data.message || "User saved successfully!");
                    if (!"{{ isset($user) }}") form.reset();
                } else if (data.errors) {
                    for (let field in data.errors) {
                        let input = form.querySelector(`[name="${field}"]`);
                        if (input) input.nextElementSibling.textContent = data.errors[field][0];
                    }
                    toastr.warning("Please fix the highlighted errors.");
                } else {
                    toastr.error(data.message || "Unexpected error occurred.");
                }

            } catch (error) {
                console.error("Error:", error);
                toastr.error(error.message || "Something went wrong. Please try again.");
            } finally {
                // ✅ Fix: Re-enable button and hide spinner
                document.querySelector(".submit-form").classList.remove("disabled");
                document.querySelector(".isloading").classList.add("d-none");
            }
        });
    </script>
@endpush
