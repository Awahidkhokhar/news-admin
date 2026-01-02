        @extends('admin.layouts.master')
        @section('title', 'Medium News')

        @section('content')
            <div class="container-fluid px-0 mt-3" dir="{{ $direction }}">
                <div class="bg-white shadow-sm rounded-3 p-4">


                    <h4 class="fw-bold mb-3">{{ __('messages.add_news') }}</h4>

                    {{--  News Form --}}
                    <form id="newsForm" enctype="multipart/form-data" method="POST">
                        @csrf
                        <div class="row g-3">
                            {{-- Medium --}}
                            <div class="d-flex justify-content-between mb-3">
                                <button type="submit"
                                    class="btn btn-primary submit-form px-4 d-flex align-items-center gap-2">
                                    <div class="spinner-border isloading d-none" role="status"
                                        style="width: 1.5rem; height: 1.5rem;">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    {{ __('messages.save_news') }}
                                </button>
                                <select id="mediumSelect" name="medium_id" class="form-select w-auto">
                                    <option value="">Select Language</option>
                                    @foreach ($mediums as $medium)
                                        <option value="{{ $medium->id }}" data-code="{{ $medium->code }}"
                                            {{ app()->getLocale() == $medium->code ? 'selected' : '' }}>
                                            {{ $medium->name }}
                                        </option>
                                    @endforeach
                                </select>



                            </div>

                            @php
                                $lang = app()->getLocale();
                            @endphp
                            {{-- Category --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold">{{ __('messages.select_category') }}</label>
                                <select id="categorySelect" name="category_id" class="form-select" required>
                                    <option value="">
                                        @if ($lang == 'ur')
                                            زمرہ منتخب کریں
                                        @elseif($lang == 'sd')
                                            ڪيٽيگري چونڊيو
                                        @else
                                            Select Category
                                        @endif
                                    </option>

                                    @foreach ($categories as $category)
                                        @php
                                            // Choose correct title based on selected language
                                            $title = $category->english_title;
                                            if ($lang == 'ur') {
                                                $title = $category->urdu_title;
                                            } elseif ($lang == 'sd') {
                                                $title = $category->sindhi_title;
                                            }
                                        @endphp

                                        <option value="{{ $category->id }}">{{ $title }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" data-error-for="category_id"></div>
                            </div>

                            {{-- City --}}
                            <!-- <div class="col-md-6">
                                                                                                                                                                                                                                                                                                            <label class="form-label fw-bold">{{ __('messages.select_city') }}</label>
                                                                                                                                                                                                                                                                                                            <select class="form-select" name="city" required>
                                                                                                                                                                                                                                                                                                                <option value="">{{ __('messages.select_city') }}</option>
                                                                                                                                                                                                                                                                                                                <option value="Hyderabad">Hyderabad</option>
                                                                                                                                                                                                                                                                                                                <option value="Karachi">Karachi</option>
                                                                                                                                                                                                                                                                                                                <option value="Larkana">Larkana</option>
                                                                                                                                                                                                                                                                                                                <option value="Sukkur">Sukkur</option>
                                                                                                                                                                                                                                                                                                            </select>
                                                                                                                                                                                                                                                                                                        </div> -->

                            {{-- Title --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold">{{ __('messages.news_title') }}</label>
                                <input type="text" name="title" class="form-control"
                                    placeholder="{{ __('messages.news_title') }}">
                                <div class="invalid-feedback" data-error-for="title"></div>
                            </div>
                            <!-- Image Upload -->
                            <div class="col-md-12">
                                <label class="form-label fw-bold">{{ __('messages.upload_image') }}</label>
                                <div class="upload-box mb-2" id="backgroundDrop">
                                    <div class="upload-inner text-center">
                                        <i class="bi bi-cloud-arrow-up text-info display-5 mb-3"></i>
                                        <p class="mb-2 fw-semibold">Drag & Drop image inside dashed region</p>
                                        <span class="text-muted d-block mb-3">or</span>
                                        <label class="btn btn-info text-white px-4">
                                            Choose Image
                                            <input type="file" hidden name="featured_image" accept="image/*"
                                                id="backgroundInput" class="@error('featured_image') is-invalid @enderror">
                                        </label>
                                        <div class="preview-area mt-3 d-flex flex-wrap gap-3 justify-content-center"></div>

                                    </div>
                                </div>
                                <div data-error-for="featured_image" style="color: #f14a4a;"></div>
                            </div>

                            {{-- Description --}}
                            <div class="col-md-12">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">{{ __('messages.news_description') }}</label>
                                    <div class="quill-editor-full" id="editor"></div>
                                    <div class="invalid-feedback" data-error-for="description"></div>
                                </div>

                            </div>

                            {{-- Meta Info --}}
                            <h5 class="fw-bold">{{ __('messages.meta_info') }}</h5>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">{{ __('messages.meta_title') }}</label>
                                <input type="text" name="meta_title" class="form-control"
                                    placeholder="{{ __('messages.meta_title') }}">
                                <div class="invalid-feedback" data-error-for="meta_title"></div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold mt-2">{{ __('messages.meta_keywords') }}</label>
                                <input type="text" name="meta_keywords" class="form-control"
                                    placeholder="{{ __('messages.meta_keywords') }}">
                                <div class="invalid-feedback" data-error-for="meta_keywords"></div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold mt-2">{{ __('messages.meta_description') }}</label>
                                <textarea name="meta_description" rows="3" class="form-control"
                                    placeholder="{{ __('messages.meta_description') }}"></textarea>
                                <div class="invalid-feedback" data-error-for="meta_description"></div>
                            </div>

                            <div class="d-flex justify-content-between ">
                                <div> <input type="checkbox" data-toggle="toggle" data-onlabel="Active"
                                        data-offlabel="Deactive"></div>

                                <div>
                                    <button type="submit" class="btn btn-primary px-4">
                                        {{ __('messages.save_news') }}
                                    </button>

                                </div>
                            </div>

                        </div>


                    </form>
                </div>
            </div>
        @endsection



        @push('styles')
            <link href="{{ asset('assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
            <link href="{{ asset('assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
            <link href="{{ asset('assets/css/bootstrap5-toggle.min.css') }}" rel="stylesheet">
            <style>
                .quill-editor-full {
                    min-height: 200px;
                }

                .ql-container {
                    min-height: 200px !important;
                }


                .upload-box {
                    border: 2px dashed #00bcd4;
                    border-radius: 8px;
                    background-color: #f8f9fa;
                    padding: 40px 20px;
                    transition: all 0.3s ease;
                }

                .upload-box:hover {
                    background-color: #eefbff;
                    border-color: #17a2b8;
                }

                .preview-area img {
                    width: 120px;
                    height: 120px;
                    object-fit: cover;
                    border-radius: 10px;
                    border: 2px solid #dee2e6;
                }

                .upload-box.dragover {
                    background-color: #e3f2fd;
                    border-color: #0d6efd;
                }
            </style>
        @endpush

        @push('scripts')
            <script src="{{ asset('assets/js/bootstrap5-toggle.ecmas.min.js') }}"></script>

            <script src="{{ asset('assets/vendor/quill/quill.min.js') }}"></script>
            <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
            <script src="{{ asset('assets/js/main.js') }}"></script>

            <script>
                document.getElementById('mediumSelect').addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    const code = selectedOption.getAttribute('data-code');
                    if (code) {
                        window.location = '?lang=' + code;
                    }
                });
            </script>

            <script>
                document.addEventListener("DOMContentLoaded", function() {

                    // ✅ Initialize Quill Editor
                    const quill = new Quill("#editor", {
                        theme: "snow",
                        modules: {
                            toolbar: [
                                [{
                                    font: []
                                }, {
                                    size: []
                                }],
                                ["bold", "italic", "underline", "strike"],
                                [{
                                    color: []
                                }, {
                                    background: []
                                }],
                                [{
                                    script: "super"
                                }, {
                                    script: "sub"
                                }],
                                [{
                                    list: "ordered"
                                }, {
                                    list: "bullet"
                                }, {
                                    indent: "-1"
                                }, {
                                    indent: "+1"
                                }],
                                [{
                                    direction: "rtl"
                                }, {
                                    align: []
                                }],
                                ["link", "image", "video"],
                                ["clean"]
                            ]
                        }
                    });



                    const fileInput = document.getElementById("backgroundInput");
                    const dropZone = document.getElementById("backgroundDrop");
                    const previewArea = document.querySelector(".preview-area");

                    // ✅ Show Image Preview
                    function showPreview(files) {
                        previewArea.innerHTML = ""; // Clear previous previews
                        Array.from(files).forEach(file => {
                            if (!file.type.startsWith("image/")) return;
                            const reader = new FileReader();
                            reader.onload = e => {
                                const img = document.createElement("img");
                                img.src = e.target.result;
                                previewArea.appendChild(img);
                            };
                            reader.readAsDataURL(file);
                        });
                    }

                    // ✅ When user selects via input
                    fileInput.addEventListener("change", e => {
                        showPreview(e.target.files);
                    });

                    // ✅ Drag and Drop
                    dropZone.addEventListener("dragover", e => {
                        e.preventDefault();
                        dropZone.classList.add("dragover");
                    });

                    dropZone.addEventListener("dragleave", e => {
                        e.preventDefault();
                        dropZone.classList.remove("dragover");
                    });

                    dropZone.addEventListener("drop", e => {
                        e.preventDefault();
                        dropZone.classList.remove("dragover");

                        const files = e.dataTransfer.files;
                        fileInput.files = files; // assign to input
                        showPreview(files);
                    });

                    const form = document.getElementById("newsForm");
                    // ✅ Form Submit
                    form.addEventListener("submit", async function(e) {
                        e.preventDefault();
                        document.querySelector(".isloading").classList.remove("d-none");
                        document.querySelector(".submit-form").classList.add("disabled");
                        // Clear previous errors
                        form.querySelectorAll(".is-invalid").forEach(el => el.classList.remove("is-invalid"));
                        form.querySelectorAll(".invalid-feedback").forEach(el => el.textContent = "");

                        const description = JSON.stringify(quill.getContents()); // Save editor HTML

                        const formData = new FormData(form);

                        formData.append("description", description);


                        try {
                            const response = await fetch('{{ route('news.store') }}', {
                                method: "POST",
                                headers: {
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                                },
                                body: formData
                            });

                            const data = await response.json();

                            // Handle validation errors (422) and other server errors
                            if (!response.ok) {
                                if (response.status === 422) {
                                    const errors = data.errors;
                                    for (const fieldName in errors) {
                                        const field = form.querySelector(`[name="${fieldName}"]`);
                                        const errorDiv = form.querySelector(`[data-error-for="${fieldName}"]`);
                                        if (field) field.classList.add("is-invalid");
                                        if (errorDiv) errorDiv.textContent = errors[fieldName][0];
                                    }
                                    document.querySelector(".isloading").classList.add("d-none");
                                    document.querySelector(".submit-form").classList.remove("disabled");
                                    return;
                                }

                                // Other server errors
                                toastr.error(data.message || "Server error occurred");
                                document.querySelector(".isloading").classList.add("d-none");
                                document.querySelector(".submit-form").classList.remove("disabled");
                                return;
                            }

                            document.querySelector(".submit-form").classList.remove("disabled");

                            document.querySelector(".isloading").classList.add("d-none");

                            toastr.success(data.message || "News added successfully!");

                            form.reset();
                            quill.setContents([]);
                            previewArea.innerHTML = "";

                        } catch (error) {
                            console.error("Network error:", error);
                            alert("Network error: " + error.message);
                        }
                    });
                });
            </script>
        @endpush
