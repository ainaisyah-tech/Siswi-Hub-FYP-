<x-app-layout>
    <div class="container-fluid px-0">

        {{-- Header with Back Button --}}
        <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
            <a href="{{ route('compounds.index') }}" class="btn btn-outline-secondary btn-sm" aria-label="Back">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
            <div>
                <h4 class="fw-800 mb-0" style="color:var(--text-primary);">Compound Details</h4>
                <p class="mb-0" style="color:var(--text-muted); font-size:.82rem;">
                    Issued on {{ $compound->created_at->format('d M Y, h:i A') }}
                </p>
            </div>
            <div class="ms-auto">
                <span class="status-badge badge-{{ $compound->status }}">{{ ucfirst($compound->status) }}</span>
            </div>
        </div>

        @if(session('success'))
            <div class="d-flex align-items-center gap-2 mb-3 px-3 py-2 rounded-3"
                style="background:#d1fae5; color:#065f46; border-left:4px solid #22c55e;">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        @endif

        <div class="content-card" style="max-width: 760px;">
            <div class="content-card-body" style="padding: 2rem;">

                {{-- Violation Title --}}
                <div class="mb-4 pb-3 border-bottom">
                    <h5 class="fw-bold mb-1" style="color: var(--text-primary);">{{ $compound->violation_type }}</h5>
                </div>

                {{-- Details Grid --}}
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="fw-700 mb-1" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted);">Student</div>
                        <div class="fw-600" style="color:var(--text-primary);">{{ $compound->user->name }}</div>
                        <small class="text-muted">{{ $compound->user->student_id }} - {{ $compound->user->room }}</small>
                    </div>
                    <div class="col-md-6">
                        <div class="fw-700 mb-1" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted);">Issued By</div>
                        <div class="fw-600" style="color:var(--text-primary);">{{ $compound->issuedBy->name }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="fw-700 mb-1" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted);">Amount</div>
                        <div class="fw-bold fs-4" style="color: #e11d48;">RM {{ number_format($compound->amount, 2) }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="fw-700 mb-1" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted);">Due Date</div>
                        <div class="{{ $compound->isOverdue() ? 'fw-bold text-danger' : '' }}" style="color:var(--text-primary);">
                            {{ $compound->due_date->format('d M Y') }}
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="fw-700 mb-2" style="font-size:.75rem; text-transform:uppercase; letter-spacing:.05em; color:var(--text-muted);">Description</div>
                    <div class="p-3 rounded-3" style="background:var(--bg-main); border:1px solid var(--border);">
                        <p class="mb-0" style="white-space: pre-wrap; color:var(--text-secondary); font-size:.9rem;">{{ $compound->description }}</p>
                    </div>
                </div>

                @if(Auth::user()->isStudent() && !$compound->isPaid())
                    <hr class="my-4">
                    <a href="{{ route('payments.create', ['compound_id' => $compound->id]) }}"
                        class="btn btn-success fw-bold px-4 py-2 shadow-sm" style="border-radius: var(--radius-md);">
                        <i class="bi bi-credit-card me-2"></i>Pay Now — RM {{ number_format($compound->amount, 2) }}
                    </a>
                @endif

                @if($compound->payments->count() > 0)
                    <hr class="my-4">
                    <h6 class="fw-700 mb-3" style="color:var(--text-primary);">Payment History</h6>
                    @foreach($compound->payments as $payment)
                        <div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-2"
                            style="background:#f0fdf4; border:1px solid #bbf7d0;">
                            <div>
                                <div class="fw-600 small" style="color:var(--text-primary);">{{ $payment->transaction_id }}</div>
                                <div class="text-muted" style="font-size:.78rem;">{{ $payment->paid_at->format('d M Y, h:i A') }}</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-success mb-1">RM {{ number_format($payment->amount, 2) }}</div>
                                <a href="{{ route('payments.show', $payment) }}" class="btn btn-outline-primary btn-sm" style="font-size: 0.75rem; padding: 0.25rem 0.6rem;">
                                    <i class="bi bi-receipt me-1"></i>View Receipt
                                </a>
                            </div>
                        </div>
                    @endforeach
                @endif

            </div>
        </div>
    </div>
</x-app-layout>