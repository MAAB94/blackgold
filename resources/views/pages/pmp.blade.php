@extends('layouts.app')

@section('title', 'PMP® Exam Preparation | Black Gold Consultants')
@section('description', 'Prepare for the PMI Project Management Professional (PMP®) exam with Black Gold Consultants: 32 hours of live, instructor-led training aligned with the PMBOK® Guide, with case studies, mock practice, and exam-technique coaching.')

@php
    $waCourse = 'Hello Black Gold Consultants, I would like details about the PMP exam preparation course.';
    $waUrl = 'https://wa.me/'.$site['contacts']['pakistan']['whatsapp'].'?text='.rawurlencode($waCourse);
@endphp

@section('content')
@include('partials.page-hero', [
    'crumbs' => ['Training', 'PMP® Exam Preparation'],
    'eyebrow' => 'Project Management Training',
    'title' => '<span class="gold">PMP&reg;</span> Exam Preparation',
    'lead' => 'Prepare for the Project Management Professional (PMP®) credential aligned with the PMBOK® Guide, Eighth Edition, with structured guidance, practical case studies, and live instruction.',
    'actions' => '<a href="'.$waUrl.'" class="btn btn--gold" target="_blank" rel="noopener">Enquire about the course</a><a href="#eligibility" class="btn btn--ghost">Check eligibility</a>',
])

{{-- ABOUT THE PMP --}}
<section class="section" id="training-pmp">
    <div class="container split split--stretch">
        <div>
            <p class="eyebrow">About the PMP</p>
            <h2 class="section__title">The benchmark credential for project leaders</h2>
            <p>PMI awards the PMP® to professionals who combine formal project management methodology with practical delivery across complex, multi-disciplinary initiatives.</p>
            <p>Structured preparation clarifies exam domains, process thinking, and scenario-based decision-making before you book your sitting.</p>
            <p class="note">Exam pathways, contact-hour requirements, and prerequisites remain subject to PMI's current rules.</p>
        </div>
        <div class="why">
            <h3>Why earn the PMP&reg;</h3>
            <ul>
                <li><x-icon name="check"/><span>Qualify for senior project, programme, and delivery roles</span></li>
                <li><x-icon name="check"/><span>Advance within your current organisation</span></li>
                <li><x-icon name="check"/><span>Standardise delivery across engineering, IT, and operations</span></li>
                <li><x-icon name="check"/><span>Strengthen stakeholder, schedule, and cost governance</span></li>
                <li><x-icon name="check"/><span>Support long-term career progression and credibility</span></li>
            </ul>
        </div>
    </div>
</section>

{{-- ELIGIBILITY --}}
<section class="section section--muted" id="eligibility">
    <div class="container">
        <div class="section__head">
            <p class="eyebrow">Eligibility</p>
            <h2 class="section__title">Who can sit the exam</h2>
        </div>
        <div class="compare compare--even">
            <article class="compare__card">
                <span class="compare__tag">Track A</span>
                <h3>Degree &amp; Track Overview</h3>
                <p>Degree-qualified candidates and experienced practitioners seeking formal PMP® alignment should verify current PMI education and experience thresholds prior to application.</p>
                <p class="note">Application audits, documentation formats, and equivalency checks are governed solely by PMI.</p>
                <h4 class="compare__sub">Key notes</h4>
                <ul class="ticks">
                    <li><x-icon name="check"/> Suitable for candidates building structured exam readiness alongside full-time work.</li>
                    <li><x-icon name="check"/> Contact-hour and audit rules are set solely by PMI.</li>
                    <li><x-icon name="check"/> Confirm current exam-fee and retake policies directly before registration.</li>
                </ul>
            </article>
            <article class="compare__card compare__card--accent">
                <span class="compare__tag">Track B</span>
                <h3>Experience &amp; Role Expectations</h3>
                <p>Practical project leadership experience that reflects accountable delivery across these areas:</p>
                <ul class="ticks">
                    <li><x-icon name="check"/> Leading or directing project tasks, schedules, budgets, and cross-functional teams.</li>
                    <li><x-icon name="check"/> Coordinating scope, risk, quality, and communications across project lifecycles.</li>
                    <li><x-icon name="check"/> Applying repeatable governance rather than ad hoc task tracking.</li>
                    <li><x-icon name="check"/> Supporting deliverables from initiation through handover and closure.</li>
                    <li><x-icon name="check"/> Operating ethically and professionally under PMI's code of conduct.</li>
                </ul>
            </article>
        </div>
        <p class="note note--center">Exact education, experience, and audit rules remain subject to PMI's current eligibility criteria. Check <a href="https://www.pmi.org" target="_blank" rel="noopener">pmi.org</a> before you apply.</p>
    </div>
</section>

{{-- PROGRAMME --}}
<section class="section section--dark">
    <div class="container">
        <div class="section__head">
            <p class="eyebrow">The programme</p>
            <h2 class="section__title">Course and exam at a glance</h2>
            <p class="section__sub">The summary below outlines the PMP® preparation format and core syllabus coverage. For official exam rules and current blueprints, see <a href="https://www.pmi.org" target="_blank" rel="noopener">pmi.org</a>.</p>
        </div>
        <div class="facts">
            <div><x-icon name="clock"/><strong>32 hours</strong><span>Instructor-led training, typically 4 hours a day over weekends</span></div>
            <div><x-icon name="file"/><strong>PMBOK&reg; 8th Edition</strong><span>Core reference and methodology alignment</span></div>
            <div><x-icon name="globe"/><strong>Live online</strong><span>Interactive sessions, Q&amp;A, and cohort discussions</span></div>
            <div><x-icon name="briefcase"/><strong>Case studies</strong><span>Real-world scenarios, templates, and delivery examples</span></div>
            <div><x-icon name="clipboard"/><strong>Mock practice</strong><span>Quizzes, pacing drills, and exam-technique guidance</span></div>
            <div><x-icon name="search"/><strong>PMI.org</strong><span>Verify the current blueprint, fees, and registration rules on <a href="https://www.pmi.org" target="_blank" rel="noopener">pmi.org</a></span></div>
        </div>

        <h3 class="sub-title">Core syllabus coverage</h3>
        <ul class="syllabus">
            <li><x-icon name="check"/> Project integration, scope, schedule, and time management</li>
            <li><x-icon name="check"/> Cost estimation, budgeting, quality, and resource management</li>
            <li><x-icon name="check"/> Communication, risk identification and analysis, procurement, and stakeholder engagement</li>
        </ul>

        <div class="delivery-note">
            <p><strong>Delivery &amp; fees:</strong> live online (Zoom) or bespoke corporate cohorts. Cohort dates, time zones, and fees (for example, USD 299 where applicable) are confirmed upon enquiry.</p>
            <div class="delivery-note__actions">
                <a href="{{ $waUrl }}" class="btn btn--gold" target="_blank" rel="noopener">Enquire about PMP&reg;</a>
                <a href="{{ route('home') }}#contact" class="btn btn--ghost">Download syllabus / request dates</a>
            </div>
        </div>
        <p class="note note--dark">PMP® and PMBOK® are registered trademarks of the Project Management Institute (PMI). Course schedules, fees, exam outlines, and prerequisites are subject to change; verify current official requirements at <a href="https://www.pmi.org" target="_blank" rel="noopener">pmi.org</a>.</p>
    </div>
</section>

@include('partials.cta', [
    'heading' => 'Ready to advance your career with globally recognised certifications?',
    'text' => 'Enquire about upcoming batches, fees, and schedules for ASP, CSP, PMP®, ISO, and HSE safety courses.',
    'primaryUrl' => route('home').'#contact',
    'primaryLabel' => 'Contact us',
    'waText' => $waCourse,
])
@endsection
