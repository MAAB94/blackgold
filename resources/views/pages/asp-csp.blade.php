@extends('layouts.app')

@section('title', 'ASP and CSP Exam Preparation | Black Gold Consultants')
@section('description', 'Prepare for the BCSP Associate Safety Professional (ASP) and Certified Safety Professional (CSP) exams with Black Gold Consultants. Eligibility, exam format, HSE and ISO courses, delivered face to face, online or blended.')

@php
    $waCourse = 'Hello Black Gold Consultants, I would like details about the ASP / CSP exam preparation course.';
@endphp

@section('content')
@include('partials.page-hero', [
    'crumbs' => ['Training', 'ASP / CSP Exam Preparation'],
    'eyebrow' => 'Safety Training',
    'title' => '<span class="gold">ASP and CSP</span> Exam Preparation',
    'lead' => 'Prepare for the BCSP Associate Safety Professional (ASP) and Certified Safety Professional (CSP) exams with a CSP-certified trainer.',
    'actions' => '<a href="https://wa.me/'.$site['contacts']['pakistan']['whatsapp'].'?text='.rawurlencode($waCourse).'" class="btn btn--gold" target="_blank" rel="noopener">Enquire about the course</a><a href="#eligibility" class="btn btn--ghost">Check eligibility</a>',
])

{{-- WHY CSP --}}
<section class="section" id="training-asp-csp">
    <div class="container split">
        <div>
            <p class="eyebrow">About the CSP</p>
            <h2 class="section__title">The benchmark credential for safety professionals</h2>
            <p>BCSP awards the CSP to people who have shown their competency and who work full time in roles where at least half of their duties involve developing safety programmes and assessing risk.</p>
            <p>The ASP is usually the first step: it confirms your knowledge of core safety science and opens the path to the CSP.</p>
            <p class="note">Exam pathways and prerequisites remain subject to BCSP's current eligibility rules.</p>
        </div>
        <div class="why">
            <h3>Why earn the CSP</h3>
            <ul>
                <li><x-icon name="check"/><span>Qualify for a new position</span></li>
                <li><x-icon name="check"/><span>Advance in your current organisation</span></li>
                <li><x-icon name="check"/><span>Start or grow a private safety practice</span></li>
                <li><x-icon name="check"/><span>Improve your chances of leadership roles</span></li>
                <li><x-icon name="check"/><span>Support career progression and compensation potential</span></li>
            </ul>
        </div>
    </div>
</section>

{{-- ELIGIBILITY --}}
<section class="section section--muted" id="eligibility">
    <div class="container">
        <div class="section__head">
            <p class="eyebrow">Eligibility</p>
            <h2 class="section__title">Who can sit the exams</h2>
        </div>
        <div class="compare">
            <article class="compare__card">
                <span class="compare__tag">ASP</span>
                <h3>Associate Safety Professional</h3>
                <p>A bachelor's degree or higher in any field from an accredited institution.</p>
                <p class="note">Degrees earned outside the US must be evaluated for US equivalency by a NACES-member evaluator approved by BCSP.</p>
                <h4 class="compare__sub">Key notes</h4>
                <ul class="ticks">
                    <li><x-icon name="check"/> Ideal starting point before the CSP if you are building core safety science depth.</li>
                    <li><x-icon name="check"/> Can be taken alongside full-time work, subject to BCSP scheduling and rules.</li>
                    <li><x-icon name="check"/> Foreign credentials must clear approved equivalency checks before exam registration.</li>
                </ul>
            </article>
            <article class="compare__card compare__card--accent">
                <span class="compare__tag">CSP</span>
                <h3>Certified Safety Professional</h3>
                <p>Four years of professional safety experience that meets all of these conditions:</p>
                <ul class="ticks">
                    <li><x-icon name="check"/> Safety is your primary job function, not a collateral duty.</li>
                    <li><x-icon name="check"/> Your main responsibility is preventing harm to people, property, or the environment, not only responding to incidents.</li>
                    <li><x-icon name="check"/> Safety makes up at least 50% of your duties. Full time means at least 35 hours a week; part-time experience counts at about 900 hours a year.</li>
                    <li><x-icon name="check"/> The role covers a broad range of hazards and the skills to recognise, evaluate, and control them.</li>
                    <li><x-icon name="check"/> It is professional level, so others rely on your hazard identification, evaluation, and control.</li>
                </ul>
            </article>
        </div>
        <p class="note note--center">Exact degree accreditation, exemptions, and experience rules remain subject to BCSP's current eligibility criteria. Check <a href="https://www.bcsp.org" target="_blank" rel="noopener">bcsp.org</a> before you apply.</p>
    </div>
</section>

{{-- EXAM --}}
<section class="section section--dark">
    <div class="container">
        <div class="section__head">
            <p class="eyebrow">The exam</p>
            <h2 class="section__title">Exam at a glance</h2>
            <p class="section__sub">The figures and chart below describe the ASP exam. For the CSP, see the current CSP blueprint on <a href="https://www.bcsp.org" target="_blank" rel="noopener">bcsp.org</a>.</p>
        </div>
        <div class="facts">
            <div><x-icon name="clock"/><strong>5.5 hours</strong><span>Exam duration, after a short tutorial</span></div>
            <div><x-icon name="search"/><strong>Computer based</strong><span>One question on screen at a time</span></div>
            <div><x-icon name="clipboard"/><strong>Mark and review</strong><span>Skip, flag and change answers before you finish</span></div>
            <div><x-icon name="shield"/><strong>Closed book</strong><span>No external references allowed</span></div>
            <div><x-icon name="award"/><strong>Same-day result</strong><span>Given at the test centre before you leave</span></div>
            <div><x-icon name="globe"/><strong>Pearson VUE</strong><span>Check the candidate brochure on <a href="https://www.bcsp.org" target="_blank" rel="noopener">bcsp.org</a></span></div>
        </div>

        <h3 class="sub-title">ASP exam domains</h3>
        <div class="domains">
            <div><span>Domain 1</span><strong>Mathematical Calculations</strong><em>10%</em><i style="--w:10"></i></div>
            <div><span>Domain 2</span><strong>Safety Programs and Concepts</strong><em>25%</em><i style="--w:25"></i></div>
            <div><span>Domain 3</span><strong>Ergonomics</strong><em>8%</em><i style="--w:8"></i></div>
            <div><span>Domain 4</span><strong>Fire Prevention and Protection</strong><em>12%</em><i style="--w:12"></i></div>
            <div><span>Domain 5</span><strong>Emergency Preparedness and Response</strong><em>10%</em><i style="--w:10"></i></div>
            <div><span>Domain 6</span><strong>Industrial Hygiene and Occupational Health</strong><em>12%</em><i style="--w:12"></i></div>
            <div><span>Domain 7</span><strong>Environmental Management</strong><em>7%</em><i style="--w:7"></i></div>
            <div><span>Domain 8</span><strong>Training, Education, and Communication</strong><em>11%</em><i style="--w:11"></i></div>
            <div><span>Domain 9</span><strong>Legal</strong><em>5%</em><i style="--w:5"></i></div>
        </div>
        <p class="note note--dark">Domain titles, blueprint coverage, and percentage weights follow the current BCSP ASP blueprint (version 2024.04.24) and are provided for study orientation only. They remain subject to BCSP updates; verify the current ASP examination blueprint and exact weightings at <a href="https://www.bcsp.org" target="_blank" rel="noopener">bcsp.org</a>.</p>
    </div>
</section>

{{-- OTHER TRAINING --}}
<section class="section" id="courses">
    <div class="container">
        <div class="section__head">
            <p class="eyebrow">More training</p>
            <h2 class="section__title">HSE and ISO courses</h2>
            <p class="section__sub">Delivered face to face at your premises, online, or blended.</p>
        </div>
        <div class="roles roles--3">
            <article class="role" id="training-hse">
                <h3><x-icon name="shield"/> HSE Training &amp; Field Safety</h3>
                <ul><li>Work at Height</li><li>Confined Space and Rescue</li><li>Permit to Work: issuer, receiver, and authoriser roles</li><li>Lockout / Tagout (LOTO)</li><li>Gas Testing / Authorised Gas Tester (AGT)</li><li>H₂S Safety and SCBA</li><li>Hot Work</li><li>Electrical Safety</li><li>Scaffolding, and Lifting and Rigging</li><li>Fire Fighter</li><li>ECITB and AOSH UK courses</li></ul>
            </article>
            <article class="role">
                <h3><x-icon name="award"/> UK Qualifications &amp; Highfield Awards</h3>
                <ul><li>NEBOSH IGC Level 3 (UK)</li><li>IOSH Managing Safely (UK)</li><li>First Aid at Work (Level 2)</li><li>Emergency First Aid, CPR, and Defibrillation</li><li>Basic Life Support</li><li>Fire Safety (Level 2 / 3)</li><li>Risk Assessment</li><li>Accident and Incident Investigation</li><li>Train the Trainer, including Scaffolding and Rigging</li></ul>
            </article>
            <article class="role" id="training-iso">
                <h3><x-icon name="clipboard"/> ISO Training &amp; Lead Auditors</h3>
                <ul><li>ISO 9001 (QMS)</li><li>ISO 14001 (EMS)</li><li>ISO 45001 (OH&amp;S)</li><li>ISO 22000 (FSMS)</li><li>Lead, internal, and IRCA auditor tracks</li></ul>
                <p class="role__note">Technical standards awareness: ISO 17842, ISO 17479, and ISO 15871.</p>
            </article>
            <article class="role" id="training-pmp">
                <h3><x-icon name="briefcase"/> PMP&reg; &amp; Leadership Programmes</h3>
                <ul><li>PMI PMP&reg; exam preparation</li><li>PMI RMP&reg; (Risk Management Professional)</li><li>CFM (Certified Facility Manager)</li><li>OTHM Level 3 / 6 / 7 diplomas</li><li>NVQ Level 3 (UK)</li><li>Qualifi diplomas</li><li>Documents Controller (UK)</li><li>International Diploma in Safety Engineering</li></ul>
                <p class="role__note"><a href="{{ route('training.pmp') }}">PMP&reg; Exam Preparation details &rarr;</a></p>
            </article>
            <article class="role" id="training-inspections">
                <h3><x-icon name="search"/> Equipment Inspection &amp; Operator Assessment</h3>
                <ul><li>Lifting equipment inspection</li><li>Heavy-equipment inspection</li><li>Practical operator assessments (cranes, forklifts, and earth-moving plant)</li><li>Rigger and banksman competency assessment</li></ul>
            </article>
            <article class="role">
                <h3><x-icon name="globe"/> OSHA &amp; OSHAcademy (US standards)</h3>
                <ul><li>OSHA in Construction</li><li>OSHA in General Industry</li><li>OSHAcademy (USA)</li></ul>
            </article>
        </div>
        <p class="note note--center">Regional regulatory awareness is also available, including OSHAD SF (Abu Dhabi). Accredited qualifications are delivered with, and awarded by, the relevant approved centres and awarding bodies.</p>
    </div>
</section>

{{-- TRAINER --}}
<section class="section section--muted">
    <div class="container alliance">
        <div class="alliance__badge">
            <span>Your trainer</span>
            <strong>CSP</strong>
            <em class="alliance__divider" aria-hidden="true"></em>
            <strong>IOSH Level 3</strong>
            <small class="alliance__summary">Certified HSE trainer &amp; practitioner</small>
        </div>
        <div>
            <p class="eyebrow">Trainer credentials</p>
            <h2 class="section__title">Taught by a certified practitioner</h2>
            <ul class="ticks">
                <li><x-icon name="check"/> Certified Safety Professional (CSP), BCSP, USA</li>
                <li><x-icon name="check"/> Level 3 Train the Trainer, IOSH, UK</li>
                <li><x-icon name="check"/> International Level 3 Award in Emergency First Aid at Work</li>
                <li><x-icon name="check"/> Hands-on site HSE experience across international construction and energy projects</li>
            </ul>
        </div>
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
