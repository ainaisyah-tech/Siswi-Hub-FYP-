<x-app-layout>
    <!-- Include TomSelect for searchable dropdowns -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

    <div class="container-fluid px-0">
        <div class="d-flex align-items-center justify-content-between mb-4 gap-3 flex-wrap">
            <div>
                <a href="{{ route('compounds.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
                <h4 class="fw-800 mb-0" style="color: var(--text-primary);">Issue Compound</h4>
                <p class="mb-0 mt-1" style="color: var(--text-muted); font-size:.85rem;">
                    Fill in the details below to issue a compound to a student.
                </p>
            </div>
        </div>

        <div class="content-card" style="max-width: 800px; margin: 0 auto;">
            <div class="content-card-header text-center" style="background: var(--bg-main);">
                <h5 class="content-card-title fw-bold mb-0">Compound Details</h5>
            </div>
            <div class="content-card-body" style="padding: 2.5rem;">
                <form method="POST" action="{{ route('compounds.store') }}" id="compoundForm">
                    @csrf

                    <div class="row g-4 mb-4">
                        <!-- Student -->
                        <div class="col-md-12">
                            <label for="user_id" class="form-label fw-bold" style="font-size:.85rem;">Student *</label>
                            <select name="user_id" id="user_id" class="form-select" required>
                                <option value="" disabled selected>Select a student</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}" {{ old('user_id') == $student->id ? 'selected' : '' }}>
                                        {{ $student->name }} ({{ $student->student_id }}) - {{ $student->room }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <!-- Violation Type -->
                        <div class="col-md-12">
                            <label for="violation_type" class="form-label fw-bold" style="font-size:.85rem;">Violation Type *</label>
                            <input type="text" name="violation_type" id="violation_type" value="{{ old('violation_type') }}"
                                class="form-control" placeholder="e.g., Late return, Noise violation" required>
                            @error('violation_type')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <!-- Description -->
                        <div class="col-md-12">
                            <label for="description" class="form-label fw-bold" style="font-size:.85rem;">Description *</label>
                            <textarea name="description" id="description" rows="4" class="form-control"
                                placeholder="Describe the violation in detail..." required>{{ old('description') }}</textarea>
                            @error('description')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <!-- Amount & Due Date -->
                        <div class="col-md-6">
                            <label for="amount" class="form-label fw-bold" style="font-size:.85rem;">Amount (RM) *</label>
                            <input type="number" name="amount" id="amount" value="{{ old('amount') }}"
                                min="1" step="0.01" class="form-control" required>
                            @error('amount')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="due_date" class="form-label fw-bold" style="font-size:.85rem;">Due Date *</label>
                            <input type="date" name="due_date" id="due_date"
                                value="{{ old('due_date', now()->addDays(14)->format('Y-m-d')) }}"
                                class="form-control" required>
                            @error('due_date')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="text-center mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-danger px-5 py-2 fw-bold" style="border-radius: var(--radius-md);" id="submitBtn">
                            <i class="bi bi-exclamation-triangle me-1"></i>Issue Compound
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new TomSelect('#user_id', {
                create: false,
                sortField: {
                    field: 'text',
                    direction: 'asc'
                },
                placeholder: 'Search for a student...',
                maxOptions: 50
            });
        });
    </script>
</x-app-layout>