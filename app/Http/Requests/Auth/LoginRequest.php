<?php

namespace App\Http\Requests\Auth;

use App\Models\Perusahaan;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'token' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // Ambil perusahaan berdasarkan token
        $perusahaan = Perusahaan::where('token', $this->string('token'))->first();

        // Cek perusahaan ada dan punya user
        if (! $perusahaan || ! $perusahaan->user) {
            RateLimiter::hit($this->throttleKey());

            throw \Illuminate\Validation\ValidationException::withMessages([
                'token' => 'Token salah atau  belum terdaftar.',
            ]);
        }

        // Cek password dari user terkait perusahaan
        if (! \Illuminate\Support\Facades\Hash::check($this->string('password'), $perusahaan->user->password)) {
            RateLimiter::hit($this->throttleKey());

            throw \Illuminate\Validation\ValidationException::withMessages([
                'password' => 'ID salah.',
            ]);
        }

        // Login user terkait perusahaan
        Auth::login($perusahaan->user, $this->boolean('remember'));

        RateLimiter::clear($this->throttleKey());
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'token' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('token')) . '|' . $this->ip());
    }
}
