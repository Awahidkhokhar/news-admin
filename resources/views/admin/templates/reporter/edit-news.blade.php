  @extends('admin.layouts.admin-master')
  @section('title', 'Edit News')

  @section('content')
      <div class="container-fluid px-0 mt-3">
          <div class="bg-white shadow-sm rounded-3 p-4">

              <h4 class="fw-bold mb-3">{{ __('messages.edit-news') }}</h4>

              {{--  News Form --}}
              <form id="newsForm" enctype="multipart/form-data" method="POST">
                  @csrf
                  <div class="row g-3">

                      <div class="d-flex justify-content-end mb-3">
                          <button type="submit" class="btn btn-primary submit-form px-4 d-flex align-items-center gap-2">
                              <div class="spinner-border isloading d-none" role="status"
                                  style="width: 1.5rem; height: 1.5rem;">
                                  <span class="visually-hidden">Loading...</span>
                              </div>
                              {{ __('messages.save_news') }}
                          </button>

                      </div>

                      {{-- Category --}}
                      <div class="col-md-12">
                          <label class="form-label fw-bold">{{ __('messages.select_category') }}</label>
                          <select class="form-select @error('category_id') is-invalid @enderror" name="category_id">
                              <option value="">{{ __('messages.select_category') }}</option>
                              @foreach ($categories as $category)
                                  <option value="{{ $category->id }}"
                                      {{ old('category_id', $news->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                      {{ $category->english_title }}</option>
                              @endforeach
                          </select>
                          <div class="invalid-feedback" data-error-for="category_id"></div>
                      </div>


                      {{-- Title --}}
                      <div class="col-md-12">
                          <label class="form-label fw-bold">{{ __('messages.news_title') }}</label>
                          <input type="text" name="title" class="form-control"
                              placeholder="{{ __('messages.news_title') }}" value="{{ old('title', $news->title ?? '') }}">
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
                                  <div class="preview-area mt-3 d-flex flex-wrap gap-3 justify-content-center">
                                      @if (!empty($news->featured_image))
                                          <img src="{{ asset('uploads/news/' . $news->featured_image) }}" alt="preview">
                                      @endif
                                  </div>

                              </div>
                          </div>
                          <div data-error-for="featured_image" style="color: #f14a4a;"></div>
                      </div>

                      {{-- Description --}}
                      <div class="col-md-12">
                          <div class="col-md-12">
                              <label class="form-label fw-bold">{{ __('messages.news_description') }}</label>
                              <div class="quill-editor-full" id="editor"></div>
                              {{-- Hidden input to support server-side fallback if needed --}}
                              <input type="hidden" name="description">
                              <div class="invalid-feedback" data-error-for="description"></div>
                          </div>

                      </div>

                      {{-- Meta Info --}}
                      <h5 class="fw-bold">{{ __('messages.meta_info') }}</h5>

                      <div class="col-md-12">
                          <label class="form-label fw-bold">{{ __('messages.meta_title') }}</label>
                          <input type="text" name="meta_title" class="form-control"
                              placeholder="{{ __('messages.meta_title') }}"
                              value="{{ old('meta_title', $news->meta_title ?? '') }}">
                          <div class="invalid-feedback" data-error-for="meta_title"></div>
                      </div>

                      <div class="col-md-12">
                          <label class="form-label fw-bold mt-2">{{ __('messages.meta_keywords') }}</label>
                          <input type="text" name="meta_keywords" class="form-control"
                              placeholder="{{ __('messages.meta_keywords') }}"
                              value="{{ old('meta_keywords', $news->meta_keywords ?? '') }}">
                          <div class="invalid-feedback" data-error-for="meta_keywords"></div>
                      </div>

                      <div class="col-md-12">
                          <label class="form-label fw-bold mt-2">{{ __('messages.meta_description') }}</label>
                          <textarea name="meta_description" rows="3" class="form-control"
                              placeholder="{{ __('messages.meta_description') }}">{{ old('meta_description', $news->meta_description ?? '') }}</textarea>
                          <div class="invalid-feedback" data-error-for="meta_description"></div>
                      </div>

                      <div class="col-12 mt-4 text-end ">
                          <button type="submit" class="btn btn-primary submit-form px-4  gap-2">
                              <div class="spinner-border isloading d-none" role="status"
                                  style="width: 1.5rem; height: 1.5rem;">
                                  <span class="visually-hidden">Loading...</span>
                              </div>
                              {{ __('messages.save_news') }}
                          </button>

                      </div>
                  </div>
              </form>
          </div>
      </div>
  @endsection



  @push('styles')
      <link href="{{ asset('assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
      <link href="{{ asset('assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">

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
      <script src="{{ asset('assets/vendor/quill/quill.min.js') }}"></script>
      <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
      <script src="{{ asset('assets/js/main.js') }}"></script>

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

              // If editing an existing article, load its description into Quill.
              @if (!empty($news->description))
                  try {
                      // If stored as Delta JSON, output raw JSON so JS can consume it
                      const _existingDelta = {!! $news->description !!};
                      if (_existingDelta) {
                          quill.setContents(_existingDelta);
                      }
                  } catch (e) {
                      // If description is stored as HTML/string, fall back to setting innerHTML
                      try {
                          quill.root.innerHTML = {!! json_encode($news->description) !!};
                      } catch (e2) {
                          console.warn('Failed to load existing description into editor', e2);
                      }
                  }
              @endif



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

              form.addEventListener("submit", async function(e) {
                  e.preventDefault();

                  document.querySelectorAll(".isloading").forEach(el => el.classList.remove("d-none"));
                  document.querySelectorAll(".submit-form").forEach(btn => btn.classList.add("disabled"));

                  form.querySelectorAll(".is-invalid").forEach(el => el.classList.remove("is-invalid"));
                  form.querySelectorAll(".invalid-feedback").forEach(el => el.textContent = "");

                  const description = JSON.stringify(quill.getContents());
                  const formData = new FormData(form);
                  formData.append("description", description);

                  try {
                      const response = await fetch(
                          '{{ route('reporter.news.update', $news->id ?? 0) }}', {
                              method: "POST",
                              headers: {
                                  "X-CSRF-TOKEN": "{{ csrf_token() }}"
                              },
                              body: formData
                          });

                      const data = await response.json();

                      if (data.success === false && data.errors) {
                          for (const [field, messages] of Object.entries(data.errors)) {
                              const input = form.querySelector(`[name="${field}"]`);
                              const errorDiv = form.querySelector(`[data-error-for="${field}"]`);
                              if (input) input.classList.add("is-invalid");
                              if (errorDiv) errorDiv.textContent = messages.join(", ");
                          }
                          return;
                      }

                      document.querySelectorAll(".isloading").forEach(el => el.classList.add("d-none"));
                      document.querySelectorAll(".submit-form").forEach(btn => btn.classList.remove(
                          "disabled"));
                      toastr.success(data.message || "News updated successfully!");
                      form.reset();
                      quill.setContents([]);
                      previewArea.innerHTML = "";
                  } catch (error) {
                      console.error("Error:", error);
                      toastr.error("Something went wrong. Please try again!");
                  }
              });
          });
      </script>
  @endpush
