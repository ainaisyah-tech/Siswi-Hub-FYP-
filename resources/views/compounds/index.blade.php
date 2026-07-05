<x-app-layout>
    <div class="container-fluid px-0">

        {{-- Header --}}
        <div class="d-flex align-items-center justify-content-between mb-4 gap-3 flex-wrap">
            <div>
                <h4 class="fw-800 mb-0" style="color: var(--text-primary);">Compounds</h4>
                <p class="mb-0 mt-1" style="color: var(--text-muted); font-size:.85rem;">
                    View and manage disciplinary compounds.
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
                @if(!Auth::user()->isStudent())
                    <a href="{{ route('compounds.create') }}" class="btn"
                        style="background:#ef4444; color:white; font-weight:600; font-size:0.9rem; padding:0.4rem 1rem; border-radius:var(--radius-md);">
                        <i class="bi bi-plus me-1"></i> Issue Compound
                    </a>
                @endif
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

        {{-- Data Table --}}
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
                            @if(!Auth::user()->isStudent())
                                <th class="{{ Auth::user()->isHepaStaff() ? '' : 'ps-4' }} py-3 fw-700"
                                    style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">
                                    Student</th>
                            @endif
                            <th class="{{ Auth::user()->isStudent() ? 'ps-4' : '' }} py-3 fw-700"
                                style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">
                                Violation</th>
                            <th class="py-3 fw-700"
                                style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">
                                Amount</th>
                            <th class="py-3 fw-700"
                                style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">
                                Due Date</th>
                            <th class="py-3 fw-700"
                                style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">
                                Status</th>
                            <th class="pe-4 py-3 fw-700 text-end"
                                style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted); border-bottom:1px solid var(--border);">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($compounds as $compound)
                            <tr style="border-bottom:1px solid var(--border); transition:background .15s ease;"
                                onmouseover="this.style.background='var(--bg-main)'" onmouseout="this.style.background=''">
                                @if(Auth::user()->isHepaStaff())
                                    <td class="ps-4 py-3">
                                        <input type="checkbox" class="form-check-input row-select"
                                            value="{{ $compound->id }}"
                                            style="cursor:pointer; width:16px; height:16px;">
                                    </td>
                                @endif
                                @if(!Auth::user()->isStudent())
                                    <td class="{{ Auth::user()->isHepaStaff() ? '' : 'ps-4' }} py-3">
                                        <div class="fw-600" style="color:var(--text-primary); font-size:.9rem;">
                                            {{ $compound->user->name }}
                                        </div>
                                        <div style="font-size:.75rem; color:var(--text-muted); font-family:monospace; margin-top:.2rem;">
                                            ID: {{ $compound->user->student_id ?? 'N/A' }}
                                        </div>
                                    </td>
                                @endif
                                <td class="{{ Auth::user()->isStudent() ? 'ps-4' : '' }} py-3">
                                    <div class="fw-500" style="color:var(--text-primary); font-size:.875rem;">
                                        {{ $compound->violation_type }}
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div class="fw-bold" style="color:#e11d48; font-size:.95rem;">
                                        RM {{ number_format($compound->amount, 2) }}
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div style="font-size:.85rem; color:var(--text-secondary);">
                                        <i class="bi bi-calendar-event me-1 text-muted"></i>{{ $compound->due_date->format('d M Y') }}
                                    </div>
                                </td>
                                <td class="py-3">
                                    @php
                                        $sCls = match ($compound->status) {
                                            'paid' => 'status-completed',
                                            'unpaid' => 'status-rejected',
                                            default => 'status-pending'
                                        };
                                    @endphp
                                    <span class="status-badge {{ $sCls }}">
                                        {{ ucfirst($compound->status) }}
                                    </span>
                                </td>
                                <td class="pe-4 py-3 text-end">
                                    <div class="d-flex justify-content-end align-items-center gap-2">
                                        <a href="{{ route('compounds.show', $compound) }}" class="btn-outline-purple"
                                            style="padding:.25rem .6rem; font-size:.75rem;">
                                            View
                                        </a>
                                        @if(Auth::user()->isStudent() && !$compound->isPaid())
                                            <a href="{{ route('payments.create', ['compound_id' => $compound->id]) }}"
                                                class="btn"
                                                style="background:#16a34a; color:white; padding:.25rem .6rem; font-size:.75rem; font-weight:600; border-radius:var(--radius-sm);">
                                                Pay Now
                                            </a>
                                        @endif
                                        @if(Auth::user()->isHepaStaff())
                                            <button type="button"
                                                class="btn btn-sm btn-danger"
                                                style="padding:.3rem .7rem; font-size:.75rem;"
                                                onclick="confirmDelete('{{ route('compounds.destroy', $compound) }}', '{{ addslashes($compound->violation_type) }}')">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ Auth::user()->isHepaStaff() ? '7' : (Auth::user()->isStudent() ? '5' : '6') }}">
                                    <div class="empty-state py-5">
                                        <i class="bi bi-shield-check d-block"
                                            style="font-size: 2.5rem; color:var(--text-muted); margin-bottom:.5rem;"></i>
                                        <p class="mb-0">No compounds found.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($compounds->hasPages())
                <div class="px-4 py-3 border-top" style="border-color:var(--border) !important;">
                    {{ $compounds->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>

@if(Auth::user()->isHepaStaff())

<form id="bulk-delete-form" method="POST" action="{{ route('compounds.bulk-destroy') }}">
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
                <p class="text-muted mb-0">Are you sure you want to permanently delete <strong id="deleteItemName"></strong>? All related payments will also be deleted.</p>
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
                <p class="text-muted mb-0">Are you sure you want to permanently delete <strong id="bulk-count-label"></strong> selected compound(s) and all their related payments? This cannot be undone.</p>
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
    const selectAll    = document.getElementById('select-all');
    const deleteBtn    = document.getElementById('delete-selected-btn');
    const countLabel   = document.getElementById('selected-count');
    const bulkForm     = document.getElementById('bulk-delete-form');
    const idsContainer = document.getElementById('bulk-ids-container');
    const bulkModal    = new bootstrap.Modal(document.getElementById('bulkDeleteModal'));

    function getChecked() { return Array.from(document.querySelectorAll('.row-select:checked')); }

    function updateUI() {
        const checked = getChecked();
        const all = document.querySelectorAll('.row-select');
        deleteBtn.classList.toggle('d-none', checked.length === 0);
        countLabel.style.display = checked.length > 0 ? 'inline' : 'none';
        countLabel.textContent = checked.length + ' selected';
        selectAll.indeterminate = checked.length > 0 && checked.length < all.length;
        selectAll.checked = all.length > 0 && checked.length === all.length;
    }

    selectAll.addEventListener('change', function () {
        document.querySelectorAll('.row-select').forEach(cb => cb.checked = this.checked);
        updateUI();
    });
    document.querySelectorAll('.row-select').forEach(cb => cb.addEventListener('change', updateUI));

    window.openBulkModal = function () {
        document.getElementById('bulk-count-label').textContent = getChecked().length;
        bulkModal.show();
    };

    document.getElementById('confirm-bulk-btn').addEventListener('click', function () {
        idsContainer.innerHTML = '';
        getChecked().forEach(cb => {
            const input = document.createElement('input');
            input.type = 'hidden'; input.name = 'ids[]'; input.value = cb.value;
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