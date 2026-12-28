<?php

namespace App\Http\Controllers;

use App\Models\CvSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Mail\NewCvSubmission;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CvSubmissionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return redirect()->to(route('home').'#submit-cv');
        }

        $data = $request->validateWithBag('cv', [
            'job_opening_id' => ['nullable', 'integer', 'exists:job_openings,id'],
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'trade' => ['required', 'string', 'max:120'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:50'],
            'preferred_country' => ['nullable', 'string', 'max:60'],
            'availability' => ['nullable', 'string', 'max:120'],
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'consent' => ['accepted'],
            'consent_share' => ['accepted'],
        ], [
            'cv.mimes' => 'Please upload your CV as a PDF or Word file.',
            'cv.max' => 'Your CV must be 10 MB or smaller. Please compress the PDF or upload your CV and key certificates only.',
            'consent.accepted' => 'We need your consent before we can process your application.',
            'consent_share.accepted' => 'We need your consent to share your CV with employers.',
        ]);

        // Stored on the private "local" disk (storage/app/private), not publicly reachable.
        $path = $request->file('cv')->store('cvs', 'local');

        $submission = CvSubmission::create([
            ...collect($data)->except(['cv', 'consent', 'consent_share'])->all(),
            'cv_path' => $path,
            'consent' => true,
            'consent_share' => true,
            'consent_at' => now(),
            'consent_ip' => $request->ip(),
            'consent_version' => config('blackgold.privacy_version'),
        ]);

        Log::info('New CV submission', ['id' => $submission->id, 'trade' => $data['trade']]);

        // Email the office. A mail failure is logged but never loses the submission, which is already saved.
        try {
            Mail::to(config('blackgold.notify_email'))->send(new NewCvSubmission($submission));
        } catch (\Throwable $e) {
            Log::error('Could not email NewCvSubmission', ['id' => $submission->id, 'error' => $e->getMessage()]);
        }

        return redirect()->to(route('home').'#submit-cv')
            ->with('cv_ref', 'CV #'.$submission->id)
            ->with('cv_success', 'Thank you. Your CV has been received. Our recruiters will contact you if your profile matches an opening.');
    }
}
