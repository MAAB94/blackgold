@extends('layouts.app')

@section('title', 'Markets & Global Presence | Black Gold Consultants')
@section('description', 'Black Gold Consultants plans and delivers oil, gas, and construction crews from its head office in Doha, with field experience in Iraq and the Gulf, industry associates across Europe, Africa, Kazakhstan, and the USA, and alliance support in Saudi Arabia, the UAE, and Canada.')

@section('content')
{{-- HERO + MAP --}}
<section class="page-hero geo-hero">
    <div class="container">
        <div class="geo-hero__top">
            <div class="geo-hero__intro">
                <nav class="crumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span aria-hidden="true">/</span> <span>Markets</span>
                </nav>
                <p class="eyebrow">Markets</p>
                <h1>One team, <span class="gold">four continents</span></h1>
                <p class="hero__lead">From our head office in Doha, we plan and deliver crews for oil, gas, and construction projects, supported by technical sourcing, trade testing, training, third-party certification, and rig intelligence. Built on core field experience in Iraq and the Gulf, we extend our reach across Europe, the Middle East, Africa, Kazakhstan, and the USA through trusted industry associates and regional sourcing networks, with strategic alliance support in Saudi Arabia, the UAE, and Canada, subject to local licensing and project scope.</p>
            </div>
            @include('partials.presence-stats')
        </div>
        @include('partials.presence-map', ['mapId' => 'geo-page'])
    </div>
</section>

{{-- COUNTRY BY COUNTRY --}}
<section class="section geo-markets" id="offices">
    <div class="container">
        <div class="section__head">
            <p class="eyebrow">Country by country</p>
            <h2 class="section__title">What we deliver in each market</h2>
            <p class="section__sub">Every deployment is coordinated from Doha, while candidates are sourced, trade tested, and documented across our regional sourcing networks before they fly.</p>
        </div>
        <div class="geo-markets__grid">
            @foreach($site['presence'] as $p)
                <article class="geo-market geo-market--{{ $p['type'] }}" id="market-{{ strtolower($p['code']) }}">
                    <header class="geo-market__head">
                        <x-flag :code="$p['code']" :country="$p['country']"/>
                        <div>
                            <h3>{{ $p['country'] }}</h3>
                            <p>@if($p['city']){{ $p['city'] }} &middot; @endif{{ $p['continent'] }}</p>
                        </div>
                        <span class="geo-market__badge">{{ $p['role'] }}</span>
                    </header>
                    <p class="geo-market__text">{{ $p['text'] }}</p>
                    @if(!empty($p['address']) || !empty($p['email']))
                        <address class="geo-market__contact">
                            @if(!empty($p['address']))
                                <a href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode($p['address']) }}" target="_blank" rel="noopener"><x-icon name="pin"/><span dir="auto">{{ $p['address'] }}</span></a>
                            @endif
                            @foreach($p['phones'] ?? [] as $ph)
                                <a href="tel:{{ preg_replace('/[^+\d]/', '', $ph) }}"><x-icon name="phone"/><span dir="ltr">{{ $ph }}</span></a>
                            @endforeach
                            @if(!empty($p['email']))
                                <a href="mailto:{{ $site['email'] }}"><x-icon name="mail"/><span dir="ltr">{{ $site['email'] }}</span></a>
                            @endif
                        </address>
                    @elseif(!empty($p['coverage']))
                        <dl class="geo-market__info">
                            <div><dt>Coordination:</dt> <dd>Doha Head Office</dd></div>
                            <div><dt>Coverage:</dt> <dd>{{ $p['coverage'] }}</dd></div>
                            @foreach($p['phones'] ?? [] as $ph)
                                <div><dt>Phone:</dt> <dd><a href="tel:{{ preg_replace('/[^+\d]/', '', $ph) }}" dir="ltr">{{ $ph }}</a></dd></div>
                            @endforeach
                        </dl>
                    @endif
                    <ul class="geo-market__chips">
                        @foreach($p['supply'] as $s)
                            <li>{{ $s }}</li>
                        @endforeach
                    </ul>
                    @if($p['code'] === 'CA')
                        <a href="{{ route('alliance') }}" class="link-arrow">About the alliance <x-icon name="arrow"/></a>
                    @elseif(($p['cta'] ?? null) === 'qa')
                        <a href="#contact" class="link-arrow">Contact Qatar Head Office <x-icon name="arrow"/></a>
                    @elseif(($p['cta'] ?? null) === 'pk')
                        <a href="#contact" class="link-arrow">Contact Islamabad Office <x-icon name="arrow"/></a>
                    @else
                        <a href="{{ route('home') }}#request-manpower" class="link-arrow" data-country="{{ $p['country'] }}">Request manpower for {{ $p['country'] }} <x-icon name="arrow"/></a>
                    @endif
                </article>
            @endforeach
        </div>
        @include('partials.corridor-note')
    </div>
</section>

{{-- CTA --}}
<section class="cta">
    <div class="container cta__inner">
        <div>
            <h2>Working in a new country?</h2>
            <p>Tell us your project location and required trades. We coordinate sourcing, visa &amp; documentation support, and mobilisation through verified partner networks and client-approved terms.</p>
        </div>
        <div class="cta__side">
            <div class="cta__actions">
                <a href="{{ route('home') }}#request-manpower" class="btn btn--dark">Request Manpower</a>
                <a href="{{ route('rig-hub') }}" class="btn btn--outline-dark">Explore Rig Hub</a>
                <a href="https://wa.me/{{ $site['contacts']['pakistan']['whatsapp'] }}?text={{ rawurlencode($site['whatsapp_message']) }}" class="btn btn--light" target="_blank" rel="noopener"><x-icon name="whatsapp"/> WhatsApp us</a>
            </div>
            <a href="{{ route('home') }}#submit-cv" class="cta__sub-link">Looking for a job? Submit your CV <x-icon name="arrow"/></a>
        </div>
    </div>
</section>
@endsection
