<?php

namespace App\Http\Controllers;

use App\Models\ManpowerRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Mail\NewManpowerRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ManpowerRequestController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // Honeypot: bots fill hidden fields, people don't.
        if ($request->filled('website')) {
            return redirect()->to(route('home').'#request-manpower');
        }

        $data = $request->validateWithBag('manpower', [
            'company_name' => ['required', 'string', 'max:150'],
            'contact_person' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:60'],
            'industry' => ['nullable', 'string', 'max:60'],
            'service_scope' => ['nullable', 'array'],
            'service_scope.*' => [\Illuminate\Validation\Rule::in(config('blackgold.service_scopes'))],
            'positions' => ['required', 'string', 'max:255'],
            'headcount' => ['nullable', 'integer', 'min:1', 'max:5000'],
            'start_date' => ['nullable', 'date', 'after_or_equal:today'],
            'message' => ['nullable', 'string', 'max:2000'],
            'consent' => ['accepted'],
        ], [
            'consent.accepted' => 'We need your consent before we can process your request.',
        ]);

        $manpowerRequest = ManpowerRequest::create([
            ...collect($data)->except('consent')->all(),
            'consent' => true,
            'consent_at' => now(),
            'consent_ip' => $request->ip(),
            'consent_version' => config('blackgold.privacy_version'),
        ]);

        Log::info('New manpower request', ['id' => $manpowerRequest->id, 'company' => $data['company_name']]);

        // Email the office. A mail failure is logged but never loses the submission, which is already saved.
        try {
            Mail::to(config('blackgold.notify_email'))->send(new NewManpowerRequest($manpowerRequest));
        } catch (\Throwable $e) {
            Log::error('Could not email NewManpowerRequest', ['id' => $manpowerRequest->id, 'error' => $e->getMessage()]);
        }

        return redirect()->to(route('home').'#request-manpower')
            ->with('manpower_ref', 'Request #'.$manpowerRequest->id)
            ->with('manpower_success', 'Thank you. Your manpower request has been received and our team will contact you within one working day.');
    }
}
