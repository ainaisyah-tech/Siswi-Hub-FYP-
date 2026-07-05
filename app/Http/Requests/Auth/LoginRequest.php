<?php

namespace App\Http\Requests\Auth;

use App\Helpers\AuditLogger;
use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // Check if account is locked (by failed attempts)
        $user = User::where('email', $this->string('email'))->first();
        if ($user && $user->locked_at !== null) {
            throw ValidationException::withMessages([
                'email' => 'Your account has been locked due to too many failed login attempts. Please contact your administrator to unlock it.',
            ]);
        }

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            // Increment failed attempts on the user record
            if ($user) {
                $user->failed_login_attempts = ($user->failed_login_attempts ?? 0) + 1;

                if ($user->failed_login_attempts >= 3) {
                    $user->locked_at = now();

                    // Record a security event so HEPA can see it in the audit logs
                    AuditLogger::recordSystem(
                        action: 'Account Locked',
                        module: 'Security',
                        description: "Account for {$user->name} ({$user->email}) was locked after 3 consecutive failed login attempts.",
                        actorName: $user->name,
                        actorRole: $user->role,
                        actorId: $user->id
                    );
                }

                $user->saveQuietly();
            }

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        // On success — reset failed attempts counter
        if ($user) {
            $user->failed_login_attempts = 0;
            $user->saveQuietly();
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
