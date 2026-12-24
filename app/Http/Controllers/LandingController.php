<?php

namespace App\Http\Controllers;

use App\Mail\DemoInquiryMail;
use App\Models\ContactInquiry;
use App\Rules\TurnstileRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        return view('landing');
    }

    public function zorviDemo(): View
    {
        return view('zorvi-x1');
    }

    public function submitInquiry(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'company' => ['nullable', 'string', 'max:160'],
            'facility_count' => ['nullable', 'string', 'max:60'],
            'message' => ['required', 'string', 'max:2000'],
            'cf-turnstile-response' => [new TurnstileRule()],
        ]);

        $inquiry = ContactInquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'company' => $validated['company'] ?? null,
            'facility_count' => $validated['facility_count'] ?? null,
            'message' => $validated['message'],
            'ip_address' => $request->ip(),
        ]);

        try {
            $recipient = config('mail.from.address') ?: 'hello@zorviga.net';
            Mail::to($recipient)->send(new DemoInquiryMail($inquiry));
        } catch (\Throwable $e) {
            Log::warning('Demo inquiry email failed to send: ' . $e->getMessage());
        }

        return redirect()
            ->to(route('home') . '#contact')
            ->with('inquiry_success', 'Thank you, ' . $validated['name'] . '. Your Zorviga demo inquiry has been recorded. Our quality engineering team will reach out to ' . $validated['email'] . ' shortly.');
    }
}
