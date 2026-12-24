<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class TurnstileRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $secret = config('services.turnstile.secret_key');

        // Allow local/CI submissions when Turnstile keys are not configured yet.
        if (blank($secret)) {
            return;
        }

        if (blank($value) || ! is_string($value)) {
            $fail('Please complete the Cloudflare Turnstile security verification.');

            return;
        }

        $response = Http::asForm()
            ->timeout(10)
            ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => $secret,
                'response' => $value,
                'remoteip' => request()->ip(),
            ]);

        if (! $response->successful() || ! $response->json('success')) {
            $fail('Cloudflare Turnstile verification failed. Please try again.');
        }
    }
}
