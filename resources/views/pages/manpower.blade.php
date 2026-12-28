@extends('layouts.app')

@section('title', 'Manpower Recruitment for Oil & Gas | Black Gold Consultants')
@section('description', 'Global manpower solutions for drilling, workover, production, onshore and offshore operations, plus construction, engineering, IT, hospitality and manufacturing recruitment from Black Gold Consultants.')

@php
    $coreCount = collect($mp['roles'])->sum(fn ($g) => count($g['items']));
    $otherCount = collect($mp['other'])->sum(fn ($g) => count($g['items']));
@endphp

@section('content')
{{-- HERO --}}
<section class="page-hero mp-hero">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="container page-hero__inner">
        <nav class="crumbs" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span aria-hidden="true">/</span> <a href="{{ route('services') }}">Services</a>
            <span aria-hidden="true">/</span> <span>Manpower Recruitment</span>
        </nav>
        <p class="eyebrow">Manpower Recruitment</p>
        <h1>Global manpower solutions for <span class="gold">drilling, energy, construction, production &amp; technical trades</span></h1>
        <p class="hero__lead">Onshore, offshore and corridor crews, from single specialists to complete teams, across workover, industrial projects and multi-sector technical trades.</p>
        <div class="hero__actions">
            <a href="{{ route('home') }}#request-manpower" class="btn btn--gold">Request Manpower <x-icon name="arrow"/></a>
            <a href="{{ route('home') }}#submit-cv" class="btn btn--ghost">Apply for a Job</a>
        </div>
        <dl class="mp-stats">
            <div><dt>{{ $coreCount }}</dt><dd>Oil &amp; gas positions</dd></div>
            <div><dt>{{ $otherCount }}</dt><dd>Trades in other sectors</dd></div>
            <div><dt>{{ count($mp['sectors']) }}</dt><dd>Oil &amp; gas segments</dd></div>
            <div><dt>{{ count($site['markets']) }}</dt><dd>Active corridors</dd></div>
        </dl>
    </div>
</section>

{{-- INTRO --}}
<section class="section mp-intro">
    <div class="container split">
        <div>
            <p class="eyebrow">Who we are</p>
            <h2 class="section__title">A specialised candidate database, backed by field experience</h2>
            <p>With a truly specialised candidate database, we have the capacity to deliver global manpower solutions for drilling, workover, production, onshore and offshore operations, from individual specialists through to complete teams of expert professionals.</p>
            <p>Our years of experience give us an in-depth understanding of the oil and gas industry. That knowledge is backed by relationships in the field and a powerful candidate database, so we can deliver global recruitment solutions for drilling, workover and marine operations, as well as construction and multi-sector technical trades.</p>
            <ul class="mp-ticks">
                <li><x-icon name="users"/> Individuals or full crews</li>
                <li><x-icon name="search"/> Screened &amp; trade-tested</li>
                <li><x-icon name="shield"/> Certified for site</li>
                <li><x-icon name="plane"/> Mobilised end to end</li>
            </ul>
        </div>
        <div class="mp-collage" aria-hidden="true">
            <div class="mp-collage__a" style="background-image: url('{{ asset('images/slider/slide-2-drilling.jpg') }}')"></div>
            <div class="mp-collage__b" style="background-image: url('{{ asset('images/manpower/maintenance.jpg') }}')"></div>
            <div class="mp-collage__badge">
                <strong>{{ $coreCount + $otherCount }}+</strong>
                <span>positions we recruit for</span>
            </div>
        </div>
    </div>
</section>

{{-- SECTORS + FACILITIES --}}
<section class="section section--dark mp-sectors">
    <div class="container">
        <div class="section__head">
            <p class="eyebrow">Our services</p>
            <h2 class="section__title">Oil &amp; gas manpower supplies</h2>
            <p class="section__sub">We staff every stage of the oil and gas value chain.</p>
        </div>
        <ol class="mp-chain">
            @foreach($mp['sectors'] as $s)
                <li><span class="mp-chain__icon"><x-icon :name="$s['icon']"/></span><strong>{{ $s['name'] }}</strong></li>
            @endforeach
        </ol>
        <div class="mp-facilities">
            @foreach($mp['facilities'] as $f)
                <article class="mp-facility" style="background-image: url('{{ asset($f['image']) }}')">
                    <span class="mp-facility__icon"><x-icon :name="$f['icon']"/></span>
                    <div>
                        <h3>{{ $f['title'] }}</h3>
                        <p>{{ $f['text'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- HOW WE SERVE: ROLES --}}
<section class="section mp-roles-wrap" id="roles">
    <div class="container">
        <div class="section__head section__head--row">
            <div>
                <p class="eyebrow">How we serve</p>
                <h2 class="section__title">Positions we recruit for</h2>
                <p class="section__sub">Leadership, drill floor, marine, maintenance, well services and inspection roles for onshore and offshore rigs.</p>
            </div>
            <label class="mp-search">
                <x-icon name="search"/>
                <input type="search" placeholder="Find a role, e.g. Toolpusher" data-role-search aria-label="Search roles">
                <span class="mp-search__hits" data-role-hits></span>
            </label>
        </div>
        <div class="mp-roles">
            @foreach($mp['roles'] as $g)
                <article class="mp-role" id="{{ $g['id'] }}">
                    <div class="mp-role__media" style="background-image: url('{{ asset($g['image']) }}')">
                        <span class="mp-role__count">{{ count($g['items']) }} roles</span>
                        <h3><x-icon :name="$g['icon']"/> {{ $g['title'] }}</h3>
                    </div>
                    <ul class="mp-role__list">
                        @foreach($g['items'] as $r)
                            <li data-role-item>{{ $r }}</li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- OTHER SERVICES --}}
<section class="section section--muted mp-other" id="other-sectors">
    <div class="container">
        <div class="section__head">
            <p class="eyebrow">Other services</p>
            <h2 class="section__title">We're here to help beyond oil and gas</h2>
            <p class="section__sub">Choose a sector to see the trades and professionals we supply.</p>
        </div>
        <div class="mp-explorer" data-svc-tabs>
            <div class="mp-explorer__tabs" role="tablist" aria-label="Recruitment sectors" aria-orientation="vertical">
                @foreach($mp['other'] as $i => $o)
                    <button type="button" role="tab" id="tab-{{ $o['id'] }}" aria-controls="panel-{{ $o['id'] }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">
                        <span class="mp-explorer__icon"><x-icon :name="$o['icon']"/></span>
                        <span class="mp-explorer__name">{{ $o['title'] }}</span>
                        <span class="mp-explorer__count">{{ count($o['items']) }}</span>
                    </button>
                @endforeach
            </div>
            @foreach($mp['other'] as $i => $o)
                <div class="mp-explorer__panel" role="tabpanel" id="panel-{{ $o['id'] }}" aria-labelledby="tab-{{ $o['id'] }}" @if($i !== 0) hidden @endif>
                    <div class="mp-explorer__head">
                        <span class="mp-explorer__big"><x-icon :name="$o['icon']"/></span>
                        <div>
                            <h3>{{ $o['title'] }} manpower</h3>
                            <p>{{ $o['text'] }}</p>
                        </div>
                    </div>
                    <ul class="mp-trades">
                        @foreach($o['items'] as $t)
                            <li data-role-item><x-icon name="check"/> {{ $t }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ route('home') }}#request-manpower" class="btn btn--gold btn--sm">{{ $o['cta'] }} <x-icon name="arrow"/></a>
                </div>
            @endforeach
        </div>
        @include('partials.corridor-note')
    </div>
</section>

{{-- PROCESS --}}
<section class="section">
    <div class="container">
        <div class="section__head">
            <p class="eyebrow">Our process</p>
            <h2 class="section__title">From requirement to site in five steps</h2>
        </div>
        <ol class="steps">
            <li><span class="steps__num">1</span><h3>Requirement</h3><p>We agree trades, headcount, certifications and start date with you.</p></li>
            <li><span class="steps__num">2</span><h3>Sourcing</h3><p>We search our database and advertise to reach qualified candidates.</p></li>
            <li><span class="steps__num">3</span><h3>Screening &amp; trade test</h3><p>Face-to-face interviews, document checks and practical trade tests.</p></li>
            <li><span class="steps__num">4</span><h3>Medical &amp; visa</h3><p>Medicals, protector and visa processing handled end to end.</p></li>
            <li><span class="steps__num">5</span><h3>Mobilisation</h3><p>Travel, briefing and arrival on site, with follow-up after deployment.</p></li>
        </ol>
    </div>
</section>

@include('partials.cta', ['heading' => "Let's find you the people you need", 'text' => 'Send your requirement and get a shortlist and mobilisation plan for your project.'])
@endsection
