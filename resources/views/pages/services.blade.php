@extends('layouts.app')

@section('title', 'Our Services: Oil & Gas and Construction Manpower, Training and ISO | Black Gold Consultants')
@section('description', 'Offshore, drilling, production and construction manpower, mud logging, wireline, drilling fluids and well testing, trade testing, mobilisation, ASP/CSP, PMP and HSE training, consultancy, ISO audits, third-party certification, NDT inspection and ESG from Black Gold Consultants.')

@php
    // Index every service by id, then group them into four pillars.
    $byId = collect(array_merge($catalog['core'], $catalog['complementary']))->keyBy('id');
    $pillars = [
        ['key' => 'recruit', 'name' => 'Recruit', 'icon' => 'users', 'line' => 'Skilled crews for every phase of oil, gas, and construction.',
         'ids' => ['offshore', 'drilling', 'production', 'construction']],
        ['key' => 'deploy', 'name' => 'Deploy', 'icon' => 'plane', 'line' => 'Tested, documented, and on site when you need them.',
         'ids' => ['screening', 'mobilisation']],
        ['key' => 'wellsite', 'name' => 'Wellsite', 'icon' => 'rig', 'line' => 'Mud logging, wireline, drilling fluids, and well testing at the rig.',
         'ids' => ['mud-logging', 'wireline', 'drilling-fluids', 'well-testing']],
        ['key' => 'train', 'name' => 'Train', 'icon' => 'cap', 'line' => 'Certify and upskill your people.',
         'ids' => ['asp-csp', 'pmp', 'hse-training']],
        ['key' => 'assure', 'name' => 'Assure', 'icon' => 'award', 'line' => 'Systems, audits, certification, inspection, ESG, and specialist HSE support.',
         'ids' => ['consultancy', 'audit-iso', 'third-party', 'equipment-inspection', 'europe-technical', 'esg', 'alliance']],
    ];
    $n = 0;
    foreach ($pillars as &$p) {
        $p['items'] = [];
        foreach ($p['ids'] as $id) {
            if ($byId->has($id)) { $p['items'][] = $byId[$id] + ['n' => ++$n]; }
        }
    }
    unset($p);
    $journey = [
        ['icon' => 'clipboard', 'title' => 'Share your requirement', 'text' => 'Trades, headcount, site and start date.', 'to' => 'recruit'],
        ['icon' => 'search', 'title' => 'Source & shortlist', 'text' => 'From our database and field network.', 'to' => 'recruit'],
        ['icon' => 'check', 'title' => 'Trade test & interview', 'text' => 'Face to face, skills proven.', 'to' => 'screening'],
        ['icon' => 'file', 'title' => 'Documents & visa', 'text' => 'Contracts, medicals and emigration.', 'to' => 'mobilisation'],
        ['icon' => 'plane', 'title' => 'Fly & mobilise', 'text' => 'Travel booked, arrival coordinated.', 'to' => 'mobilisation'],
        ['icon' => 'shield', 'title' => 'Train & support', 'text' => 'HSE training, audits and follow-up.', 'to' => 'train'],
    ];
@endphp

@section('content')
{{-- HERO --}}
<section class="page-hero svc-hero">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="container page-hero__inner">
        <nav class="crumbs" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span aria-hidden="true">/</span> <span>Services</span>
        </nav>
        <p class="eyebrow">Service Capability</p>
        <h1>Our <span class="gold">Services</span></h1>
        <p class="hero__lead">Everything an energy or construction project needs on site: we recruit, deploy, and train the people, assure the systems around them, and provide the rig-sourcing support and technical assurance that back your operations, keeping your projects safe, compliant, and moving.</p>
        <div class="svc-hero__pillars">
            @foreach($pillars as $p)
                <a href="#pillar-{{ $p['key'] }}" class="svc-hero__pill"><x-icon :name="$p['icon']"/> {{ $p['name'] }} <small>{{ count($p['items']) }}</small></a>
            @endforeach
        </div>
    </div>
</section>

{{-- PILLAR MAP --}}
<section class="svc-map" id="svc-index" aria-label="Services at a glance">
    <div class="container">
        <div class="svc-map__grid">
            @foreach($pillars as $p)
                <div class="svc-pillar svc-pillar--{{ $p['key'] }}">
                    <a href="#pillar-{{ $p['key'] }}" class="svc-pillar__head">
                        <span class="svc-pillar__icon"><x-icon :name="$p['icon']"/></span>
                        <span>
                            <strong>{{ $p['name'] }}</strong>
                            <small>{{ $p['line'] }}</small>
                        </span>
                    </a>
                    <ul class="svc-pillar__list">
                        @foreach($p['items'] as $s)
                            <li>
                                <a href="#{{ $s['id'] }}" class="svc-tile">
                                    <span class="svc-tile__img" @if(!empty($s['image'])) style="background-image: url('{{ asset($s['image']) }}')" @endif></span>
                                    <span class="svc-tile__num">{{ sprintf('%02d', $s['n']) }}</span>
                                    <span class="svc-tile__name">{{ $s['title'] }}</span>
                                    <x-icon name="arrow" class="svc-tile__go"/>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- JOURNEY --}}
<section class="section svc-journey">
    <div class="container">
        <div class="section__head section__head--center">
            <p class="eyebrow">How it fits together</p>
            <h2 class="section__title">From your requirement to site readiness</h2>
            <p class="section__sub">One team handles every step, from sourcing and testing to mobilisation, training, and assurance, so nothing falls between suppliers.</p>
        </div>
        <ol class="journey">
            @foreach($journey as $i => $step)
                <li class="journey__step">
                    <a href="#{{ in_array($step['to'], array_column($pillars, 'key')) ? 'pillar-'.$step['to'] : $step['to'] }}">
                        <span class="journey__dot"><x-icon :name="$step['icon']"/><em>{{ $i + 1 }}</em></span>
                        <strong>{{ $step['title'] }}</strong>
                        <small>{{ $step['text'] }}</small>
                    </a>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- STICKY JUMP BAR --}}
<nav class="svc-jump" aria-label="Jump to service group" data-svc-jump>
    <div class="container svc-jump__inner">
        <span class="svc-jump__label">Jump to</span>
        @foreach($pillars as $p)
            <a href="#pillar-{{ $p['key'] }}" data-pillar="{{ $p['key'] }}"><x-icon :name="$p['icon']"/> {{ $p['name'] }}</a>
        @endforeach
        <a href="{{ route('home') }}#request-manpower" class="svc-jump__cta">Request Technical Quote</a>
    </div>
</nav>

{{-- PILLAR SECTIONS --}}
@foreach($pillars as $pi => $p)
    <section class="section svc-list svc-list--{{ $p['key'] }} @if($pi % 2 === 1) section--muted @endif" id="pillar-{{ $p['key'] }}" data-pillar-section="{{ $p['key'] }}">
        <div class="container">
            <header class="svc-band">
                <span class="svc-band__num">{{ sprintf('%02d', $pi + 1) }}</span>
                <div class="svc-band__text">
                    <p class="eyebrow">{{ $p['name'] }}</p>
                    <h2 class="section__title">{{ $p['line'] }}</h2>
                </div>
                <span class="svc-band__count">{{ count($p['items']) }} {{ \Illuminate\Support\Str::plural('service', count($p['items'])) }}</span>
            </header>

            @foreach($p['items'] as $i => $s)
                @include('partials.service-block', ['s' => $s, 'n' => $s['n'], 'tag' => $p['name'], 'flip' => $i % 2 === 1])
            @endforeach
        </div>
    </section>
@endforeach

{{-- CLOSING CTA --}}
<section class="svc-start">
    <div class="container svc-start__inner">
        <div>
            <p class="eyebrow">Not sure where to start?</p>
            <h2>Tell us about your project and we will put together the right scope.</h2>
            <p>No fixed packages. We look at your site, your timeline and your headcount, then propose the people and support you actually need.</p>
        </div>
        <div class="svc-start__actions">
            <a href="https://wa.me/{{ $site['contacts']['pakistan']['whatsapp'] }}?text={{ rawurlencode('Hello Black Gold Consultants, I would like to discuss a project with a recruitment specialist.') }}" class="btn btn--gold" target="_blank" rel="noopener"><x-icon name="whatsapp"/> Talk to a specialist</a>
            <a href="{{ route('home') }}#request-manpower" class="btn btn--ghost">Request Manpower</a>
        </div>
    </div>
</section>
@endsection
