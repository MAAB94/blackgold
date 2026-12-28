@extends('layouts.app')

@section('title', 'ASP & CSP Exam Preparation in Pakistan | Black Gold Consultants')
@section('description', 'Prepare for the BCSP Associate Safety Professional (ASP) and Certified Safety Professional (CSP) exams with Black Gold Consultants. Eligibility, exam format, HSE and ISO courses, delivered face to face, online or blended.')

@php
    $waCourse = 'Hello Black Gold Consultants, I would like details about the ASP / CSP exam preparation course.';
@endphp

@section('content')
@include('partials.page-hero', [
    'crumbs' => ['Training', 'ASP / CSP Exam Preparation'],
    'eyebrow' => 'Safety Training',
    'title' => '<span class="gold">ASP and CSP</span> exam preparation',
    'lead' => 'Prepare for the Associate Safety Professional (ASP) and Certified Safety Professional (CSP) exams awarded by the Board of Certified Safety Professionals (BCSP), with a trainer who holds the CSP.',
    'actions' => '<a href="https://wa.me/'.$site['contacts']['pakistan']['whatsapp'].'?text='.rawurlencode($waCourse).'" class="btn btn--gold" target="_blank" rel="noopener">Enquire about the course</a><a href="#eligibility" class="btn btn--ghost">Check eligibility</a>',
])

{{-- WHY CSP --}}
<section class="section">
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
            </article>
            <article class="compare__card compare__card--accent">
                <span class="compare__tag">CSP</span>
                <h3>Certified Safety Professional</h3>
                <p>Four years of professional safety experience that meets all of these conditions:</p>
                <ul class="ticks">
                    <li><x-icon name="check"/> Safety is your primary job function, not a collateral duty.</li>
                    <li><x-icon name="check"/> Your main responsibility is preventing harm to people, property or the environment, not only responding to incidents.</li>
                    <li><x-icon name="check"/> Safety makes up at least 50% of your duties. Full time means at least 35 hours a week; part-time experience counts at about 900 hours a year.</li>
                    <li><x-icon name="check"/> The role covers a broad range of hazards and the skills to recognise, evaluate and control them.</li>
                    <li><x-icon name="check"/> It is professional level: others rely on your hazard identification, evaluation and control.</li>
                </ul>
            </article>
        </div>
        <p class="note note--center">Exact degree accreditation, exemptions and experience rules remain subject to BCSP's current eligibility criteria. Check <a href="https://www.bcsp.org" target="_blank" rel="noopener">bcsp.org</a> before you apply.</p>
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

        <h3 class="sub-title">Selected ASP exam domains</h3>
        <div class="domains">
            <div><span>Domain 1</span><strong>Advanced Science and Math</strong><em>7.4%</em><i style="--w:7.4"></i></div>
            <div><span>Domain 5</span><strong>Emergency Response Management</strong><em>9.57%</em><i style="--w:9.57"></i></div>
            <div><span>Domain 6</span><strong>Industrial Hygiene and Occupational Health</strong><em>12.59%</em><i style="--w:12.59"></i></div>
            <div><span>Domain 7</span><strong>Environmental Management</strong><em>8.68%</em><i style="--w:8.68"></i></div>
            <div><span>Domain 8</span><strong>Training, Education and Communication</strong><em>12.35%</em><i style="--w:12.35"></i></div>
        </div>
        <p class="note note--dark">Share of ASP exam questions per domain. See the current ASP blueprint on <a href="https://www.bcsp.org" target="_blank" rel="noopener">bcsp.org</a> for every domain.</p>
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
            <article class="role">
                <h3><x-icon name="cap"/> Qualifications &amp; Diplomas</h3>
                <ul><li>NEBOSH IGC Level 3 (UK)</li><li>OTHM Level 3 / 6 / 7</li><li>NVQ Level 3 (UK)</li><li>IOSH Managing Safely (UK)</li><li>Documents Controller (UK)</li><li>International Diploma in Safety Engineering</li></ul>
            </article>
            <article class="role">
                <h3><x-icon name="award"/> Highfield &amp; UK Accredited Awards</h3>
                <ul><li>First Aid at Work (Level 2)</li><li>Emergency First Aid, CPR and Defibrillation</li><li>Basic Life Support</li><li>Fire Safety (Level 2 / 3)</li><li>Train the Trainer</li><li>Risk Assessment</li><li>Accident and Incident Investigation</li></ul>
            </article>
            <article class="role">
                <h3><x-icon name="clipboard"/> ISO Auditor &amp; Management Systems</h3>
                <ul><li>ISO 9001 (QMS) lead and internal auditor</li><li>ISO 14001 (EMS) lead and internal auditor</li><li>ISO 45001 (OH&amp;S) lead and internal auditor</li><li>ISO 22000 (FSMS) lead and internal auditor</li></ul>
                <p class="role__note">Technical standards awareness: ISO 17842, ISO 17479 and ISO 15871.</p>
            </article>
            <article class="role">
                <h3><x-icon name="shield"/> OHS &amp; Field Operations</h3>
                <ul><li>Work at Height</li><li>Confined Space and Rescue</li><li>Scaffolding</li><li>Lifting and Rigging</li><li>Gas Testing</li><li>H₂S Safety and SCBA</li><li>Hot Work</li><li>Electrical Safety</li></ul>
            </article>
            <article class="role">
                <h3><x-icon name="globe"/> OSHA &amp; OSHAcademy (US standards)</h3>
                <ul><li>OSHA in Construction</li><li>OSHA in General Industry</li><li>OSHAcademy (USA)</li></ul>
            </article>
            <article class="role">
                <h3><x-icon name="file"/> AOSH UK catalogue</h3>
                <ul><li>Lockout / Tagout (LOTO)</li><li>Permit to Work: issuer, receiver and authoriser roles</li><li>Gas Tester</li><li>Electrical Safety</li><li>Fire Fighter</li><li>Scaffolding and Rigging Train the Trainer</li></ul>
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
            <em>&middot;</em>
            <strong>IOSH Level 3</strong>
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
    'heading' => 'Ready to start your ASP or CSP journey?',
    'text' => 'Ask about the next batch, course fee and schedule.',
    'primaryUrl' => route('home').'#contact',
    'primaryLabel' => 'Contact us',
    'waText' => $waCourse,
])
@endsection
