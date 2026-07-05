<x-app-layout>
    <div class="container-fluid px-0">

        {{-- Page Title + Action --}}
        <div class="d-flex align-items-center justify-content-between mb-4 gap-3 flex-wrap">
            <div>
                <h4 class="fw-800 mb-0" style="color: var(--text-primary);">Complaints</h4>
                <p class="mb-0 mt-1" style="color: var(--text-muted); font-size:.85rem;">
                    Track and manage your hostel complaint reports
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                @if(Auth::user()->isHepaStaff())
                    <span id="selected-count" class="text-muted" style="font-size:.85rem; display:none;"></span>
                    <button type="button" id="delete-selected-btn" class="btn btn-danger btn-sm d-none"
                        style="font-size:.85rem; padding:.4rem 1rem; font-weight:600; border-radius:var(--radius-md);"
                        onclick="openBulkModal()">
                        <i class="bi bi-trash3 me-1"></i> Delete Selected
                    </button>
                @endif
                @if(Auth::user()->isStudent() || Auth::user()->isWarden())
                    <a href="{{ route('complaints.create') }}" class="btn-purple">
                        <i class="bi bi-plus-lg"></i> New Complaint
                    </a>
                @endif
            </div>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="d-flex align-items-center gap-2 mb-3 px-3 py-2 rounded-3"
                style="background:#d1fae5; color:#065f46; border-left:4px solid #22c55e;">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="d-flex align-items-center gap-2 mb-3 px-3 py-2 rounded-3"
                style="background:#fee2e2; color:#991b1b; border-left:4px solid #ef4444;">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- Complaints Table Card --}}
        <div class="content-card">
            <div class="table-responsive">
                <table class="table align-middle mb-0" style="border-collapse:separate; border-spacing:0;">
                    <thead>
                        <tr style="background: var(--bg-main);">
                            @if(Auth::user()->isHepaStaff())
                                <th class="ps-4 py-3" style="width:40px; border-bottom:1px solid var(--border);">
                                    <input type="checkbox" id="select-all" class="form-check-input"
                                        style="cursor:pointer; width:16px; height:16px;">
                                </th>
                            @endif
                            <th class="{{ Auth::user()->isHepaStaff() ? '' : 'ps-4' }} py-3 fw-700"
                                style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">
                                Title</th>
                            @if(!Auth::user()->isStudent())
                                <th class="py-3 fw-700"
                                    style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">
                                    Student</th>
                            @endif
                            <th class="py-3 fw-700"
                                style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">
                                Category</th>
                            <th class="py-3 fw-700"
                                style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">
                                Priority</th>
                            <th class="py-3 fw-700"
                                style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">
                                Status</th>
                            <th class="py-3 fw-700"
                                style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">
                                Date</th>
                            <th class="pe-4 py-3 fw-700 text-end"
                                style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">
                                Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($complaints as $complaint)
                            <tr style="border-bottom:1px solid var(--border); transition:background .15s ease;"
                                onmouseover="this.style.background='var(--bg-main)'" onmouseout="this.style.background=''">
                                @if(Auth::user()->isHepaStaff())
                                    <td class="ps-4 py-3">
                                        <input type="checkbox" class="form-check-input row-select"
                                            value="{{ $complaint->id }}"
                                            style="cursor:pointer; width:16px; height:16px;">
                                    </td>
                                @endif
                                <td class="{{ Auth::user()->isHepaStaff() ? '' : 'ps-4' }} py-3">
                                    <div class="fw-600" style="color:var(--text-primary); font-size:.9rem;">
                                        {{ Str::limit($complaint->title, 40) }}
                                    </div>
                                    @if($complaint->location)
                                        <div style="font-size:.75rem; color:var(--text-muted); margin-top:.2rem;">
                                            <i class="bi bi-geo-alt me-1"></i>{{ $complaint->location }}
                                        </div>
                                    @endif
                                </td>
                                @if(!Auth::user()->isStudent())
                                    <td class="py-3" style="font-size:.875rem; color:var(--text-secondary);">
                                        {{ $complaint->user->name }}
                                        @if($complaint->user->isWarden())
                                            <span class="ms-1" style="font-size:.7rem; background:#ede9fe; color:#7c3aed; padding:.15rem .45rem; border-radius:4px; font-weight:600;">Warden</span>
                                        @endif
                                    </td>
                                @endif
                                <td class="py-3" style="font-size:.875rem; color:var(--text-secondary);">
                                    {{ $complaint->category->name }}
                                </td>
                                <td class="py-3">
                                    @php
                                        $pCls = match ($complaint->priority) {
                                            'high' => 'background:#fef3c7; color:#b45309;',
                                            'low' => 'background:#f0fdf4; color:#16a34a;',
                                            default => 'background:#eff6ff; color:#2563eb;',
                                        };
                                    @endphp
                                    <span class="status-badge" style="{{ $pCls }}">
                                        {{ ucfirst($complaint->priority) }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    @php
                                        $sCls = match ($complaint->status) {
                                            'completed' => 'status-completed',
                                            'processing' => 'status-processing',
                                            'in_progress' => 'status-processing',
                                            'rejected' => 'status-rejected',
                                            default => 'status-pending',
                                        };
                                    @endphp
                                    <span class="status-badge {{ $sCls }}">
                                        {{ ucfirst(str_replace('_', ' ', $complaint->status)) }}
                                    </span>
                                </td>
                                <td class="py-3" style="font-size:.8rem; color:var(--text-muted);">
                                    {{ $complaint->created_at->format('d M Y') }}
                                </td>
                                <td class="pe-4 py-3 text-end">
                                    <div class="d-flex justify-content-end align-items-center gap-2">
                                        <a href="{{ route('complaints.show', $complaint) }}" class="btn-outline-purple"
                                            style="padding:.35rem .9rem; font-size:.8rem;">
                                            View
                                        </a>
                                        @if(Auth::user()->isHepaStaff())
                                            <button type="button"
                                                class="btn btn-sm btn-danger"
                                                style="padding:.3rem .7rem; font-size:.8rem;"
                                                onclick="confirmDelete('{{ route('complaints.destroy', $complaint) }}', '{{ addslashes(Str::limit($complaint->title, 40)) }}')">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ Auth::user()->isHepaStaff() ? '8' : (Auth::user()->isStudent() ? '6' : '7') }}">
                                    <div class="empty-state py-5">
                                        <i class="bi bi-inbox"></i>
                                        <p>No complaints found.<br>
                                        @if(Auth::user()->isStudent() || Auth::user()->isWarden())
                                                <a href="{{ route('complaints.create') }}"
                                                    style="color:var(--purple); font-weight:600; text-decoration:none;">
                                                    Submit your first complaint →
                                                </a>
                                            @endif
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($complaints->hasPages())
                <div class="px-4 py-3 border-top" style="border-color:var(--border) !important;">
                    {{ $complaints->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

@if(Auth::user()->isHepaStaff())

{{-- Hidden bulk-delete form --}}
<form id="bulk-delete-form" method="POST" action="{{ route('complaints.bulk-destroy') }}">
    @csrf
    <div id="bulk-ids-container"></div>
</form>

{{-- Individual Delete Modal --}}
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-danger"><i class="bi bi-trash3 me-2"></i>Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-2">
                <p class="text-muted mb-0">Are you sure you want to permanently delete <strong id="deleteItemName"></strong>? This cannot be undone.</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash3 me-1"></i>Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Bulk Delete Modal --}}
<div class="modal fade" id="bulkDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-danger"><i class="bi bi-trash3 me-2"></i>Delete Selected</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-2">
                <p class="text-muted mb-0">Are you sure you want to permanently delete <strong id="bulk-count-label"></strong> selected complaint(s)? This cannot be undone.</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirm-bulk-btn">
                    <i class="bi bi-trash3 me-1"></i>Delete All Selected
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll   = document.getElementById('select-all');
    const deleteBtn   = document.getElementById('delete-selected-btn');
    const countLabel  = document.getElementById('selected-count');
    const bulkForm    = document.getElementById('bulk-delete-form');
    const idsContainer = document.getElementById('bulk-ids-container');
    const bulkModal   = new bootstrap.Modal(document.getElementById('bulkDeleteModal'));

    function getChecked() {
        return Array.from(document.querySelectorAll('.row-select:checked'));
    }

    function updateUI() {
        const checked = getChecked();
        if (checked.length > 0) {
            deleteBtn.classList.remove('d-none');
            countLabel.style.display = 'inline';
            countLabel.textContent = checked.length + ' selected';
        } else {
            deleteBtn.classList.add('d-none');
            countLabel.style.display = 'none';
        }
        const all = document.querySelectorAll('.row-select');
        selectAll.indeterminate = checked.length > 0 && checked.length < all.length;
        selectAll.checked = all.length > 0 && checked.length === all.length;
    }

    selectAll.addEventListener('change', function () {
        document.querySelectorAll('.row-select').forEach(cb => cb.checked = this.checked);
        updateUI();
    });

    document.querySelectorAll('.row-select').forEach(cb => {
        cb.addEventListener('change', updateUI);
    });

    window.openBulkModal = function () {
        const checked = getChecked();
        document.getElementById('bulk-count-label').textContent = checked.length;
        bulkModal.show();
    };

    document.getElementById('confirm-bulk-btn').addEventListener('click', function () {
        const checked = getChecked();
        idsContainer.innerHTML = '';
        checked.forEach(cb => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ids[]';
            input.value = cb.value;
            idsContainer.appendChild(input);
        });
        this.disabled = true;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Deleting...';
        bulkForm.submit();
    });
});

function confirmDelete(url, name) {
    document.getElementById('deleteForm').action = url;
    document.getElementById('deleteItemName').textContent = '"' + name + '"';
    new bootstrap.Modal(document.getElementById('deleteConfirmModal')).show();
}
</script>
@endif