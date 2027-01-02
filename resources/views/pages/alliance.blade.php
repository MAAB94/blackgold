@extends('layouts.app')

@section('title', 'Strategic Alliance: Black Gold Consultants × New HSE Horizon')
@section('description', 'Black Gold Consultants and New HSE Horizon combine global oil and gas manpower with specialist HSE and process-safety expertise: competency-assured crews, one point of contact, across Qatar, the Gulf and beyond.')

@section('content')
{{-- HERO --}}
<section class="page-hero xa-hero">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="container page-hero__inner xa-hero__inner">
        <nav class="crumbs" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span aria-hidden="true">/</span> <span>Strategic Alliance</span>
        </nav>
        <p class="eyebrow">Strategic Alliance</p>
        <div class="xa-lockup">
            <span class="xa-lockup__logo"><img src="{{ asset('images/logo.png') }}" alt="Black Gold Consultants logo"></span>
            <span class="xa-lockup__x" aria-hidden="true">&times;</span>
            <span class="xa-lockup__logo"><img src="{{ asset('images/new-hse-horizon-logo.png') }}" alt="New HSE Horizon logo"></span>
        </div>
        <h1>Black Gold Consultants <span class="gold">&times;</span> New HSE Horizon</h1>
        <p class="hero__lead">Global oil and gas manpower, combined with specialist HSE and process-safety expertise. The right people, working safely, through one partnership.</p>
        <div class="hero__actions">
            <a href="#get-started-alliance" class="btn btn--gold">Talk to the Alliance</a>
            <a href="{{ route('home') }}#request-manpower" class="btn btn--ghost">Request safety-ready manpower</a>
        </div>
    </div>
</section>

{{-- CAPABILITY STRIP --}}
<section class="xa-strip" aria-label="Alliance capabilities">
    <div class="container xa-strip__grid">
        <div><span>01</span><strong>Competency-assured manpower</strong></div>
        <div><span>02</span><strong>Integrated recruitment &amp; HSE</strong></div>
        <div><span>03</span><strong>Global reach, regional depth</strong></div>
        <div><span>04</span><strong>Training &amp; certification pathway</strong></div>
    </div>
</section>

{{-- OVERVIEW --}}
<section class="section">
    <div class="container split xa-overview">
        <div>
            <p class="eyebrow">Alliance overview</p>
            <h2 class="section__title">People and safety, delivered together</h2>
            <p>Black Gold Consultants sources, screens, and mobilises skilled oil and gas personnel across our international talent networks for operators and contractors in Qatar, Iraq, Libya, and across the Gulf, as well as selected European and African markets. New HSE Horizon brings process-safety engineering, barrier management and HSE management systems to high-hazard operations.</p>
            <p>Through this alliance, clients no longer have to manage a recruiter and a safety consultant separately. One coordinated team delivers verified crews and the safety systems that protect them, with a single point of contact from request to mobilisation.</p>
        </div>
        <aside class="why xa-partner-intro">
            <span class="xa-partner-intro__logo"><img src="{{ asset('images/new-hse-horizon-logo.png') }}" alt="New HSE Horizon logo"></span>
            <h3>Who is New HSE Horizon?</h3>
            <p>An HSE and process-safety consultancy with offices in Canada and Qatar. Its specialists support high-hazard operators with HAZOP facilitation, barrier management, major accident hazard (MAH) assurance, and management systems prepared for certification by recognised third-party bodies.</p>
            <a href="https://newhsehorizon.com" class="link-arrow" target="_blank" rel="noopener">Visit New HSE Horizon <x-icon name="arrow"/></a>
        </aside>
    </div>
</section>

{{-- WHAT THE ALLIANCE DELIVERS --}}
<section class="section section--dark">
    <div class="container">
        <div class="section__head">
            <p class="eyebrow">What the alliance delivers</p>
            <h2 class="section__title">One engagement. Four core capabilities.</h2>
        </div>
        <div class="cards cards--4 xa-caps">
            <article class="card card--service">
                <span class="xa-num">01</span><span class="xa-icon"><x-icon name="users"/></span>
                <h3>Competency-assured manpower</h3>
                <p>Rig crews, operators and technicians screened, trade-tested and checked against HSE competency standards before they reach site.</p>
            </article>
            <article class="card card--service">
                <span class="xa-num">02</span><span class="xa-icon"><x-icon name="shield"/></span>
                <h3>Integrated recruitment &amp; HSE solutions</h3>
                <p>Staffing and safety support planned together, so new crews arrive into a site with the right procedures, barriers and supervision in place.</p>
            </article>
            <article class="card card--service">
                <span class="xa-num">03</span><span class="xa-icon"><x-icon name="globe"/></span>
                <h3>Global reach, regional depth</h3>
                <p>Talent sourced across our international networks, backed by offices in Qatar and Pakistan, New HSE Horizon's offices in Canada and Qatar, partner hubs including Italy, and hands-on Gulf experience.</p>
            </article>
            <article class="card card--service">
                <span class="xa-num">04</span><span class="xa-icon"><x-icon name="cap"/></span>
                <h3>Training &amp; certification pathway</h3>
                <p>ASP / CSP exam preparation, HSE and ISO courses delivered as preparatory or partner-enabled pathways, with final certifications issued by recognised awarding and third-party bodies.</p>
            </article>
        </div>
    </div>
</section>

{{-- SECTORS --}}
<section class="xa-sectors" aria-label="Sectors served">
    <div class="container">
        <p class="eyebrow">Sectors served</p>
        <p class="xa-sectors__list">Drilling &amp; workover <i>&middot;</i> Production &amp; refinery <i>&middot;</i> Offshore &amp; marine <i>&middot;</i> Construction &amp; EPC <i>&middot;</i> Bridges &amp; infrastructure</p>
    </div>
</section>

{{-- WHO DOES WHAT --}}
<section class="section ally">
    <div class="container">
        <div class="section__head ally__head">
            <p class="eyebrow">The combined offer</p>
            <h2 class="section__title">Who does what</h2>
            <p class="section__sub">Each partner leads where it is strongest, and both answer to the client as one team.</p>
        </div>
        <div class="xa-who">
            <article class="ally__partner ally__partner--bg">
                <div class="ally__brand">
                    <span class="ally__mark"><img src="{{ asset('images/favicon.png') }}" alt="Black Gold Consultants logo" width="56" height="56"></span>
                    <div><strong>Black Gold Consultants</strong><small>Offices: Qatar &middot; Pakistan</small></div>
                </div>
                <p class="ally__role">Manpower &amp; training</p>
                <ul>
                    <li><x-icon name="users"/> Recruitment of skilled oil &amp; gas and construction crews</li>
                    <li><x-icon name="search"/> Sourcing from a growing database of drilling, workover and marine personnel</li>
                    <li><x-icon name="clipboard"/> Interviews, document checks and trade testing</li>
                    <li><x-icon name="plane"/> Medicals, visas and mobilisation, with zero recruitment fees to workers</li>
                    <li><x-icon name="cap"/> ASP / CSP preparation, HSE and ISO training (preparatory; certificates issued by awarding bodies)</li>
                </ul>
            </article>
            <article class="ally__partner ally__partner--nhh">
                <div class="ally__brand">
                    <span class="ally__mark"><img src="{{ asset('images/new-hse-horizon-logo.png') }}" alt="New HSE Horizon logo" width="72" height="55"></span>
                    <div><strong>New HSE Horizon</strong><small>Offices: Canada &middot; Qatar</small></div>
                </div>
                <p class="ally__role">Process safety &amp; HSE systems</p>
                <ul>
                    <li><x-icon name="shield"/> HSE and process-safety expertise for high-hazard sites</li>
                    <li><x-icon name="check"/> Competency verification of HSE-critical roles</li>
                    <li><x-icon name="globe"/> Qatar and Gulf regulatory compliance, per operator approval and local law</li>
                    <li><x-icon name="search"/> HAZOP facilitation, barrier management and MAH assurance</li>
                    <li><x-icon name="award"/> HSE management systems ready for certification by recognised third-party bodies</li>
                </ul>
            </article>
        </div>

        {{-- OUTCOME --}}
        <div class="ally__result">
            <div class="ally__arrow" aria-hidden="true"></div>
            <p class="eyebrow">The outcome</p>
            <h3>One accountable partner for people and safety</h3>
            <p class="xa-outcome">Clients get crews that are recruited, verified and trained to the same HSE standard, supported by the safety systems their operation needs, and managed through a single relationship instead of two.</p>
        </div>
    </div>
</section>

<div id="get-started-alliance">
@include('partials.cta', [
    'heading' => 'One alliance. People and safety, together.',
    'text' => 'Tell us about your project, and the alliance team will come back with the crew and the HSE support it needs.',
    'primaryLabel' => 'Request HSE Personnel',
    'waText' => 'Hello Black Gold Consultants, I would like to talk to the Black Gold and New HSE Horizon alliance about a project.',
])
</div>
@endsection
