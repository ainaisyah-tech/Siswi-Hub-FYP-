<x-app-layout>
    <div class="container-fluid px-0">

        {{-- Header --}}
        <div class="d-flex align-items-center justify-content-between mb-4 gap-3 flex-wrap">
            <div>
                <h4 class="fw-800 mb-0" style="color: var(--text-primary);">
                    <i class="bi bi-journal-text me-2 text-primary"></i>Audit Logs
                </h4>
                <p class="mb-0 mt-1" style="color: var(--text-muted); font-size:.85rem;">
                    @if(Auth::user()->isHepaStaff())
                        Time-stamped records of all user actions across the system.
                    @else
                        Your own action history within the system.
                    @endif
                </p>
            </div>

            {{-- Live Clock + record count --}}
            <div class="d-flex align-items-center gap-4 flex-wrap">
                {{-- Real-time clock --}}
                <div class="d-flex align-items-center gap-2"
                    style="background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius-md); padding:.5rem 1rem; box-shadow:var(--shadow-card);">
                    <i class="bi bi-clock-fill" style="color:var(--purple); font-size:1rem;"></i>
                    <div>
                        <div id="live-date" style="font-size:.7rem; color:var(--text-muted); font-weight:600; text-transform:uppercase; letter-spacing:.04em;"></div>
                        <div id="live-time" style="font-size:1rem; font-weight:800; color:var(--text-primary); font-family:'Inter',monospace; letter-spacing:.04em;"></div>
                    </div>
                </div>

                <div class="text-muted small">
                    <i class="bi bi-shield-lock me-1"></i>
                    Total: <strong>{{ $logs->total() }}</strong> records
                </div>
            </div>
        </div>

        {{-- Filter Card --}}
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h6 class="content-card-title mb-0"><i class="bi bi-funnel me-1"></i>Filter Logs</h6>
            </div>
            <div class="content-card-body p-4">
                <form method="GET" action="{{ route('audit.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold small">Module</label>
                        <select name="module" class="form-select form-select-sm">
                            <option value="">All Modules</option>
                            @foreach($modules as $mod)
                                <option value="{{ $mod }}" {{ request('module') == $mod ? 'selected' : '' }}>
                                    {{ $mod }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @if(Auth::user()->isHepaStaff())
                    <div class="col-md-3">
                        <label class="form-label fw-bold small">User Name</label>
                        <input type="text" name="user_name" class="form-control form-control-sm"
                            placeholder="Search by name..." value="{{ request('user_name') }}">
                    </div>
                    @endif
                    <div class="col-md-2">
                        <label class="form-label fw-bold small">Date From</label>
                        <input type="date" name="date_from" class="form-control form-control-sm"
                            value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold small">Date To</label>
                        <input type="date" name="date_to" class="form-control form-control-sm"
                            value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm fw-bold w-100">
                            <i class="bi bi-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('audit.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-x"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Logs Table --}}
        <div class="content-card">
            <div class="content-card-body p-0">
                @if($logs->isEmpty())
                    <div class="empty-state py-5">
                        <i class="bi bi-journal-x"></i>
                        <p>No audit log records found.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table mb-0" style="font-size:.85rem;">
                            <thead style="background: var(--bg-main); border-bottom: 2px solid var(--border);">
                                <tr>
                                    <th class="px-4 py-3" style="color:var(--text-muted); font-weight:600; white-space:nowrap;">#</th>
                                    <th class="px-3 py-3" style="color:var(--text-muted); font-weight:600; white-space:nowrap;">Timestamp</th>
                                    @if(Auth::user()->isHepaStaff())
                                    <th class="px-3 py-3" style="color:var(--text-muted); font-weight:600;">User</th>
                                    @endif
                                    <th class="px-3 py-3" style="color:var(--text-muted); font-weight:600;">Module</th>
                                    <th class="px-3 py-3" style="color:var(--text-muted); font-weight:600;">Action</th>
                                    <th class="px-3 py-3" style="color:var(--text-muted); font-weight:600;">Description</th>
                                    <th class="px-3 py-3" style="color:var(--text-muted); font-weight:600; white-space:nowrap;">IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($logs as $log)
                                @php
                                    $badgeColor = match($log->module) {
                                        'Complaints'     => '#e0f2fe; color:#0369a1',
                                        'Compounds'      => '#fee2e2; color:#b91c1c',
                                        'Appliances'     => '#fef3c7; color:#b45309',
                                        'Vehicles'       => '#f3e8ff; color:#7e22ce',
                                        'Announcements'  => '#d1fae5; color:#065f46',
                                        'Users',
                                        'User Management' => '#ede9fe; color:#5b21b6',
                                        'Profile'        => '#fce7f3; color:#be185d',
                                        'Auth'           => '#f1f5f9; color:#475569',
                                        'Security'       => '#fff1f2; color:#be123c',   // red — account lock events
                                        default          => '#f1f5f9; color:#374151',
                                    };

                                    // Highlight security / lock events with a subtle row tint
                                    $rowHighlight = $log->module === 'Security' ? 'background: rgba(254,226,226,.35);' : '';
                                @endphp
                                <tr style="border-bottom: 1px solid var(--border); transition: background .15s; {{ $rowHighlight }}"
                                    onmouseover="this.style.background='var(--bg-main)'"
                                    onmouseout="this.style.background='{{ $log->module === 'Security' ? 'rgba(254,226,226,.35)' : '' }}'">
                                    <td class="px-4 py-3 text-muted" style="font-size:.75rem;">{{ $log->id }}</td>
                                    <td class="px-3 py-3" style="white-space:nowrap; color:var(--text-secondary);">
                                        <div style="font-weight:600; font-size:.82rem;">{{ $log->performed_at->format('d M Y') }}</div>
                                        <div style="font-size:.75rem; color:var(--text-muted);">{{ $log->performed_at->format('h:i:s A') }}</div>
                                    </td>
                                    @if(Auth::user()->isHepaStaff())
                                    <td class="px-3 py-3">
                                        <div class="fw-600" style="font-size:.85rem; color:var(--text-primary);">{{ $log->user_name ?? '—' }}</div>
                                        <span class="badge rounded-pill" style="font-size:.68rem; background:#ede9fe; color:#5b21b6;">
                                            {{ ucfirst(str_replace('_', ' ', $log->user_role ?? '')) }}
                                        </span>
                                    </td>
                                    @endif
                                    <td class="px-3 py-3">
                                        <span class="badge rounded-pill px-2 py-1" style="font-size:.72rem; background:{{ $badgeColor }};">
                                            @if($log->module === 'Security')
                                                <i class="bi bi-shield-exclamation me-1"></i>
                                            @endif
                                            {{ $log->module }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="fw-600" style="color:{{ $log->module === 'Security' ? '#be123c' : 'var(--text-primary)' }};">
                                            @if($log->module === 'Security')
                                                <i class="bi bi-lock-fill me-1"></i>
                                            @endif
                                            {{ $log->action }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3" style="color:var(--text-secondary); max-width:320px;">
                                        {{ $log->description ?? '—' }}
                                    </td>
                                    <td class="px-3 py-3 text-muted" style="font-size:.78rem; font-family:monospace;">
                                        {{ $log->ip_address ?? '—' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if($logs->hasPages())
                        <div class="px-4 py-3 border-top">
                            {{ $logs->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>

    </div>

    {{-- Real-time clock script --}}
    <script>
        (function () {
            const dateEl = document.getElementById('live-date');
            const timeEl = document.getElementById('live-time');

            const days   = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
            const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

            function pad(n) { return String(n).padStart(2, '0'); }

            function tick() {
                const now  = new Date();
                const day  = days[now.getDay()];
                const date = now.getDate();
                const mon  = months[now.getMonth()];
                const year = now.getFullYear();

                let h   = now.getHours();
                const m = pad(now.getMinutes());
                const s = pad(now.getSeconds());
                const ampm = h >= 12 ? 'PM' : 'AM';
                h = h % 12 || 12;

                if (dateEl) dateEl.textContent = `${day}, ${date} ${mon} ${year}`;
                if (timeEl) timeEl.textContent = `${pad(h)}:${m}:${s} ${ampm}`;
            }

            tick();
            setInterval(tick, 1000);
        })();
    </script>
</x-app-layout>
