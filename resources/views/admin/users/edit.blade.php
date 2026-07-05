<x-app-layout>
    <div class="container-fluid px-0">
        <div class="d-flex align-items-center justify-content-between mb-4 gap-3 flex-wrap">
            <div>
                <a href="{{ $user->isWarden() ? route('admin.wardens') : route('admin.students') }}" class="btn btn-outline-secondary btn-sm mb-2">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
                <h4 class="fw-800 mb-0" style="color: var(--text-primary);">Edit {{ ucfirst($user->role) }}</h4>
                <p class="mb-0 mt-1" style="color: var(--text-muted); font-size:.85rem;">
                    Editing details for <strong>{{ $user->name }}</strong>
                </p>
            </div>
        </div>

        <div class="content-card" style="max-width: 800px; margin: 0 auto;">
            <div class="content-card-header text-center" style="background: var(--bg-main);">
                <h5 class="content-card-title fw-bold mb-0">{{ ucfirst($user->role) }} Details</h5>
            </div>
            <div class="content-card-body" style="padding: 2.5rem;">
                <form method="POST" action="{{ route('admin.users.update', $user) }}" id="editUserForm">
                    @csrf
                    @method('PUT')

                    <div class="row g-4 mb-4">
                        <!-- Name -->
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-bold" style="font-size:.85rem;">Name *</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                            @error('name')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-bold" style="font-size:.85rem;">Email *</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                            @error('email')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        <!-- Phone -->
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-bold" style="font-size:.85rem;">Phone</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                            @error('phone')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>

                        @if($user->isStudent())
                            <!-- Student ID -->
                            <div class="col-md-6">
                                <label for="student_id" class="form-label fw-bold" style="font-size:.85rem;">Student ID *</label>
                                <input type="text" name="student_id" id="student_id" value="{{ old('student_id', $user->student_id) }}" class="form-control" required>
                                @error('student_id')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                            </div>

                            <!-- Block / Level / Room -->
                            <div class="col-md-4">
                                <label for="block" class="form-label fw-bold" style="font-size:.85rem;">Block *</label>
                                <select name="block" id="block" class="form-select" required>
                                    @foreach(['A', 'B', 'C', 'D'] as $b)
                                        <option value="{{ $b }}" {{ old('block', $user->block) == $b ? 'selected' : '' }}>Block {{ $b }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="room_level" class="form-label fw-bold" style="font-size:.85rem;">Level *</label>
                                <select name="room_level" id="room_level" class="form-select" required>
                                    @foreach(['1', '2', '3', '4', '5'] as $l)
                                        <option value="{{ $l }}" {{ old('room_level', $user->room_level) == $l ? 'selected' : '' }}>Level {{ $l }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="room" class="form-label fw-bold" style="font-size:.85rem;">Room *</label>
                                <input type="text" name="room" id="room" value="{{ old('room', $user->room) }}" class="form-control" required>
                            </div>
                        @endif

                        <!-- Password (Optional) -->
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-bold" style="font-size:.85rem;">
                                New Password <span class="fw-normal text-muted">(leave blank to keep)</span>
                            </label>
                            <input type="password" name="password" id="password" class="form-control">
                            @error('password')<div class="small text-danger mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-bold" style="font-size:.85rem;">Confirm Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <div class="text-center mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary px-5 py-2 fw-bold" style="border-radius: var(--radius-md);">
                            <i class="bi bi-pencil-square me-1"></i>Update {{ ucfirst($user->role) }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>