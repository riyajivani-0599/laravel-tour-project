<?php

namespace App\Http\Requests;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:50'],
            'password' => ['required', 'max:50'],
        ];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        Auth::guard('web')->attempt($this->only('email', 'password'), $this->boolean('remember'))
            ?: $this->handleFailedLogin();

        RateLimiter::clear($this->throttleKey());
    }

    protected function handleFailedLogin(): void
    {
        RateLimiter::hit($this->throttleKey());

        session()->flash('swal_error', 'Invalid email username or password.');

        throw ValidationException::withMessages([
            'email' => trans('auth.failed'),
        ]);
    }

    public function ensureIsNotRateLimited(): void
    {
        RateLimiter::tooManyAttempts($this->throttleKey(), 3) && $this->handleLockout();
    }

    protected function handleLockout(): void
    {
        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        session()->flash('swal_error', "Too many login attempts. Please try again in {$seconds} seconds.");

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->input('email')) . '|' . $this->ip());
    }
}