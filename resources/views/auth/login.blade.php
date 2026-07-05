<x-guest-layout>
    <!-- Header -->
    <div class="mb-4 pb-2">
        <h3 class="fw-800 mb-2" style="color: #1e293b;">Welcome Back</h3>
        <p class="text-muted" style="font-size: 0.95rem;">Please enter your details to sign in.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <label for="email" class="auth-label">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                autocomplete="username" class="form-control auth-input" placeholder="KLXXXXXX@student.uptm.edu.my">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger small" />
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="auth-label">Password</label>
            <div class="position-relative">
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="form-control auth-input pe-5" placeholder="••••••••">
                <button type="button"
                    class="btn position-absolute top-50 end-0 translate-middle-y border-0 text-muted me-2"
                    onclick="togglePassword('password', this)" tabindex="-1">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            @if (Route::has('password.request'))
                <div class="text-end mt-2">
                    <a href="{{ route('password.request') }}" class="small text-decoration-none"
                        style="color: var(--purple); font-weight: 600;">
                        Forgot password?
                    </a>
                </div>
            @endif
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger small" />
        </div>

        <!-- Remember Me -->
        <div class="mb-4 form-check">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember" style="cursor:pointer;">
            <label class="form-check-label text-muted" for="remember_me" style="font-size: 0.9rem; cursor:pointer;">
                {{ __('Keep me signed in') }}
            </label>
        </div>

        <button type="submit" class="auth-btn">
            Sign In <i class="bi bi-arrow-right"></i>
        </button>

        @if (Route::has('register'))
            <p class="text-center mt-4 text-muted" style="font-size: 0.9rem;">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-decoration-none"
                    style="color: var(--purple); font-weight: 600;">
                    Sign up
                </a>
            </p>
        @endif
    </form>

    {{-- ── Contact Support ── --}}
    <div class="text-center mt-4">
        <button type="button" data-bs-toggle="modal" data-bs-target="#loginContactModal" style="background: none; border: 1.5px solid #e2e8f0; border-radius: 10px;
                   padding: .5rem 1.25rem; font-size: .85rem; font-weight: 600;
                   color: #475569; cursor: pointer; transition: all .2s;
                   display: inline-flex; align-items: center; gap: .45rem;"
            onmouseover="this.style.borderColor='var(--purple)'; this.style.color='var(--purple)';"
            onmouseout="this.style.borderColor='#e2e8f0'; this.style.color='#475569';">
            <i class="bi bi-headset"></i> Contact Support
        </button>
    </div>

    {{-- ── Social Media ── --}}
    <div class="text-center mt-3">
        <p class="text-muted mb-2" style="font-size:.78rem; letter-spacing:.03em;">Follow Us</p>
        <div class="d-flex align-items-center justify-content-center gap-2">
            <a href="https://www.instagram.com/kelabkediaman_uptm?igsh=bnYzN2IzMHdlM2ox"
                target="_blank" rel="noopener noreferrer"
                title="Instagram @kelabkediaman_uptm"
                style="display:inline-flex; align-items:center; justify-content:center;
                       width:38px; height:38px; border-radius:10px;
                       background: linear-gradient(135deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
                       color:#fff; text-decoration:none; transition: transform .2s, box-shadow .2s;"
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(220,39,67,.35)';"
                onmouseout="this.style.transform=''; this.style.boxShadow='';">
                <i class="bi bi-instagram" style="font-size:1rem;"></i>
            </a>
            <a href="https://www.tiktok.com/@asrama.siswi.uptm?_r=1&_t=ZS-97FG0XA18Us"
                target="_blank" rel="noopener noreferrer"
                title="TikTok @asrama.siswi.uptm"
                style="display:inline-flex; align-items:center; justify-content:center;
                       width:38px; height:38px; border-radius:10px;
                       background:#010101; color:#fff; text-decoration:none;
                       transition: transform .2s, box-shadow .2s;"
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(0,0,0,.3)';"
                onmouseout="this.style.transform=''; this.style.boxShadow='';">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M9 0h1.98c.144.715.54 1.617 1.235 2.512C12.895 3.389 13.797 4 15 4v2c-1.753 0-3.07-.814-4-1.829V11a5 5 0 1 1-5-5v2a3 3 0 1 0 3 3z"/>
                </svg>
            </a>
        </div>
    </div>

    {{-- ── Contact Support Modal ── --}}
    <div class="modal fade" id="loginContactModal" tabindex="-1" aria-labelledby="loginContactModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content"
                style="border-radius: 1rem; border: none; box-shadow: 0 12px 32px rgba(0,0,0,0.12);">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="loginContactModalLabel" style="color:#1e293b;">
                            <i class="bi bi-headset me-2" style="color: var(--purple);"></i>Contact Support
                        </h5>
                        <p class="text-muted small mt-1 mb-0">Select who you want to reach via WhatsApp.</p>
                    </div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 pb-4 pt-3">
                    <div class="d-flex flex-column gap-2">
                        <a href="https://wa.me/60139960797" target="_blank"
                            class="btn btn-outline-success text-start d-flex align-items-center gap-2"
                            style="border-radius: 10px; font-weight: 600; padding: .65rem 1rem; transition: all .2s;">
                            <i class="bi bi-whatsapp fs-5"></i>
                            <div>
                                <div style="font-size:.87rem;">Warden</div>
                                <div style="font-size:.72rem; opacity:.7;">+60 13-996 0797</div>
                            </div>
                        </a>
                        <a href="https://wa.me/60148298761" target="_blank"
                            class="btn btn-outline-success text-start d-flex align-items-center gap-2"
                            style="border-radius: 10px; font-weight: 600; padding: .65rem 1rem; transition: all .2s;">
                            <i class="bi bi-whatsapp fs-5"></i>
                            <div>
                                <div style="font-size:.87rem;">Felo Warden</div>
                                <div style="font-size:.72rem; opacity:.7;">+60 14-829 8761</div>
                            </div>
                        </a>
                        <a href="https://wa.me/60392069700" target="_blank"
                            class="btn btn-outline-success text-start d-flex align-items-center gap-2"
                            style="border-radius: 10px; font-weight: 600; padding: .65rem 1rem; transition: all .2s;">
                            <i class="bi bi-whatsapp fs-5"></i>
                            <div>
                                <div style="font-size:.87rem;">HEPA</div>
                                <div style="font-size:.72rem; opacity:.7;">+60 3-9206 9700</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-guest-layout>