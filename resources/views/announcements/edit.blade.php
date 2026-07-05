<x-app-layout>
    <div class="container-fluid px-0">
        {{-- Header --}}
        <div class="d-flex align-items-center justify-content-between mb-4 gap-3 flex-wrap">
            <div>
                <a href="{{ route('news') }}" class="btn btn-outline-secondary btn-sm mb-2">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
                <h4 class="fw-800 mb-0" style="color: var(--text-primary);">Edit Announcement</h4>
                <p class="mb-0 mt-1" style="color: var(--text-muted); font-size:.85rem;">
                    Update the title, description, link, or poster images.
                </p>
            </div>
        </div>

        <div class="content-card" style="max-width: 800px; margin: 0 auto;">
            <div class="content-card-header text-center" style="background: var(--bg-main);">
                <h5 class="content-card-title fw-bold mb-0">Announcement Details</h5>
            </div>
            <div class="content-card-body" style="padding: 2.5rem;">
                <form method="POST" action="{{ route('announcements.update', $announcement) }}" enctype="multipart/form-data" id="editAnnouncementForm">
                    @csrf

                    <div class="row g-4 mb-4">
                        {{-- Title --}}
                        <div class="col-md-12">
                            <label for="title" class="form-label fw-bold" style="font-size:.85rem;">Title *</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $announcement->title) }}"
                                class="form-control" required>
                            @error('title')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        {{-- Description --}}
                        <div class="col-md-12">
                            <label for="description" class="form-label fw-bold" style="font-size:.85rem;">Description
                                <span class="fw-normal text-muted">(Optional)</span>
                            </label>
                            <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $announcement->description) }}</textarea>
                            @error('description')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        {{-- Link --}}
                        <div class="col-md-12">
                            <label for="link" class="form-label fw-bold" style="font-size:.85rem;">
                                <i class="bi bi-link-45deg me-1 text-primary"></i>Attachment Link
                                <span class="fw-normal text-muted">(Optional)</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:var(--bg-card); border-color:#dee2e6;">
                                    <i class="bi bi-globe2 text-muted"></i>
                                </span>
                                <input type="url" name="link" id="link" value="{{ old('link', $announcement->link) }}"
                                    class="form-control"
                                    placeholder="https://example.com/announcement-details">
                            </div>
                            <div class="small text-muted mt-1">
                                <i class="bi bi-info-circle me-1"></i>Students will see a clickable button to open this link (e.g. Google Form, article, or registration page).
                            </div>
                            @error('link')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    {{-- Image Upload --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Poster / Images</label>
                        <div class="small text-muted mb-3">
                            <i class="bi bi-images me-1"></i>Up to <strong>4 images</strong>. Leave blank to keep the current image(s). JPG, PNG, WEBP — Max 5MB each.
                        </div>

                        <div class="row g-3">
                            {{-- Slot 1 --}}
                            <div class="col-md-6">
                                <div class="upload-slot-label mb-1 small fw-bold">
                                    <i class="bi bi-1-circle-fill text-primary me-1"></i>Image 1
                                </div>
                                @if($announcement->image_path)
                                    <div class="mb-2 text-center">
                                        <img src="{{ asset('storage/' . $announcement->image_path) }}"
                                            class="img-fluid rounded shadow-sm" style="max-height: 120px; object-fit:cover;">
                                        <div class="small text-muted mt-1">Current Image 1</div>
                                    </div>
                                @endif
                                <div class="upload-area p-4 text-center rounded-3" id="uploadArea1"
                                    style="border: 2px dashed #cbd5e1; cursor: pointer; transition: all 0.2s; background: white; min-height: 120px; display:flex; flex-direction:column; align-items:center; justify-content:center;">
                                    <div id="uploadPlaceholder1">
                                        <i class="bi bi-cloud-arrow-up fs-3" style="color: #94a3b8;"></i>
                                        <div class="small text-muted mt-1">Click or drag to replace</div>
                                    </div>
                                    <div id="uploadPreview1" style="display: none; width:100%;">
                                        <img id="previewImg1" src="" alt="Preview 1" class="img-fluid rounded" style="max-height: 100px; object-fit:cover;">
                                        <div class="small text-success mt-1 fw-500"><i class="bi bi-check-circle me-1"></i>New image selected</div>
                                    </div>
                                    <input type="file" name="image" id="image1" accept="image/jpeg,image/png,image/webp" class="d-none">
                                </div>
                                @error('image')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                            </div>

                            {{-- Slot 2 --}}
                            <div class="col-md-6">
                                <div class="upload-slot-label mb-1 small fw-bold d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-2-circle text-secondary me-1"></i>Image 2 <span class="fw-normal text-muted">(Optional)</span></span>
                                    @if($announcement->image_path_2)
                                        <label class="form-check-label small text-danger ms-2" style="cursor:pointer;">
                                            <input type="checkbox" name="remove_image_2" value="1" class="form-check-input me-1" id="removeImg2">
                                            Remove
                                        </label>
                                    @endif
                                </div>
                                @if($announcement->image_path_2)
                                    <div class="mb-2 text-center" id="currentImg2Wrapper">
                                        <img src="{{ asset('storage/' . $announcement->image_path_2) }}"
                                            class="img-fluid rounded shadow-sm" style="max-height: 120px; object-fit:cover;">
                                        <div class="small text-muted mt-1">Current Image 2</div>
                                    </div>
                                @endif
                                <div class="upload-area p-4 text-center rounded-3" id="uploadArea2"
                                    style="border: 2px dashed #cbd5e1; cursor: pointer; transition: all 0.2s; background: white; min-height: 120px; display:flex; flex-direction:column; align-items:center; justify-content:center;">
                                    <div id="uploadPlaceholder2">
                                        <i class="bi bi-cloud-arrow-up fs-3" style="color: #94a3b8;"></i>
                                        <div class="small text-muted mt-1">Click or drag to {{ $announcement->image_path_2 ? 'replace' : 'add' }}</div>
                                    </div>
                                    <div id="uploadPreview2" style="display: none; width:100%;">
                                        <img id="previewImg2" src="" alt="Preview 2" class="img-fluid rounded" style="max-height: 100px; object-fit:cover;">
                                        <div class="small text-success mt-1 fw-500"><i class="bi bi-check-circle me-1"></i>New image selected</div>
                                    </div>
                                    <input type="file" name="image_2" id="image2" accept="image/jpeg,image/png,image/webp" class="d-none">
                                </div>
                                @error('image_2')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                            </div>

                            {{-- Slot 3 --}}
                            <div class="col-md-6">
                                <div class="upload-slot-label mb-1 small fw-bold d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-3-circle text-secondary me-1"></i>Image 3 <span class="fw-normal text-muted">(Optional)</span></span>
                                    @if($announcement->image_path_3)
                                        <label class="form-check-label small text-danger ms-2" style="cursor:pointer;">
                                            <input type="checkbox" name="remove_image_3" value="1" class="form-check-input me-1" id="removeImg3">
                                            Remove
                                        </label>
                                    @endif
                                </div>
                                @if($announcement->image_path_3)
                                    <div class="mb-2 text-center" id="currentImg3Wrapper">
                                        <img src="{{ asset('storage/' . $announcement->image_path_3) }}"
                                            class="img-fluid rounded shadow-sm" style="max-height: 120px; object-fit:cover;">
                                        <div class="small text-muted mt-1">Current Image 3</div>
                                    </div>
                                @endif
                                <div class="upload-area p-4 text-center rounded-3" id="uploadArea3"
                                    style="border: 2px dashed #cbd5e1; cursor: pointer; transition: all 0.2s; background: white; min-height: 120px; display:flex; flex-direction:column; align-items:center; justify-content:center;">
                                    <div id="uploadPlaceholder3">
                                        <i class="bi bi-cloud-arrow-up fs-3" style="color: #94a3b8;"></i>
                                        <div class="small text-muted mt-1">Click or drag to {{ $announcement->image_path_3 ? 'replace' : 'add' }}</div>
                                    </div>
                                    <div id="uploadPreview3" style="display: none; width:100%;">
                                        <img id="previewImg3" src="" alt="Preview 3" class="img-fluid rounded" style="max-height: 100px; object-fit:cover;">
                                        <div class="small text-success mt-1 fw-500"><i class="bi bi-check-circle me-1"></i>New image selected</div>
                                    </div>
                                    <input type="file" name="image_3" id="image3" accept="image/jpeg,image/png,image/webp" class="d-none">
                                </div>
                                @error('image_3')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                            </div>

                            {{-- Slot 4 --}}
                            <div class="col-md-6">
                                <div class="upload-slot-label mb-1 small fw-bold d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-4-circle text-secondary me-1"></i>Image 4 <span class="fw-normal text-muted">(Optional)</span></span>
                                    @if($announcement->image_path_4)
                                        <label class="form-check-label small text-danger ms-2" style="cursor:pointer;">
                                            <input type="checkbox" name="remove_image_4" value="1" class="form-check-input me-1" id="removeImg4">
                                            Remove
                                        </label>
                                    @endif
                                </div>
                                @if($announcement->image_path_4)
                                    <div class="mb-2 text-center" id="currentImg4Wrapper">
                                        <img src="{{ asset('storage/' . $announcement->image_path_4) }}"
                                            class="img-fluid rounded shadow-sm" style="max-height: 120px; object-fit:cover;">
                                        <div class="small text-muted mt-1">Current Image 4</div>
                                    </div>
                                @endif
                                <div class="upload-area p-4 text-center rounded-3" id="uploadArea4"
                                    style="border: 2px dashed #cbd5e1; cursor: pointer; transition: all 0.2s; background: white; min-height: 120px; display:flex; flex-direction:column; align-items:center; justify-content:center;">
                                    <div id="uploadPlaceholder4">
                                        <i class="bi bi-cloud-arrow-up fs-3" style="color: #94a3b8;"></i>
                                        <div class="small text-muted mt-1">Click or drag to {{ $announcement->image_path_4 ? 'replace' : 'add' }}</div>
                                    </div>
                                    <div id="uploadPreview4" style="display: none; width:100%;">
                                        <img id="previewImg4" src="" alt="Preview 4" class="img-fluid rounded" style="max-height: 100px; object-fit:cover;">
                                        <div class="small text-success mt-1 fw-500"><i class="bi bi-check-circle me-1"></i>New image selected</div>
                                    </div>
                                    <input type="file" name="image_4" id="image4" accept="image/jpeg,image/png,image/webp" class="d-none">
                                </div>
                                @error('image_4')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-warning px-5 py-2 fw-bold" style="border-radius: var(--radius-md);" id="submitBtn">
                            <i class="bi bi-pencil-square me-1"></i>Update Announcement
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .upload-area:hover { border-color: #818cf8 !important; background: #fafafe !important; }
        .upload-area.has-file { border-color: #22c55e !important; border-style: solid !important; background: #f0fdf4 !important; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function initSlot(areaId, inputId, placeholderId, previewId, previewImgId) {
                const area        = document.getElementById(areaId);
                const input       = document.getElementById(inputId);
                const placeholder = document.getElementById(placeholderId);
                const preview     = document.getElementById(previewId);
                const previewImg  = document.getElementById(previewImgId);

                area.addEventListener('click', () => input.click());
                area.addEventListener('dragover',  (e) => { e.preventDefault(); area.classList.add('dragover'); });
                area.addEventListener('dragleave', ()  => area.classList.remove('dragover'));
                area.addEventListener('drop', (e) => {
                    e.preventDefault();
                    area.classList.remove('dragover');
                    if (e.dataTransfer.files.length) {
                        const dt = new DataTransfer();
                        dt.items.add(e.dataTransfer.files[0]);
                        input.files = dt.files;
                        showPreview(e.dataTransfer.files[0]);
                    }
                });
                input.addEventListener('change', function () {
                    if (this.files.length) showPreview(this.files[0]);
                });

                function showPreview(file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        previewImg.src = e.target.result;
                        placeholder.style.display = 'none';
                        preview.style.display = 'block';
                        area.classList.add('has-file');
                    };
                    reader.readAsDataURL(file);
                }
            }

            initSlot('uploadArea1', 'image1', 'uploadPlaceholder1', 'uploadPreview1', 'previewImg1');
            initSlot('uploadArea2', 'image2', 'uploadPlaceholder2', 'uploadPreview2', 'previewImg2');
            initSlot('uploadArea3', 'image3', 'uploadPlaceholder3', 'uploadPreview3', 'previewImg3');
            initSlot('uploadArea4', 'image4', 'uploadPlaceholder4', 'uploadPreview4', 'previewImg4');

            // Toggle current image 2 preview when "Remove" is checked
            const removeImg2 = document.getElementById('removeImg2');
            const currentImg2Wrapper = document.getElementById('currentImg2Wrapper');
            if (removeImg2 && currentImg2Wrapper) {
                removeImg2.addEventListener('change', function () {
                    currentImg2Wrapper.style.opacity = this.checked ? '0.3' : '1';
                });
            }

            // Toggle current image 3 preview when "Remove" is checked
            const removeImg3 = document.getElementById('removeImg3');
            const currentImg3Wrapper = document.getElementById('currentImg3Wrapper');
            if (removeImg3 && currentImg3Wrapper) {
                removeImg3.addEventListener('change', function () {
                    currentImg3Wrapper.style.opacity = this.checked ? '0.3' : '1';
                });
            }

            // Toggle current image 4 preview when "Remove" is checked
            const removeImg4 = document.getElementById('removeImg4');
            const currentImg4Wrapper = document.getElementById('currentImg4Wrapper');
            if (removeImg4 && currentImg4Wrapper) {
                removeImg4.addEventListener('change', function () {
                    currentImg4Wrapper.style.opacity = this.checked ? '0.3' : '1';
                });
            }

            document.getElementById('editAnnouncementForm').addEventListener('submit', function () {
                const btn = document.getElementById('submitBtn');
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Saving...';
            });
        });
    </script>
</x-app-layout>
