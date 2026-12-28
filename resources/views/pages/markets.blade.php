@extends('layouts.app')

@section('title', 'Markets & Global Presence | Black Gold Consultants')
@section('description', 'Black Gold Consultants plans and delivers oil, gas and construction crews from its head office in Doha, with sourcing and training corridors, partner-enabled field presence across Europe, the Middle East, Africa and the USA, and alliance support in Saudi Arabia and Canada.')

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
                <p class="hero__lead">From our head office in Doha, we plan and deliver crews for oil, gas and construction projects, supported by sourcing and training corridors out of Islamabad, partner-enabled field presence across Europe, the Middle East, Africa and the USA, and strategic alliance support in Saudi Arabia and Canada.</p>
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
            <p class="section__sub">Every deployment is coordinated from Doha, while candidates are sourced, trade tested and documented across our sourcing corridors before they fly.</p>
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
                    @if(!empty($p['address']) || !empty($p['phones']))
                        <address class="geo-market__contact">
                            @if(!empty($p['address']))
                                <a href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode($p['address']) }}" target="_blank" rel="noopener"><x-icon name="pin"/><span dir="auto">{{ $p['address'] }}</span></a>
                            @endif
                            @foreach($p['phones'] ?? [] as $ph)
                                <a href="tel:{{ preg_replace('/[^+\d]/', '', $ph) }}"><x-icon name="phone"/><span dir="ltr">{{ $ph }}</span></a>
                            @endforeach
                        </address>
                    @endif
                    <ul class="geo-market__chips">
                        @foreach($p['supply'] as $s)
                            <li>{{ $s }}</li>
                        @endforeach
                    </ul>
                    @if($p['code'] === 'CA')
                        <a href="{{ route('alliance') }}" class="link-arrow">About the alliance <x-icon name="arrow"/></a>
                    @elseif($p['code'] === 'PK')
                        <a href="{{ route('home') }}#submit-cv" class="link-arrow">Apply for a job <x-icon name="arrow"/></a>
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
            <p>Tell us where the project is and what trades you need. We will coordinate sourcing, visa processing and mobilisation through approved corridors and client terms.</p>
        </div>
        <div class="cta__actions">
            <a href="{{ route('home') }}#request-manpower" class="btn btn--dark">Request Manpower</a>
            <a href="https://wa.me/{{ $site['contacts']['pakistan']['whatsapp'] }}?text={{ rawurlencode($site['whatsapp_message']) }}" class="btn btn--light" target="_blank" rel="noopener"><x-icon name="whatsapp"/> WhatsApp us</a>
        </div>
    </div>
</section>
@endsection
