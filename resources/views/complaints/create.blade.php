<x-app-layout>
    <div class="container-fluid px-0">
        {{-- Header --}}
        <div class="d-flex align-items-center justify-content-between mb-4 gap-3 flex-wrap">
            <div>
                <a href="{{ route('complaints.index') }}" class="btn btn-outline-secondary btn-sm mb-2" aria-label="Back">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
                <h4 class="fw-800 mb-0" style="color: var(--text-primary);">Submit New Complaint</h4>
                <p class="mb-0 mt-1" style="color: var(--text-muted); font-size:.85rem;">
                    Please provide detailed information about the problem.
                </p>
            </div>
        </div>

        <div class="content-card" style="max-width: 800px; margin: 0 auto;">
            <div class="content-card-header text-center" style="background: var(--bg-main);">
                <h5 class="content-card-title fw-bold mb-0">Complaint Details</h5>
            </div>
            <div class="content-card-body" style="padding: 2.5rem;">
                <form method="POST" action="{{ route('complaints.store') }}" enctype="multipart/form-data" id="complaintForm">
                    @csrf

                    <div class="row g-4 mb-4">
                        <!-- Category -->
                        <div class="col-md-6">
                            <label for="category_id" class="form-label fw-bold" style="font-size:.85rem;">Category *</label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="" disabled selected>Select a category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <!-- Priority -->
                        <div class="col-md-6">
                            <label for="priority" class="form-label fw-bold" style="font-size:.85rem;">Priority *</label>
                            <select name="priority" id="priority" class="form-select" required>
                                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low — Not urgent</option>
                                <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>Medium — Normal priority</option>
                                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High — Urgent attention needed</option>
                            </select>
                            @error('priority')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <!-- Location -->
                        <div class="col-md-12">
                            <label for="location" class="form-label fw-bold" style="font-size:.85rem;">Location</label>
                            <input type="text" name="location" id="location" value="{{ old('location', Auth::user()->room) }}" class="form-control" placeholder="e.g., Block A, Room 101">
                            @error('location')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <!-- Title -->
                        <div class="col-md-12">
                            <label for="title" class="form-label fw-bold" style="font-size:.85rem;">Title *</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" class="form-control" placeholder="Brief description of the issue" required>
                            @error('title')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <!-- Description -->
                        <div class="col-md-12">
                            <label for="description" class="form-label fw-bold" style="font-size:.85rem;">Description *</label>
                            <textarea name="description" id="description" rows="4" class="form-control" placeholder="Please provide detailed information about the problem..." required>{{ old('description') }}</textarea>
                            @error('description')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <!-- Image -->
                        <div class="col-md-12">
                            <label for="image" class="form-label fw-bold" style="font-size:.85rem;">Photo (Optional)</label>
                            <div class="upload-area p-5 text-center rounded-3" id="uploadArea" style="border: 2px dashed #cbd5e1; cursor: pointer; transition: all 0.2s; background: white;">
                                <div id="uploadPlaceholder">
                                    <i class="bi bi-cloud-arrow-up fs-1" style="color: #94a3b8;"></i>
                                    <div class="small text-muted mt-2">Click or drag photo here</div>
                                    <div class="text-muted" style="font-size: 11px;">JPG, PNG — Max 10MB</div>
                                </div>
                                <div id="uploadPreview" style="display: none;">
                                    <img id="previewImg" src="" alt="Photo preview" class="img-fluid rounded" style="max-height: 200px;">
                                    <div class="small text-success mt-2 fw-500"><i class="bi bi-check-circle me-1"></i>Photo attached</div>
                                </div>
                                <input type="file" name="image" id="image" accept="image/*" class="d-none">
                            </div>
                            @error('image')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="text-center mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary px-5 py-2 fw-bold" style="border-radius: var(--radius-md);" id="submitBtn">
                            Submit Complaint
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .upload-area:hover {
            border-color: #818cf8 !important;
            background: #fafafe !important;
        }
        .upload-area.dragover {
            border-color: #4f46e5 !important;
            background: #eef2ff !important;
        }
        .upload-area.has-file {
            border-color: #22c55e !important;
            border-style: solid !important;
            background: #f0fdf4 !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const uploadArea = document.getElementById('uploadArea');
            const fileInput = document.getElementById('image');
            const uploadPlaceholder = document.getElementById('uploadPlaceholder');
            const uploadPreview = document.getElementById('uploadPreview');
            const previewImg = document.getElementById('previewImg');
            const submitBtn = document.getElementById('submitBtn');

            uploadArea.addEventListener('click', () => fileInput.click());

            uploadArea.addEventListener('dragover', (e) => { e.preventDefault(); uploadArea.classList.add('dragover'); });
            uploadArea.addEventListener('dragleave', () => uploadArea.classList.remove('dragover'));
            uploadArea.addEventListener('drop', (e) => {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
                if (e.dataTransfer.files.length) {
                    fileInput.files = e.dataTransfer.files;
                    showPreview(e.dataTransfer.files[0]);
                }
            });

            fileInput.addEventListener('change', function () {
                if (this.files.length) showPreview(this.files[0]);
            });

            function showPreview(file) {
                if (!file.type.match('image.*')) return;
                const reader = new FileReader();
                reader.onload = (e) => {
                    previewImg.src = e.target.result;
                    previewImg.style.display = '';
                    uploadPlaceholder.style.display = 'none';
                    uploadPreview.style.display = 'block';
                    uploadArea.classList.add('has-file');
                };
                reader.readAsDataURL(file);
            }

            document.getElementById('complaintForm').addEventListener('submit', function () {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Submitting...';
            });
        });
    </script>
</x-app-layout>