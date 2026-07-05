<x-app-layout>
    <div class="container-fluid px-0">
        {{-- Header --}}
        <div class="d-flex align-items-center justify-content-between mb-4 gap-3 flex-wrap">
            <div>
                <h4 class="fw-800 mb-0" style="color: var(--text-primary);">Registered Vehicles</h4>
                <p class="mb-0 mt-1" style="color: var(--text-muted); font-size:.85rem;">
                    Manage your registered vehicles in the hostel.
                </p>
            </div>
        </div>

        {{-- Alerts --}}
        @if(session('success'))
            <div class="d-flex align-items-center gap-2 mb-3 px-3 py-2 rounded-3"
                style="background:#d1fae5; color:#065f46; border-left:4px solid #22c55e;">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="d-flex align-items-center gap-2 mb-3 px-3 py-2 rounded-3"
                style="background:#fee2e2; color:#991b1b; border-left:4px solid #ef4444;">
                <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
            </div>
        @endif

        {{-- Registered Vehicles Table --}}
        <div class="content-card mb-5">
            <div class="table-responsive">
                <table class="table align-middle mb-0" style="border-collapse:separate; border-spacing:0;">
                    <thead>
                        <tr style="background: var(--bg-main);">
                            @if(Auth::user()->isAdmin())
                                <th class="ps-4 py-3 fw-700" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">Student</th>
                            @endif
                            <th class="py-3 fw-700" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">Vehicle Type</th>
                            <th class="py-3 fw-700" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">Plate Number</th>
                            <th class="py-3 fw-700" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">Brand</th>
                            <th class="py-3 fw-700" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">Model</th>
                            <th class="py-3 fw-700" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">Color</th>
                            <th class="py-3 fw-700" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">Date Registered</th>
                            <th class="py-3 fw-700 text-center" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">Status</th>
                            @if(Auth::user()->isAdmin())
                                <th class="pe-4 py-3 fw-700 text-center" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vehicles as $vehicle)
                            <tr style="border-bottom:1px solid var(--border); transition:background .15s ease;"
                                onmouseover="this.style.background='var(--bg-main)'" onmouseout="this.style.background=''">
                                @if(Auth::user()->isAdmin())
                                    <td class="ps-4 py-3" style="font-size:.875rem; color:var(--text-secondary);">
                                        {{ $vehicle->user->name }}
                                        <br><small class="text-muted">{{ $vehicle->user->student_id }}</small>
                                    </td>
                                @endif
                                <td class="{{ Auth::user()->isAdmin() ? '' : 'ps-4' }} py-3">
                                    <div class="fw-600" style="color:var(--text-primary); font-size:.9rem;">
                                        {{ $vehicle->vehicle_type }}
                                    </div>
                                </td>
                                <td class="py-3" style="font-size:.875rem; color:var(--text-secondary); font-family: monospace;">{{ $vehicle->plate_number }}</td>
                                <td class="py-3" style="font-size:.875rem; color:var(--text-secondary);">{{ $vehicle->brand }}</td>
                                <td class="py-3" style="font-size:.875rem; color:var(--text-secondary);">{{ $vehicle->model }}</td>
                                <td class="py-3" style="font-size:.875rem; color:var(--text-secondary);">{{ $vehicle->color }}</td>
                                <td class="py-3" style="font-size:.85rem; color:var(--text-muted);">
                                    {{ $vehicle->created_at->format('d M Y') }}
                                </td>
                                <td class="pe-4 py-3 text-center">
                                    @php
                                        $sCls = match ($vehicle->status) {
                                            'approved' => 'status-completed',
                                            'rejected' => 'status-rejected',
                                            default => 'status-pending',
                                        };
                                    @endphp
                                    <span class="status-badge {{ $sCls }}">
                                        {{ ucfirst($vehicle->status) }}
                                    </span>
                                </td>
                                @if(Auth::user()->isAdmin())
                                    <td class="pe-4 py-3 text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            @if($vehicle->document_file)
                                                <a href="{{ asset('storage/' . $vehicle->document_file) }}" target="_blank" class="btn btn-outline-info btn-sm px-2 py-1" title="View Document">
                                                    <i class="bi bi-file-earmark-text"></i>
                                                </a>
                                            @endif
                                            @if($vehicle->receipt_image)
                                                <a href="{{ asset('storage/' . $vehicle->receipt_image) }}" target="_blank" class="btn btn-outline-primary btn-sm px-2 py-1" title="View Receipt">
                                                    <i class="bi bi-receipt"></i>
                                                </a>
                                            @endif
                                            
                                            @if($vehicle->status === 'pending')
                                                <form action="{{ route('vehicles.status', $vehicle) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="status" value="approved">
                                                    <button type="submit" class="btn btn-success btn-sm px-2 py-1" title="Approve">
                                                        <i class="bi bi-check-lg"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('vehicles.status', $vehicle) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="btn btn-danger btn-sm px-2 py-1" title="Reject">
                                                        <i class="bi bi-x-lg"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ Auth::user()->isAdmin() ? 8 : 7 }}">
                                    <div class="empty-state py-5 text-center">
                                        <i class="bi bi-car-front" style="font-size: 2.5rem; color:var(--text-muted); margin-bottom:.5rem;"></i>
                                        <p>No vehicles registered yet.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($vehicles->hasPages())
                <div class="px-4 py-3 border-top" style="border-color:var(--border) !important;">
                    {{ $vehicles->links() }}
                </div>
            @endif
        </div>

        @if(Auth::user()->isStudent())
            {{-- Add New Vehicle Form --}}
            <div class="content-card">
            <div class="content-card-header text-center" style="background: var(--bg-main);">
                <h5 class="content-card-title fw-bold mb-0">Add New Vehicle</h5>
            </div>
            <div class="content-card-body" style="padding: 2rem;">
                <form method="POST" action="{{ route('vehicles.store') }}" enctype="multipart/form-data" id="vehicleForm">
                    @csrf

                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <label for="vehicle_type" class="form-label fw-bold" style="font-size:.85rem;">Vehicle Type:</label>
                            <select name="vehicle_type" id="vehicle_type" class="form-select" required>
                                <option value="" disabled selected>-- Select Type --</option>
                                <option value="Car">Car</option>
                                <option value="Motorcycle">Motorcycle</option>
                                <option value="Others">Others</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label for="plate_number" class="form-label fw-bold" style="font-size:.85rem;">Plate Number:</label>
                            <input type="text" name="plate_number" id="plate_number" class="form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label for="brand" class="form-label fw-bold" style="font-size:.85rem;">Brand:</label>
                            <input type="text" name="brand" id="brand" class="form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label for="model" class="form-label fw-bold" style="font-size:.85rem;">Model:</label>
                            <input type="text" name="model" id="model" class="form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label for="color" class="form-label fw-bold" style="font-size:.85rem;">Color:</label>
                            <input type="text" name="color" id="color" class="form-control" required>
                            <div class="text-danger mt-1" style="font-size: 0.8rem; font-weight: 600;">Each 1 vehicle RM5.00</div>
                        </div>
                    </div>
                    
                    {{-- Documents Upload --}}
                    <div class="mb-4">
                        <label for="document_file" class="form-label fw-bold" style="font-size:.85rem;">Vehicle Documents (Lesen, ID Card & Roadtax):</label>
                        <input type="file" name="document_file" id="document_file" class="form-control" accept="image/jpeg,image/png,application/pdf" required>
                        <div class="text-muted mt-1" style="font-size: 0.8rem;">Please compile into a single PDF or image file (Max 5MB).</div>
                        @error('document_file')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                    </div>

                    <hr class="my-4">

                    <!-- Payment Section -->
                    <div class="mb-4">
                        <div class="text-center mb-3">
                            <h4 class="fw-bold" style="color: #e11d48;">RM 5.00</h4>
                        </div>
                        <div class="form-label fw-bold mb-3">
                            <i class="bi bi-info-circle me-1"></i>How to Pay via JomPay
                        </div>
                        <div class="p-4 rounded-3 mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="mb-3 d-flex align-items-start">
                                <span class="badge rounded-circle bg-primary me-3" style="width: 24px; height: 24px; line-height: 20px;">1</span>
                                <div class="fw-500" style="color: #1e293b;">Open your online banking app and select <strong>JomPay</strong></div>
                            </div>
                            <div class="mb-3 d-flex align-items-start">
                                <span class="badge rounded-circle bg-primary me-3" style="width: 24px; height: 24px; line-height: 20px;">2</span>
                                <div>
                                    <div class="fw-500 mb-2" style="color: #1e293b;">Enter the following details:</div>
                                    <div class="bg-white p-3 rounded border">
                                        <table class="table table-sm table-borderless mb-0">
                                            <tr>
                                                <td class="text-muted fw-500" style="width: 120px;">Biller Code</td>
                                                <td><span class="fw-bold" style="color: #1e40af; font-size: 15px;">88070</span></td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-500">Reference 1</td>
                                                <td>
                                                    <span class="fw-bold" style="color: #dc2626;">{{ Auth::user()->student_id ?? 'Your Student ID' }}</span>
                                                    <span class="text-muted ms-1" style="font-size: 11px;">(No. Kad Pelajar)</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-500">Reference 2</td>
                                                <td><span class="fw-bold" style="color: #dc2626;">Vehicle</span></td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted fw-500">Amount</td>
                                                <td><span class="fw-bold" style="color: #dc2626;">RM 5.00</span></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 d-flex align-items-start">
                                <span class="badge rounded-circle bg-primary me-3" style="width: 24px; height: 24px; line-height: 20px;">3</span>
                                <div class="fw-500" style="color: #1e293b;">Confirm the payment and <strong>save/screenshot</strong> the receipt</div>
                            </div>
                            <div class="d-flex align-items-start">
                                <span class="badge rounded-circle bg-primary me-3" style="width: 24px; height: 24px; line-height: 20px;">4</span>
                                <div class="fw-500" style="color: #1e293b;">Upload the receipt below to complete the process</div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <small class="text-danger fw-bold"><i class="bi bi-exclamation-triangle me-1"></i>Sila pastikan anda mengisi ruang REFERENCE sebagaimana yang telah DITETAPKAN</small>
                        </div>
                    </div>

                    <!-- Receipt Upload -->
                    <div class="mb-4">
                        <label for="receipt_image" class="form-label fw-bold">Upload Receipt *</label>
                        <div class="upload-area p-5 text-center rounded-3" id="uploadArea"
                            style="border: 2px dashed #cbd5e1; cursor: pointer; transition: all 0.2s; background: white;">
                            <div id="uploadPlaceholder">
                                <i class="bi bi-cloud-arrow-up fs-1" style="color: #94a3b8;"></i>
                                <div class="small text-muted mt-2">Click or drag your receipt image here</div>
                                <div class="text-muted" style="font-size: 11px;">JPG, PNG, PDF — Max 5MB</div>
                            </div>
                            <div id="uploadPreview" style="display: none;">
                                <img id="previewImg" src="" alt="Receipt preview" class="img-fluid rounded" style="max-height: 200px;">
                                <div class="small text-success mt-2 fw-500"><i class="bi bi-check-circle me-1"></i>Receipt attached</div>
                            </div>
                            <input type="file" name="receipt_image" id="receipt_image" accept="image/jpeg,image/png,image/jpg,application/pdf" class="d-none" required>
                        </div>
                        @error('receipt_image')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="text-center mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-warning px-5 py-2 fw-bold" style="border-radius: var(--radius-md); color: #854d0e; background-color: #fde047; border-color: #facc15;" id="submitBtn">
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif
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
            const fileInput = document.getElementById('receipt_image');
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
                if (!file.type.match('image.*') && file.type !== 'application/pdf') return;
                if (file.type === 'application/pdf') {
                    previewImg.src = '';
                    previewImg.style.display = 'none';
                    uploadPlaceholder.style.display = 'none';
                    uploadPreview.style.display = 'block';
                    uploadPreview.querySelector('.small').innerHTML = '<i class="bi bi-file-earmark-pdf me-1"></i>' + file.name;
                    uploadArea.classList.add('has-file');
                    return;
                }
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

            const form = document.getElementById('vehicleForm');
            if(form) {
                form.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Submitting...';
                });
            }
        });
    </script>
</x-app-layout>
