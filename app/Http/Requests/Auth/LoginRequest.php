<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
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
     * @return array<string, ValidationRule|array<mixed>|string>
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
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            $this->incrementAttempts();

            $attemptsKey = 'login_attempts:'.$this->throttleKey();
            $attempts = Cache::get($attemptsKey, 1);
            $remaining = 3 - $attempts;

            throw ValidationException::withMessages([
                'email' => $remaining > 0
                    ? "Invalid credentials. You have only {$remaining} attempt".($remaining !== 1 ? 's' : '').' remaining before lockout.'
                    : trans('auth.failed'),
            ]);
        }

        $this->clearRateLimit();
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        $lockoutKey = 'login_lockout:'.$this->throttleKey();
        $lockoutCycleKey = 'login_lockout_cycle:'.$this->throttleKey();

        if (Cache::has($lockoutKey)) {
            event(new Lockout($this));

            $seconds = Cache::get($lockoutKey);
            $cycle = Cache::get($lockoutCycleKey, 1);

            $nextLockout = ($cycle + 1) * 5;

            throw ValidationException::withMessages([
                'email' => "Too many failed attempts. Please try again in {$seconds} seconds. (Lockout #{$cycle} - next lockout will be {$nextLockout} minutes)",
            ]);
        }

        $attemptsKey = 'login_attempts:'.$this->throttleKey();
        $attempts = Cache::get($attemptsKey, 0);

        if ($attempts >= 3) {
            $cycle = Cache::get($lockoutCycleKey, 0) + 1;
            $lockoutMinutes = $cycle * 5;
            $lockoutSeconds = $lockoutMinutes * 60;

            Cache::put($lockoutKey, $lockoutSeconds, now()->addSeconds($lockoutSeconds));
            Cache::put($lockoutCycleKey, $cycle);
            Cache::forget($attemptsKey);

            event(new Lockout($this));

            $nextLockout = ($cycle + 1) * 5;

            throw ValidationException::withMessages([
                'email' => "Too many failed attempts. Please try again in {$lockoutMinutes} minutes. (Lockout #{$cycle} - next lockout will be {$nextLockout} minutes)",
            ]);
        }
    }

    /**
     * Increment the failed login attempts.
     */
    protected function incrementAttempts(): void
    {
        $attemptsKey = 'login_attempts:'.$this->throttleKey();

        $attempts = Cache::get($attemptsKey, 0);
        Cache::put($attemptsKey, $attempts + 1, now()->addMinutes(5));
    }

    /**
     * Clear all rate limiting data on successful login.
     */
    protected function clearRateLimit(): void
    {
        $throttleKey = $this->throttleKey();

        Cache::forget('login_attempts:'.$throttleKey);
        Cache::forget('login_lockout:'.$throttleKey);
        Cache::forget('login_lockout_cycle:'.$throttleKey);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
