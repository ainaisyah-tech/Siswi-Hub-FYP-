<x-app-layout>
    <div class="container-fluid px-0">

        {{-- Header --}}
        <div class="d-flex align-items-center justify-content-between mb-4 gap-3 flex-wrap">
            <div>
                <h4 class="fw-800 mb-0" style="color: var(--text-primary);">Account Settings</h4>
                <p class="mb-0 mt-1" style="color: var(--text-muted); font-size:.85rem;">
                    Manage your profile information and security settings.
                </p>
            </div>
        </div>

        @if(session('success'))
            <div class="d-flex align-items-center gap-2 mb-4 px-3 py-2 rounded-3"
                style="background:#d1fae5; color:#065f46; border-left:4px solid #22c55e;">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        @endif

        {{-- Profile Picture --}}
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h5 class="content-card-title mb-1">Profile Picture</h5>
                <p class="text-muted small mb-0">Upload a photo to personalize your account.</p>
            </div>
            <div class="content-card-body p-4">
                <div class="d-flex align-items-center gap-4 flex-wrap">
                    {{-- Avatar Display --}}
                    <div style="position:relative; width:100px; height:100px; flex-shrink:0;">
                        @if(Auth::user()->avatar)
                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Profile Picture"
                                id="avatarPreview"
                                style="width:100px; height:100px; border-radius:50%; object-fit:cover; border:3px solid var(--border); box-shadow:0 4px 12px rgba(0,0,0,.1);">
                        @else
                            <div id="avatarPreview" class="d-flex align-items-center justify-content-center"
                                style="width:100px; height:100px; border-radius:50%; background:linear-gradient(135deg,#818cf8,#6366f1); color:#fff; font-size:2.2rem; font-weight:700; border:3px solid var(--border); box-shadow:0 4px 12px rgba(0,0,0,.1);">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    {{-- Upload Form --}}
                    <form method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" id="avatarForm">
                        @csrf
                        <div class="mb-2">
                            <label class="btn btn-outline-primary btn-sm fw-bold" for="avatarInput" style="cursor:pointer; border-radius:var(--radius-sm);">
                                <i class="bi bi-camera-fill me-1"></i>
                                {{ Auth::user()->avatar ? 'Change Photo' : 'Upload Photo' }}
                                <input type="file" name="avatar" id="avatarInput" accept="image/jpeg,image/png,image/webp" class="d-none">
                            </label>
                            @if(Auth::user()->avatar)
                                <form method="POST" action="{{ route('profile.avatar.delete') }}" class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to remove your profile picture?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm fw-bold ms-1" style="border-radius:var(--radius-sm);">
                                        <i class="bi bi-trash3 me-1"></i>Remove Photo
                                    </button>
                                </form>
                            @endif
                        </div>
                        <p class="text-muted mb-2" style="font-size:.78rem;">JPG, PNG, WEBP — Max 5MB</p>
                        @error('avatar')<div class="small text-danger">{{ $message }}</div>@enderror
                        <button type="submit" class="btn btn-primary btn-sm fw-bold" id="avatarSubmitBtn" style="display:none; border-radius:var(--radius-sm);">
                            <i class="bi bi-check-lg me-1"></i>Save Photo
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Profile Information --}}
            <div class="col-lg-6">
                <div class="content-card h-100">
                    <div class="content-card-header">
                        <h5 class="content-card-title mb-1">Profile Information</h5>
                        <p class="text-muted small mb-0">Update your account's profile information and email address.
                        </p>
                    </div>
                    <div class="content-card-body p-4">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>

            {{-- Update Password --}}
            <div class="col-lg-6">
                <div class="content-card h-100">
                    <div class="content-card-header">
                        <h5 class="content-card-title mb-1">Update Password</h5>
                        <p class="text-muted small mb-0">Ensure your account is using a long, random password to stay
                            secure.</p>
                    </div>
                    <div class="content-card-body p-4">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            {{-- Two Factor Authentication --}}
            <div class="col-lg-6">
                <div class="content-card h-100">
                    <div class="content-card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="content-card-title mb-1"><i class="bi bi-shield-lock me-2"
                                    style="color: var(--purple-main);"></i>Two-Factor Authentication</h5>
                            <p class="text-muted small mb-0">Add an extra layer of security to your account.</p>
                        </div>
                        <a href="{{ route('two-factor.setup') }}" class="btn-outline-purple"
                            style="padding: 0.4rem 0.8rem; font-size: 0.8rem; border-radius: var(--radius-sm);">
                            @if(Auth::user()->hasTwoFactorEnabled())
                                <i class="bi bi-gear me-1"></i> Manage
                            @else
                                <i class="bi bi-plus me-1"></i> Enable
                            @endif
                        </a>
                    </div>
                    <div class="content-card-body p-4">
                        @if(Auth::user()->hasTwoFactorEnabled())
                            <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3"
                                style="background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46;">
                                <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                                <span class="fw-500" style="font-size:0.9rem;">Enabled. Your account is protected.</span>
                            </div>
                        @else
                            <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3"
                                style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b;">
                                <i class="bi bi-x-circle-fill fs-5 text-danger"></i>
                                <span class="fw-500" style="font-size:0.9rem;">Disabled. We recommend enabling 2FA.</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Browser Sessions --}}
            <div class="col-lg-6">
                <div class="content-card h-100">
                    <div class="content-card-header">
                        <h5 class="content-card-title mb-1">Browser Sessions</h5>
                        <p class="text-muted small mb-0">Manage and log out your active sessions on other browsers and
                            devices.</p>
                    </div>
                    <div class="content-card-body p-4">
                        @include('profile.partials.browser-sessions', ['sessions' => $sessions ?? []])
                    </div>
                </div>
            </div>

            {{-- Delete Account --}}
            <div class="col-12">
                <div class="content-card border-danger" style="border-width: 1px;">
                    <div class="content-card-header">
                        <h5 class="content-card-title text-danger mb-1">Delete Account</h5>
                        <p class="text-muted small mb-0">Once your account is deleted, all of its resources and data
                            will be permanently deleted.</p>
                    </div>
                    <div class="content-card-body p-4">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const avatarInput = document.getElementById('avatarInput');
            const avatarSubmitBtn = document.getElementById('avatarSubmitBtn');
            const avatarPreview = document.getElementById('avatarPreview');

            if (avatarInput) {
                avatarInput.addEventListener('change', function () {
                    if (this.files && this.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            // Replace preview with image
                            const container = avatarPreview.parentElement;
                            let img = container.querySelector('img#avatarPreview');
                            if (!img) {
                                img = document.createElement('img');
                                img.id = 'avatarPreview';
                                img.style = 'width:100px; height:100px; border-radius:50%; object-fit:cover; border:3px solid var(--border); box-shadow:0 4px 12px rgba(0,0,0,.1);';
                                container.innerHTML = '';
                                container.appendChild(img);
                            }
                            img.src = e.target.result;
                            img.alt = 'New avatar preview';
                        };
                        reader.readAsDataURL(this.files[0]);
                        avatarSubmitBtn.style.display = 'inline-flex';
                    }
                });
            }
        });
    </script>
</x-app-layout>