<x-app-layout>
    <div class="container-fluid px-0">
        {{-- Header --}}
        <div class="d-flex align-items-center justify-content-between mb-4 gap-3 flex-wrap">
            <div>
                <h4 class="fw-800 mb-0" style="color: var(--text-primary);">About UPTM Hostel</h4>
                <p class="mb-0 mt-1" style="color: var(--text-muted); font-size:.85rem;">
                    Discover our mission, vision, and core values.
                </p>
            </div>
        </div>

        <div class="row g-4 mb-5">
            {{-- Content Column --}}
            <div class="col-lg-6">
                <div class="content-card h-100">
                    <div class="content-card-body" style="padding: 2.5rem;">
                        <h4 class="fw-bold mb-3" style="color: var(--text-primary);">About UPTM Hostel</h4>
                        <p class="text-muted" style="line-height: 1.7; font-size: 0.95rem;">
                            Established since 1987, the <strong>UPTM Hostel</strong> provides a comfortable and secure
                            living environment for students of <strong>University Poly-Tech Malaysia (UPTM)</strong>.
                            Specifically designed for Siswi (female) students, our hostel emphasizes safety,
                            convenience, and community spirit.  
                        </p>
                        <p class="text-muted mb-4" style="line-height: 1.7; font-size: 0.95rem;">
                            With the implementation of the <strong>Hostel Registration and Management System</strong>,
                            the entire process of applying for and managing hostel facilities has been digitalized
                            offering faster, more accurate, and user-friendly access to essential services such as room
                            registration, facility maintenance reports, and hostel announcements.
                        </p>

                        <h5 class="fw-bold mb-2 mt-4" style="color: var(--text-primary);">Our Mission</h5>
                        <p class="text-muted mb-4" style="line-height: 1.7; font-size: 0.95rem;">
                            To develop ethical, holistic and balanced professional and to utilize knowledge and
                            innovative contemporary topologies to contribute towards the development of the nation.
                        </p>

                        <h5 class="fw-bold mb-2 mt-4" style="color: var(--text-primary);">Our Vision</h5>
                        <p class="text-muted mb-4" style="line-height: 1.7; font-size: 0.95rem;">
                            To become a university of choice in nurturing professionals impacting the nation.
                        </p>

                        <h5 class="fw-bold mb-2 mt-4" style="color: var(--text-primary);">Our Core Values</h5>
                        <p class="text-muted mb-0" style="line-height: 1.7; font-size: 0.95rem;">
                            <strong>Trustworthy, Resilient, Respected, Caring.</strong>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Map Column --}}
            <div class="col-lg-6">
                <div class="content-card h-100 p-0 overflow-hidden"
                    style="min-height: 400px; display: flex; flex-direction: column;">
                    <div class="p-4 border-bottom">
                        <h5 class="fw-bold mb-0" style="color: var(--text-primary);">
                            <i class="bi bi-geo-alt-fill text-danger me-2"></i>Location
                        </h5>
                    </div>
                    <div style="flex-grow: 1; min-height: 400px; position: relative;">
                        <!-- Embed Google Maps -->
                        <iframe
                            src="https://maps.google.com/maps?q=Asrama%20Siswi%20UPTM,%20Taman%20Pudu%20Ulu,%2056100%20Kuala%20Lumpur&t=&z=16&ie=UTF8&iwloc=&output=embed"
                            width="100%" height="100%" style="border:0; position: absolute; top:0; left:0;"
                            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>