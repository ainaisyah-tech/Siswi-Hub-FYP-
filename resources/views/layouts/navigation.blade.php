<aside class="sidebar" id="app-sidebar">
    <!-- Header -->
    <div class="sidebar-header">
        <a href="{{ route('dashboard') }}" class="sidebar-logo">
            <img src="{{ asset('img/logo_kelab_kediaman.png') }}" alt="Kelab Kediaman Logo"
                style="width: 30px; height: 30px; object-fit: contain; flex-shrink: 0;">
            SISWI HUB
        </a>
        <button class="sidebar-close" id="sidebar-close-btn" aria-label="Close sidebar">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            Dashboard
        </a>

        @if(Auth::user()->isStudent() || Auth::user()->isAdmin())
            <a href="{{ route('complaints.index') }}"
                class="sidebar-link {{ request()->routeIs('complaints.*') ? 'active' : '' }}">
                <i class="bi bi-chat-left-dots-fill"></i>
                Complaints
            </a>
            <a href="{{ route('compounds.index') }}"
                class="sidebar-link {{ request()->routeIs('compounds.*') ? 'active' : '' }}">
                <i class="bi bi-exclamation-triangle-fill"></i>
                Compounds
            </a>

            <a href="{{ route('appliances.index') }}"
                class="sidebar-link {{ request()->routeIs('appliances.*') ? 'active' : '' }}">
                <i class="bi bi-plug-fill"></i>
                Appliances
            </a>
            <a href="{{ route('vehicles.index') }}"
                class="sidebar-link {{ request()->routeIs('vehicles.*') ? 'active' : '' }}">
                <i class="bi bi-car-front-fill"></i>
                Vehicles
            </a>
        @endif

        @if(Auth::user()->isAdmin())
            <div class="sidebar-label">Management</div>
            <a href="{{ route('admin.students') }}"
                class="sidebar-link {{ request()->routeIs('admin.students') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i>
                Students
            </a>
            @if(Auth::user()->isHepaStaff())
                <a href="{{ route('admin.wardens') }}"
                    class="sidebar-link {{ request()->routeIs('admin.wardens') ? 'active' : '' }}">
                    <i class="bi bi-person-badge-fill"></i>
                    Wardens
                </a>
            @endif
            <a href="{{ route('audit.index') }}" class="sidebar-link {{ request()->routeIs('audit.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>
                Audit Logs
            </a>
        @endif

        <div class="sidebar-label">Hostel Info</div>
        <a href="{{ route('about') }}" class="sidebar-link {{ request()->routeIs('about') ? 'active' : '' }}">
            <i class="bi bi-info-circle-fill"></i>
            About
        </a>
        <a href="{{ route('news') }}" class="sidebar-link {{ request()->routeIs('news') ? 'active' : '' }}">
            <i class="bi bi-megaphone-fill"></i>
            News & Announcements
        </a>

        <div class="sidebar-label mt-2">Account</div>
        <a href="{{ route('profile.edit') }}"
            class="sidebar-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
            <i class="bi bi-person-fill"></i>
            Profile
        </a>
        <form method="POST" action="{{ route('logout') }}" id="sidebar-logout-form">
            @csrf
            <a href="#" class="sidebar-link text-danger"
                onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </a>
        </form>
    </nav>

    <!-- Footer -->
    <div class="sidebar-footer">
        <div class="help-card">
            <small class="d-block mb-1 text-muted">Need help?</small>
            <a href="#" data-bs-toggle="modal" data-bs-target="#contactSupportModal"
                class="fw-bold text-decoration-none" style="color: var(--primary);">
                Contact Support
            </a>

            {{-- Social Media --}}
            <div class="d-flex align-items-center justify-content-center gap-2 mt-3">
                <a href="https://www.instagram.com/kelabkediaman_uptm?igsh=bnYzN2IzMHdlM2ox"
                    target="_blank" rel="noopener noreferrer"
                    title="Instagram"
                    style="display:inline-flex; align-items:center; justify-content:center;
                           width:32px; height:32px; border-radius:8px;
                           background: linear-gradient(135deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
                           color:#fff; text-decoration:none; transition: transform .2s, opacity .2s;"
                    onmouseover="this.style.transform='scale(1.12)'; this.style.opacity='.85';"
                    onmouseout="this.style.transform=''; this.style.opacity='1';">
                    <i class="bi bi-instagram" style="font-size:.9rem;"></i>
                </a>
                <a href="https://www.tiktok.com/@asrama.siswi.uptm?_r=1&_t=ZS-97FG0XA18Us"
                    target="_blank" rel="noopener noreferrer"
                    title="TikTok"
                    style="display:inline-flex; align-items:center; justify-content:center;
                           width:32px; height:32px; border-radius:8px;
                           background:#010101; color:#fff; text-decoration:none;
                           transition: transform .2s, opacity .2s;"
                    onmouseover="this.style.transform='scale(1.12)'; this.style.opacity='.8';"
                    onmouseout="this.style.transform=''; this.style.opacity='1';">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M9 0h1.98c.144.715.54 1.617 1.235 2.512C12.895 3.389 13.797 4 15 4v2c-1.753 0-3.07-.814-4-1.829V11a5 5 0 1 1-5-5v2a3 3 0 1 0 3 3z"/>
                    </svg>
                </a>
            </div>
            <div class="text-center mt-1" style="font-size:.67rem; color:var(--text-muted); opacity:.7;">Follow Us</div>
        </div>
    </div>
</aside>

<!-- Contact Support Modal -->
<div class="modal fade" id="contactSupportModal" tabindex="-1" aria-labelledby="contactSupportModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content"
            style="border-radius: var(--radius-md); border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
            <div class="modal-header border-0 pb-1">
                <h5 class="modal-title fw-bold" id="contactSupportModalLabel" style="color: var(--text-primary);">
                    <i class="bi bi-headset me-2 text-primary"></i>Contact Support
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-2 pb-4">
                <p class="text-muted small mb-3">Please select who you want to contact via WhatsApp:</p>
                <div class="d-flex flex-column gap-2">
                    <a href="https://wa.me/60139960797" target="_blank"
                        class="btn btn-outline-success text-start d-flex align-items-center"
                        style="border-radius: var(--radius-sm); transition: all 0.2s;">
                        <i class="bi bi-whatsapp fs-5 me-2"></i> Warden
                    </a>
                    <a href="https://wa.me/60148298761" target="_blank"
                        class="btn btn-outline-success text-start d-flex align-items-center"
                        style="border-radius: var(--radius-sm); transition: all 0.2s;">
                        <i class="bi bi-whatsapp fs-5 me-2"></i> Felo Warden
                    </a>
                    <a href="https://wa.me/60392069700" target="_blank"
                        class="btn btn-outline-success text-start d-flex align-items-center"
                        style="border-radius: var(--radius-sm); transition: all 0.2s;">
                        <i class="bi bi-whatsapp fs-5 me-2"></i> HEPA
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>