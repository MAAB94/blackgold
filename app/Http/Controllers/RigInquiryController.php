<?php

namespace App\Http\Controllers;

use App\Mail\NewRigInquiry;
use App\Models\RigInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

/** The two forms of the Rig Hub's inquiry desk. */
class RigInquiryController extends Controller
{
    /** Form A: a contractor lists an idle or stacked rig. */
    public function owner(Request $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return $this->back('owner');
        }

        $hub = config('bg-rig-hub');
        $data = $request->validateWithBag('owner', [
            ...$this->common(),
            'location' => ['required', 'string', 'max:150'],
            'rig_type' => ['required', Rule::in($hub['rig_types'])],
            'hp_rating' => ['required', Rule::in($hub['hp_ratings'])],
            'rig_status' => ['required', Rule::in($hub['owner_statuses'])],
            'mobilization_date' => ['nullable', 'date'],
            'spec_sheet' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ], $this->messages() + [
            'spec_sheet.mimes' => 'Please upload the spec sheet as a PDF.',
            'spec_sheet.max' => 'The spec sheet must be 10 MB or smaller.',
        ]);

        // Private "local" disk (storage/app/private): never publicly reachable.
        $path = $request->file('spec_sheet')?->store('rig-specs', 'local');

        return $this->save('owner', collect($data)->except('spec_sheet')->all() + ['spec_path' => $path], $request);
    }

    /** Form B: an operator asks for a rig. */
    public function charter(Request $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return $this->back('charter');
        }

        $hub = config('bg-rig-hub');
        $data = $request->validateWithBag('charter', [
            ...$this->common(),
            'rig_ref' => ['nullable', 'string', 'max:30'],
            'location' => ['nullable', 'string', 'max:150'],
            'rig_type' => ['required', Rule::in($hub['rig_types'])],
            'hp_rating' => ['nullable', Rule::in($hub['hp_ratings'])],
            'depth_rating' => ['nullable', 'string', 'max:60'],
            'spud_window' => ['required', 'string', 'max:120'],
            'contract_duration' => ['nullable', 'string', 'max:120'],
            'services' => ['nullable', 'array'],
            'services.*' => [Rule::in($hub['extra_services'])],
        ], $this->messages());

        return $this->save('charter', $data, $request);
    }

    private function common(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:150'],
            'contact_person' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:60'],
            'message' => ['nullable', 'string', 'max:2000'],
            'consent' => ['accepted'],
        ];
    }

    private function messages(): array
    {
        return ['consent.accepted' => 'We need your consent before we can process your request.'];
    }

    private function save(string $type, array $data, Request $request): RedirectResponse
    {
        $inquiry = RigInquiry::create([
            ...collect($data)->except('consent')->all(),
            'type' => $type,
            'consent' => true,
            'consent_at' => now(),
            'consent_ip' => $request->ip(),
            'consent_version' => config('blackgold.privacy_version'),
        ]);

        Log::info('New rig inquiry', ['id' => $inquiry->id, 'type' => $type, 'company' => $inquiry->company_name]);

        // A mail failure is logged but never loses the inquiry, which is already saved.
        try {
            Mail::to(config('blackgold.notify_email'))->send(new NewRigInquiry($inquiry));
        } catch (\Throwable $e) {
            Log::error('Could not email NewRigInquiry', ['id' => $inquiry->id, 'error' => $e->getMessage()]);
        }

        return $this->back($type)->with($type.'_success', $type === 'owner'
            ? 'Thank you. Your rig has been received. Our desk will verify the details and confirm its anonymous listing within two working days.'
            : 'Thank you. Your charter requirement has been received. Our desk will match it against available rigs and reply within one working day.');
    }

    private function back(string $type): RedirectResponse
    {
        return redirect()->to(route('rig-hub').'#'.($type === 'owner' ? 'list-rig' : 'charter-rig'));
    }
}
