<x-app-layout>
    <div class="container-fluid px-0">

        {{-- Header --}}
        <div class="d-flex align-items-center justify-content-between mb-4 gap-3 flex-wrap">
            <div>
                <h4 class="fw-800 mb-0" style="color: var(--text-primary);">News &amp; Announcements</h4>
                <p class="mb-0 mt-1" style="color: var(--text-muted); font-size:.85rem;">
                    Latest updates, notices, and events from UPTM Hostel.
                </p>
            </div>
            @if(Auth::user()->isAdmin())
                <a href="{{ route('announcements.create') }}" class="btn btn-primary fw-bold px-4 py-2" style="border-radius: var(--radius-md);">
                    <i class="bi bi-plus-lg me-1"></i>Add News &amp; Announcement
                </a>
            @endif
        </div>

        {{-- Flash message --}}
        @if(session('success'))
            <div class="d-flex align-items-center gap-2 mb-4 px-3 py-2 rounded-3"
                style="background:#d1fae5; color:#065f46; border-left:4px solid #22c55e;">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        @endif

        {{-- Dynamic Announcements (posted by admins) --}}
        @if($announcements->count() > 0)
            <h6 class="fw-700 mb-3" style="color:var(--text-muted); font-size:.78rem; text-transform:uppercase; letter-spacing:.05em;">
                <i class="bi bi-megaphone-fill me-1 text-primary"></i>Posted by Hostel Management
            </h6>
            <div class="row g-4 mb-5">
                @foreach($announcements as $ann)
                <div class="col-sm-6 col-lg-4">
                    <div class="content-card h-100 overflow-hidden" style="cursor:pointer; transition: transform .2s, box-shadow .2s;"
                        onclick="showAnnouncement(this)"
                        data-image1="{{ $ann->image_path ? asset('storage/' . $ann->image_path) : '' }}"
                        data-image2="{{ $ann->image_path_2 ? asset('storage/' . $ann->image_path_2) : '' }}"
                        data-image3="{{ $ann->image_path_3 ? asset('storage/' . $ann->image_path_3) : '' }}"
                        data-image4="{{ $ann->image_path_4 ? asset('storage/' . $ann->image_path_4) : '' }}"
                        data-title="{{ $ann->title }}"
                        data-desc="{{ $ann->description ?? '' }}"
                        data-link="{{ $ann->link ?? '' }}"
                        onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 30px rgba(0,0,0,.12)';"
                        onmouseout="this.style.transform=''; this.style.boxShadow='';">
                        <div style="overflow:hidden; background:#f1f5f9; position:relative;">
                            @if($ann->image_path)
                                <img src="{{ asset('storage/' . $ann->image_path) }}" alt="{{ $ann->title }}"
                                    style="width:100%; height:260px; object-fit:cover; display:block; transition:transform .3s;"
                                    onmouseover="this.style.transform='scale(1.04)'"
                                    onmouseout="this.style.transform=''">
                            @else
                                <div class="d-flex align-items-center justify-content-center" style="height:260px; background: linear-gradient(135deg,#e0e7ff,#c7d2fe);">
                                    <i class="bi bi-image text-muted" style="font-size:3rem;"></i>
                                </div>
                            @endif
                            {{-- Photo count badge --}}
                            @php
                                $imgCount = collect([$ann->image_path, $ann->image_path_2, $ann->image_path_3, $ann->image_path_4])->filter()->count();
                            @endphp
                            @if($imgCount > 1)
                                <span class="badge position-absolute d-flex align-items-center gap-1"
                                    style="bottom:10px; right:10px; font-size:.7rem; background:rgba(0,0,0,.55); backdrop-filter:blur(4px);">
                                    <i class="bi bi-images"></i> {{ $imgCount }} Photos
                                </span>
                            @endif
                            {{-- NEW badge --}}
                            @if($ann->created_at->isAfter(now()->subDays(7)))
                                <span class="badge bg-primary position-absolute" style="top:10px; left:10px; font-size:.7rem;">NEW</span>
                            @endif
                            {{-- LINK badge --}}
                            @if($ann->link)
                                <span class="badge position-absolute d-flex align-items-center gap-1"
                                    style="top:10px; right:10px; font-size:.7rem; background:rgba(0,0,0,.55); backdrop-filter:blur(4px);">
                                    <i class="bi bi-link-45deg"></i> Link
                                </span>
                            @endif
                        </div>
                        <div style="padding: 1.25rem 1.5rem;">
                            <h6 class="fw-bold mb-1" style="color:var(--text-primary); font-size:.95rem;">{{ $ann->title }}</h6>
                            @if($ann->description)
                                <p class="mb-0 text-muted" style="font-size:.82rem; line-height:1.5;">{{ Str::limit($ann->description, 100) }}</p>
                            @endif
                            <div class="d-flex align-items-center justify-content-between mt-3">
                                @if(Auth::user()->isAdmin())
                                <small class="text-muted" style="font-size:.75rem;">
                                    <i class="bi bi-person-fill me-1"></i>{{ $ann->author->name }}
                                    · {{ $ann->created_at->format('d M Y') }}
                                </small>
                                @endif
                                <div class="d-flex align-items-center gap-1 ms-auto">
                                    <span class="btn btn-sm btn-outline-primary d-inline-flex align-items-center justify-content-center"
                                        style="width: 32px; height: 32px; padding: 0; font-size:.75rem; border-radius:var(--radius-sm);"
                                        title="View">
                                        <i class="bi bi-eye"></i>
                                    </span>
                                    @if(Auth::user()->isAdmin())
                                        <a href="{{ route('announcements.edit', $ann) }}"
                                            class="btn btn-sm btn-outline-warning d-inline-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px; padding: 0; font-size:.75rem; border-radius:var(--radius-sm);"
                                            onclick="event.stopPropagation()"
                                            title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('announcements.destroy', $ann) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Delete this announcement?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center justify-content-center"
                                                style="width: 32px; height: 32px; padding: 0; font-size:.75rem; border-radius:var(--radius-sm);"
                                                onclick="event.stopPropagation()"
                                                title="Delete">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5" style="color:var(--text-muted);">
                <i class="bi bi-megaphone" style="font-size:3rem; opacity:.3;"></i>
                <p class="mt-3">No announcements yet. Check back later!</p>
            </div>
        @endif

    </div>

    {{-- Poster Lightbox Modal (with carousel) --}}
    <div class="modal fade" id="posterModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="background:transparent; border:none; box-shadow:none;">
                {{-- Modal Header --}}
                <div class="modal-header border-0 pb-1 justify-content-between"
                    style="background: rgba(0,0,0,.75); border-radius: var(--radius-md) var(--radius-md) 0 0; padding:.75rem 1.25rem;">
                    <h6 class="modal-title fw-bold text-white mb-0" id="posterModalTitle"></h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- Carousel --}}
                <div class="modal-body p-0" style="background:#111; position:relative;">
                    <div id="posterCarousel" class="carousel slide" data-bs-ride="false">
                        <div class="carousel-inner" id="posterCarouselInner">
                            {{-- slides injected by JS --}}
                        </div>

                        {{-- Prev / Next controls (only shown when 2 images) --}}
                        <button class="carousel-control-prev" id="carouselPrev" type="button"
                            data-bs-target="#posterCarousel" data-bs-slide="prev"
                            style="width:48px; height:48px; top:50%; left:10px; transform:translateY(-50%);
                                   background:rgba(255,255,255,.15); border-radius:50%; border:none; display:none;">
                            <span class="carousel-control-prev-icon" style="width:20px; height:20px;"></span>
                        </button>
                        <button class="carousel-control-next" id="carouselNext" type="button"
                            data-bs-target="#posterCarousel" data-bs-slide="next"
                            style="width:48px; height:48px; top:50%; right:10px; transform:translateY(-50%);
                                   background:rgba(255,255,255,.15); border-radius:50%; border:none; display:none;">
                            <span class="carousel-control-next-icon" style="width:20px; height:20px;"></span>
                        </button>


                    </div>

                    {{-- Slide counter badge --}}
                    <div id="slideCounter"
                        style="display:none; position:absolute; top:10px; right:12px;
                               background:rgba(0,0,0,.55); backdrop-filter:blur(4px);
                               color:#fff; font-size:.72rem; padding:3px 10px; border-radius:20px;">
                        <i class="bi bi-images me-1"></i><span id="slideCounterText">1 / 2</span>
                    </div>
                </div>

                {{-- Description & Link Footer --}}
                <div id="posterModalFooter"
                    style="background: rgba(0,0,0,.75); border-radius: 0 0 var(--radius-md) var(--radius-md); padding:1rem 1.25rem;">
                    <p id="posterModalDesc" class="text-white-50 mb-0" style="font-size:.85rem; line-height:1.6; white-space: pre-wrap;"></p>
                    <div id="posterModalLinkWrap" class="mt-2" style="display:none;">
                        <a id="posterModalLink" href="#" target="_blank" rel="noopener noreferrer"
                            class="btn btn-sm btn-primary fw-bold"
                            style="border-radius: var(--radius-sm);"
                            onclick="event.stopPropagation()">
                            <i class="bi bi-box-arrow-up-right me-1"></i>Learn More / Open Link
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        #posterModal .modal-body { padding-bottom: 0 !important; }
    </style>

    <script>
        function showAnnouncement(el) {
            const src1 = el.getAttribute('data-image1');
            const src2 = el.getAttribute('data-image2');
            const src3 = el.getAttribute('data-image3');
            const src4 = el.getAttribute('data-image4');
            const title = el.getAttribute('data-title');
            const desc = el.getAttribute('data-desc');
            const link = el.getAttribute('data-link');
            openPoster(src1, src2, src3, src4, title, desc, link);
        }

        function openPoster(src1, src2, src3, src4, title, desc, link) {
            // Build slides
            const inner = document.getElementById('posterCarouselInner');
            inner.innerHTML = '';

            const imgs = [src1, src2, src3, src4].filter(s => s && s.trim() !== '');
            if (imgs.length === 0) return;

            imgs.forEach((src, idx) => {
                const slide = document.createElement('div');
                slide.className = 'carousel-item' + (idx === 0 ? ' active' : '');
                slide.innerHTML = `<img src="${src}" alt="Image ${idx + 1}"
                    style="width:100%; max-height:70vh; object-fit:contain; display:block; margin:0 auto;">`;
                inner.appendChild(slide);
            });

            // Arrow controls & dot indicators
            const hasMultipleImages = imgs.length >= 2;
            document.getElementById('carouselPrev').style.display       = hasMultipleImages ? 'flex' : 'none';
            document.getElementById('carouselNext').style.display       = hasMultipleImages ? 'flex' : 'none';
    
            // Slide counter
            const counter = document.getElementById('slideCounter');
            const counterText = document.getElementById('slideCounterText');
            counter.style.display = hasMultipleImages ? 'block' : 'none';
            counterText.textContent = '1 / ' + imgs.length;

            // Reset carousel to first slide
            const carouselEl = document.getElementById('posterCarousel');
            let bsCarousel = bootstrap.Carousel.getInstance(carouselEl);
            if (bsCarousel) { bsCarousel.dispose(); }
            bsCarousel = new bootstrap.Carousel(carouselEl, { ride: false, wrap: true });

            // Update counter on slide change
            carouselEl.addEventListener('slid.bs.carousel', function (e) {
                counterText.textContent = (e.to + 1) + ' / ' + imgs.length;
            });

            // Title
            document.getElementById('posterModalTitle').textContent = title;

            // Description
            const descEl = document.getElementById('posterModalDesc');
            descEl.textContent = desc || '';
            descEl.style.display = desc ? 'block' : 'none';

            // Link
            const linkWrap = document.getElementById('posterModalLinkWrap');
            const linkEl   = document.getElementById('posterModalLink');
            if (link) {
                linkEl.href = link;
                linkWrap.style.display = 'block';
            } else {
                linkWrap.style.display = 'none';
            }

            // Footer visibility
            document.getElementById('posterModalFooter').style.display = (desc || link) ? 'block' : 'none';

            new bootstrap.Modal(document.getElementById('posterModal')).show();
        }
    </script>
</x-app-layout>
