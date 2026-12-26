@extends('layouts.app')

@section('title', 'Rig Intelligence & Availability Hub | Black Gold Consultants')
@section('description', 'Track active and stacked oil and gas rigs across the Middle East, browse anonymized idle rigs ready to mobilize, and charter a rig through Black Gold Consultants, with crews and third-party inspection from one desk.')

@php
    $countries = collect($hub['countries'])->keyBy('code');
    $offshore = $hub['offshore_types'];
    $crewPer = $hub['crew_per_rig'];
    $listings = collect($hub['listings'])->map(fn ($l) => $l + [
        'setting' => in_array($l['type'], $offshore, true) ? 'offshore' : 'onshore',
        'state' => $l['status'] === 'Coming off contract' ? 'active' : 'idle',
        'sample' => $l['sample'] ?? false,
    ]);
    $verified = $listings->where('sample', false);
    $idleByCountry = $verified->where('state', 'idle')->countBy('country');
    $updated = \Carbon\Carbon::parse($hub['updated'])->format('d.m.Y');
    $statusClass = ['Warm stacked' => 'ready', 'Idle' => 'ready', 'Cold stacked' => 'cold', 'Coming off contract' => 'soon'];
    $formCountries = [...$countries->pluck('name')->all(), 'Other'];
    $openCharter = old('_form') === 'charter' || session('charter_success');
@endphp

@section('content')
{{-- HERO --}}
<section class="page-hero rig-hero">
    <div class="container rig-hero__grid">
        <div class="rig-hero__copy">
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">/</span> <span>Rig Hub</span>
            </nav>
            <p class="eyebrow">Rig Intelligence &amp; Availability Hub</p>
            <h1>Global Rig Intelligence &amp; <span class="gold">Charter Desk</span></h1>
            <p class="hero__lead">Connecting drilling contractors with idle rigs to operators seeking immediate mobilization, backed by Black Gold’s manpower supply and third-party certification expertise.</p>
            <div class="hero__actions">
                <a href="#list-rig" class="btn btn--gold" data-rig-tab="list-rig"><x-icon name="rig"/> List an Idle Rig</a>
                <a href="#charter-rig" class="btn btn--ghost" data-rig-tab="charter-rig">Request Rig Charter <x-icon name="arrow"/></a>
            </div>
            <ul class="rig-hero__ticks">
                <li><x-icon name="shield"/> Anonymous listings</li>
                <li><x-icon name="check"/> Every inquiry screened</li>
                <li><x-icon name="award"/> Free to list</li>
            </ul>
        </div>

        <div class="rig-radar" aria-hidden="true">
            <svg viewBox="0 0 400 400" class="rig-radar__svg">
                <defs>
                    <radialGradient id="rr-glow" cx="50%" cy="50%" r="50%">
                        <stop offset="0" stop-color="#c9a227" stop-opacity=".28"/>
                        <stop offset="1" stop-color="#c9a227" stop-opacity="0"/>
                    </radialGradient>
                    <linearGradient id="rr-sweep" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0" stop-color="#e6c65c" stop-opacity="0"/>
                        <stop offset="1" stop-color="#e6c65c" stop-opacity=".45"/>
                    </linearGradient>
                </defs>
                <circle cx="200" cy="200" r="190" fill="url(#rr-glow)"/>
                <g fill="none" stroke="#c9a227" stroke-opacity=".28">
                    <circle cx="200" cy="200" r="60"/><circle cx="200" cy="200" r="110"/><circle cx="200" cy="200" r="160"/>
                    <path d="M200 30v340M30 200h340" stroke-dasharray="3 6"/>
                </g>
                <g class="rig-radar__sweep"><path d="M200 200 L200 40 A160 160 0 0 1 338.6 120 Z" fill="url(#rr-sweep)"/></g>
                {{-- Derrick --}}
                <g stroke="#e6c65c" stroke-width="2.4" fill="none" stroke-linejoin="round" stroke-linecap="round">
                    <path d="M200 112 176 262M200 112l24 150M172 262h56"/>
                    <path d="M196 136h8M190 168h20M185 200h30M180 232h40"/>
                    <path d="m197 136-9 32 22 0-5-32M190 168l-5 32h30l-5-32M185 200l-5 32h40l-5-32"/>
                    <path d="M188 98h24l-6 14h-12z"/>
                    <path d="M150 262h100M160 262v14h80v-14"/>
                </g>
                <line x1="200" y1="112" x2="200" y2="238" stroke="#e6c65c" stroke-width="1.2" stroke-dasharray="2 3"/>
                {{-- Pings --}}
                <g fill="#e6c65c">
                    <circle class="rig-radar__ping" cx="300" cy="140" r="5"/>
                    <circle class="rig-radar__ping rig-radar__ping--2" cx="98" cy="252" r="5"/>
                    <circle class="rig-radar__ping rig-radar__ping--3" cx="268" cy="306" r="5"/>
                    <circle class="rig-radar__ping rig-radar__ping--4" cx="120" cy="120" r="4"/>
                </g>
            </svg>
            <div class="rig-radar__tag rig-radar__tag--a"><span class="dot dot--ready"></span> Ready to mobilize</div>
            <div class="rig-radar__tag rig-radar__tag--b"><span class="dot dot--soon"></span> Coming off contract</div>
            <div class="rig-radar__tag rig-radar__tag--c"><span class="dot dot--cold"></span> Cold stacked</div>
        </div>
    </div>
</section>

{{-- SUMMARY STRIP --}}
<section class="rig-stats" aria-label="Summary">
    <div class="container rig-stats__grid">
        <div class="rig-stat">
            <x-icon name="rig"/>
            <strong>{{ number_format($hub['benchmark']['value']) }}</strong>
            <span>{{ $hub['benchmark']['label'] }}</span>
            <small>Ref. {{ $hub['benchmark']['source'] }}, {{ $hub['benchmark']['period'] }}</small>
        </div>
        <div class="rig-stat">
            <x-icon name="globe"/>
            <strong>{{ $countries->count() }}</strong>
            <span>Markets tracked</span>
            <small>Gulf, Iraq and North Africa</small>
        </div>
        <div class="rig-stat">
            <x-icon name="search"/>
            @if($verified->count())
                <strong>{{ $verified->count() }}</strong>
            @else
                <strong class="rig-stat__word">Open</strong>
            @endif
            <span>Rigs listed through Black Gold</span>
            <small>Free, anonymous listing</small>
        </div>
        <div class="rig-stat">
            <x-icon name="users"/>
            <strong>≈ {{ number_format(round($hub['benchmark']['value'] * $crewPer, -2)) }}</strong>
            <span>Est. crew on active rigs</span>
            <small>Estimate: {{ $crewPer }} people per rig</small>
        </div>
    </div>
</section>

{{-- FILTERS + COUNTRY TABLE --}}
<section class="section rig-snapshot" id="snapshot" data-rig-hub>
    <div class="container">
        <div class="rig-filters" role="search" aria-label="Filter rigs">
            <div class="rig-filters__label"><x-icon name="search"/> Filter rigs</div>
            <label class="rig-filter">
                <span>Country</span>
                <select data-filter="country">
                    <option value="">All countries</option>
                    @foreach($countries as $c)
                        <option value="{{ $c['code'] }}">{{ $c['name'] }}</option>
                    @endforeach
                </select>
            </label>
            <label class="rig-filter">
                <span>Rig type</span>
                <select data-filter="setting">
                    <option value="">Onshore &amp; offshore</option>
                    <option value="onshore">Onshore land rig</option>
                    <option value="offshore">Offshore jack-up / semi-sub</option>
                </select>
            </label>
            <label class="rig-filter">
                <span>Status</span>
                <select data-filter="state">
                    <option value="">Any status</option>
                    <option value="idle">Stacked / idle</option>
                    <option value="active">Active, coming off contract</option>
                </select>
            </label>
            <label class="rig-filter">
                <span>Horsepower</span>
                <select data-filter="hp">
                    <option value="">Any capacity</option>
                    @foreach(array_diff($hub['hp_ratings'], ['Other']) as $hp)
                        <option value="{{ $hp }}">{{ $hp }}</option>
                    @endforeach
                </select>
            </label>
            <button type="button" class="rig-filters__reset" data-filter-reset>Reset</button>
        </div>

        <div class="rig-snapshot__head">
            <div>
                <p class="eyebrow">Country overview</p>
                <h2 class="section__title">Regional Rig Market Snapshot</h2>
                <p class="section__sub">Explore active and stacked/idle rig availability across key oil &amp; gas markets. Select a country below to view currently available rigs registered through our partner network.</p>
            </div>
            <p class="rig-updated"><x-icon name="calendar"/> <span>Last updated</span> <time datetime="{{ $hub['updated'] }}">{{ $updated }}</time></p>
        </div>

        <div class="rig-table-wrap">
            <table class="rig-table">
                <thead>
                    <tr>
                        <th scope="col">Country</th>
                        <th scope="col">Active <small>(ref.)</small></th>
                        <th scope="col">Idle / stacked <small>(listed)</small></th>
                        <th scope="col">Contractors</th>
                        <th scope="col">Est. crew <small>(estimate)</small></th>
                        <th scope="col"><span class="sr-only">Rigs</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($countries as $c)
                        <tr data-country-row="{{ $c['code'] }}">
                            <th scope="row">
                                <span class="rig-table__country"><x-flag :code="$c['code']" :country="$c['name']"/> {{ $c['name'] }}</span>
                            </th>
                            <td data-label="Active (ref.)">
                                @if(!is_null($c['active']))
                                    <strong>{{ number_format($c['active']) }}</strong>
                                    @if($c['active_source'])<small class="rig-table__src">{{ $c['active_source'] }}</small>@endif
                                @else
                                    <span class="rig-pending">Pending</span>
                                @endif
                            </td>
                            <td data-label="Idle / stacked (listed)"><strong>{{ $idleByCountry[$c['code']] ?? 0 }}</strong></td>
                            <td data-label="Contractors">
                                @if(!is_null($c['contractors']))<strong>{{ $c['contractors'] }}</strong>@else<span class="rig-pending">Pending</span>@endif
                            </td>
                            <td data-label="Est. crew (estimate)">
                                @if(!is_null($c['active']))
                                    <strong>≈ {{ number_format($c['active'] * $crewPer) }}</strong>
                                @else
                                    <span class="rig-pending">Pending</span>
                                @endif
                            </td>
                            <td><button type="button" class="rig-table__go" data-pick-country="{{ $c['code'] }}">View rigs <x-icon name="arrow"/></button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="rig-note"><x-icon name="clipboard"/> <span>Macro active rig counts are updated periodically using public industry benchmarks. Idle/stacked availability is verified through manual partner submissions. Employee/crew figures represent calculated estimates based on standard rig crew averages and are provided for informational purposes only.</span></p>
    </div>
</section>

{{-- LISTINGS --}}
<section class="section section--muted rig-listings" id="rigs">
    <div class="container">
        <div class="rig-listings__head">
            <div>
                <p class="eyebrow">Available &amp; stacked rigs</p>
                <h2 class="section__title">Rigs ready for the next contract</h2>
                <p class="section__sub">Every rig is listed by a Black Gold reference ID with its technical specification only. Owner details stay confidential until both sides agree to an introduction.</p>
            </div>
            <p class="rig-count" aria-live="polite"><span>Rigs shown:</span> <strong data-rig-count>{{ $listings->count() }}</strong> / {{ $listings->count() }}</p>
        </div>

        <div class="rig-grid">
            @foreach($listings as $l)
                @php $c = $countries[$l['country']] ?? ['name' => $l['country']]; @endphp
                <article class="rig-card rig-card--{{ $statusClass[$l['status']] ?? 'ready' }}"
                         data-rig data-country="{{ $l['country'] }}" data-setting="{{ $l['setting'] }}"
                         data-state="{{ $l['state'] }}" data-hp="{{ $l['hp'] }}">
                    @if($l['sample'])<span class="rig-card__sample">Example listing</span>@endif
                    <header class="rig-card__head">
                        <p class="rig-card__ref"><span>Rig</span> <bdi>#{{ $l['ref'] }}</bdi></p>
                        <span class="rig-status rig-status--{{ $statusClass[$l['status']] ?? 'ready' }}"><span class="dot"></span>{{ $l['status'] }}</span>
                    </header>
                    <h3 class="rig-card__title"><bdi>{{ $l['hp'] }}</bdi> <span>{{ $l['type'] }}</span></h3>
                    <p class="rig-card__where"><x-flag :code="$l['country']" :country="$c['name']"/> {{ $c['name'] }} <span aria-hidden="true">·</span> {{ $l['area'] }}</p>
                    <dl class="rig-card__specs">
                        <div><dt>Depth rating</dt><dd><bdi>{{ $l['depth'] }}</bdi></dd></div>
                        <div><dt>Available</dt><dd><bdi>{{ $l['available'] }}</bdi></dd></div>
                    </dl>
                    <ul class="rig-card__list">
                        @foreach($l['specs'] as $s)
                            <li><x-icon name="check"/> <bdi>{{ $s }}</bdi></li>
                        @endforeach
                    </ul>
                    <a href="#charter-rig" class="btn btn--dark rig-card__cta" data-rig-tab="charter-rig" data-rig-ref="{{ $l['ref'] }}">Request Specs / Charter via Black Gold <x-icon name="arrow"/></a>
                    <p class="rig-card__lock"><x-icon name="shield"/> Owner details protected by Black Gold</p>
                </article>
            @endforeach

            <div class="rig-empty" data-rig-empty hidden>
                <x-icon name="search"/>
                <h3>No listed rig matches these filters yet</h3>
                <p>Tell us the rig you need. Our desk searches its partner network, including rigs that are not listed publicly.</p>
                <a href="#charter-rig" class="btn btn--gold" data-rig-tab="charter-rig">Request Rig Charter <x-icon name="arrow"/></a>
            </div>
        </div>
    </div>
</section>

{{-- WHY THE DESK --}}
<section class="section rig-why">
    <div class="container">
        <div class="section__head">
            <p class="eyebrow">Why charter through Black Gold</p>
            <h2 class="section__title">More than a rig directory</h2>
            <p class="section__sub">We broker the contract and stay on to help you start drilling sooner.</p>
        </div>
        <div class="rig-why__grid">
            <article class="rig-why__card">
                <span class="rig-why__icon"><x-icon name="shield"/></span>
                <h3>Confidential brokerage</h3>
                <p>Rigs are listed by specification and location only. We screen every inquiry before any introduction is made.</p>
            </article>
            <article class="rig-why__card">
                <span class="rig-why__icon"><x-icon name="users"/></span>
                <h3>Crew-ready rigs</h3>
                <p>Need drillers, derrickmen, roughnecks or a full crew? We supply rig manpower alongside the rig.</p>
                <a href="{{ route('manpower') }}" class="link-arrow">Manpower recruitment <x-icon name="arrow"/></a>
            </article>
            <article class="rig-why__card">
                <span class="rig-why__icon"><x-icon name="clipboard"/></span>
                <h3>Inspection &amp; certification</h3>
                <p>Third-party rig inspection and certification readiness before mobilization, so the rig passes client acceptance first time.</p>
                <a href="{{ route('services') }}#audit-iso" class="link-arrow">Audit &amp; inspection <x-icon name="arrow"/></a>
            </article>
            <article class="rig-why__card">
                <span class="rig-why__icon"><x-icon name="wave"/></span>
                <h3>Wellsite services</h3>
                <p>Mud logging units and crews, plus HSE training, from the same team.</p>
                <a href="{{ route('services') }}#mud-logging" class="link-arrow">Mud logging <x-icon name="arrow"/></a>
            </article>
        </div>

        <div class="rig-flow">
            <div class="rig-flow__col">
                <h3><x-icon name="rig"/> For rig owners</h3>
                <ol>
                    <li><strong>Submit your rig</strong><span>Type, HP rating, location, status and earliest mobilization date.</span></li>
                    <li><strong>We verify and list it</strong><span>Anonymously, under a Black Gold reference ID, at no listing cost.</span></li>
                    <li><strong>Receive screened inquiries</strong><span>Only serious operators, with their requirement already qualified.</span></li>
                </ol>
            </div>
            <div class="rig-flow__col">
                <h3><x-icon name="briefcase"/> For operators</h3>
                <ol>
                    <li><strong>Tell us your requirement</strong><span>Rig spec, target field, spud window and contract duration.</span></li>
                    <li><strong>Get a matched shortlist</strong><span>Listed rigs plus availability from our partner network.</span></li>
                    <li><strong>Mobilize with support</strong><span>Crews, inspection and wellsite services from one desk.</span></li>
                </ol>
            </div>
        </div>
    </div>
</section>

{{-- INQUIRY DESK --}}
<section class="section section--muted" id="desk">
    <div class="container">
        <div class="section__head">
            <p class="eyebrow">Two-way inquiry desk</p>
            <h2 class="section__title">List a rig or charter one</h2>
            <p class="section__sub">Both forms go straight to our desk. We reply within one working day.</p>
        </div>

        <div class="tabs rig-tabs" data-rig-tabs data-open="{{ $openCharter ? 'charter-rig' : 'list-rig' }}">
            <div class="tabs__list" role="tablist">
                <button type="button" role="tab" id="tab-list-rig" aria-controls="list-rig" aria-selected="true"><x-icon name="rig"/> I have an idle rig</button>
                <button type="button" role="tab" id="tab-charter-rig" aria-controls="charter-rig" aria-selected="false"><x-icon name="briefcase"/> I need a rig</button>
            </div>

            {{-- Form A: rig owners --}}
            <div class="tabs__panel" role="tabpanel" id="list-rig" aria-labelledby="tab-list-rig">
                <h3>List an Idle Rig</h3>
                <p class="form-intro">For drilling contractors with warm or cold stacked rigs, or rigs coming off contract. Listing is free and anonymous.</p>

                @if(session('owner_success'))
                    <div class="alert alert--success" role="status">{{ session('owner_success') }}</div>
                @endif
                @if($errors->owner->any())
                    <div class="alert alert--error" role="alert">Please correct the highlighted fields.</div>
                @endif

                <form method="POST" action="{{ route('rig-hub.owner') }}" class="form" enctype="multipart/form-data" novalidate>
                    @csrf
                    <input type="hidden" name="_form" value="owner">
                    <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <div class="form__grid">
                        @include('partials.field', ['bag' => 'owner', 'name' => 'company_name', 'label' => 'Company name', 'required' => true])
                        @include('partials.field', ['bag' => 'owner', 'name' => 'contact_person', 'label' => 'Contact person', 'required' => true])
                        @include('partials.field', ['bag' => 'owner', 'name' => 'email', 'label' => 'Corporate email', 'type' => 'email', 'required' => true])
                        @include('partials.field', ['bag' => 'owner', 'name' => 'whatsapp', 'label' => 'WhatsApp number', 'type' => 'tel', 'required' => true])
                        @include('partials.field', ['bag' => 'owner', 'name' => 'country', 'label' => 'Country', 'type' => 'select', 'options' => $formCountries, 'required' => true])
                        @include('partials.field', ['bag' => 'owner', 'name' => 'location', 'label' => 'Current rig location', 'placeholder' => 'e.g. Rumaila field, Basra', 'required' => true])
                        @include('partials.field', ['bag' => 'owner', 'name' => 'rig_type', 'label' => 'Rig type', 'type' => 'select', 'options' => $hub['rig_types'], 'required' => true])
                        @include('partials.field', ['bag' => 'owner', 'name' => 'hp_rating', 'label' => 'HP rating', 'type' => 'select', 'options' => $hub['hp_ratings'], 'required' => true])
                        @include('partials.field', ['bag' => 'owner', 'name' => 'rig_status', 'label' => 'Current status', 'type' => 'select', 'options' => $hub['owner_statuses'], 'required' => true])
                        @include('partials.field', ['bag' => 'owner', 'name' => 'mobilization_date', 'label' => 'Earliest mobilization date', 'type' => 'date'])
                        @php $specError = $errors->owner->first('spec_sheet'); @endphp
                        <div class="field field--wide {{ $specError ? 'is-invalid' : '' }}">
                            <label for="owner_spec_sheet">Spec sheet (PDF, optional, max 10 MB)</label>
                            <input id="owner_spec_sheet" name="spec_sheet" type="file" accept=".pdf,application/pdf">
                            @if($specError)<p class="field__error">{{ $specError }}</p>@endif
                        </div>
                        @include('partials.field', ['bag' => 'owner', 'name' => 'message', 'label' => 'Anything else we should know', 'type' => 'textarea', 'wide' => true])
                    </div>
                    <fieldset class="consent-box">
                        <legend>Your consent <span class="req" aria-hidden="true">*</span></legend>
                        <label class="consent @error('consent', 'owner') is-invalid @enderror">
                            <input type="checkbox" name="consent" value="1" required @checked(old('_form') === 'owner' && old('consent'))>
                            <span>I confirm that I am providing these details voluntarily, and I give Black Gold Consultants my explicit consent to store and process them to list this rig anonymously and contact me about charter inquiries.</span>
                        </label>
                        @error('consent', 'owner')<p class="field__error">{{ $message }}</p>@enderror
                        <p class="consent-box__note">Your company name and contact details are never published. You can withdraw your consent at any time by emailing <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>. Read our <a href="{{ route('privacy') }}" target="_blank" rel="noopener">Privacy Policy</a>.</p>
                    </fieldset>
                    <button type="submit" class="btn btn--gold">Submit Rig for Listing <x-icon name="arrow"/></button>
                </form>
            </div>

            {{-- Form B: operators / clients --}}
            <div class="tabs__panel" role="tabpanel" id="charter-rig" aria-labelledby="tab-charter-rig" hidden>
                <h3>Request Rig Charter</h3>
                <p class="form-intro">For operators and clients who need a rig. Add crews, inspection or mud logging and we will quote it all together.</p>

                @if(session('charter_success'))
                    <div class="alert alert--success" role="status">{{ session('charter_success') }}</div>
                @endif
                @if($errors->charter->any())
                    <div class="alert alert--error" role="alert">Please correct the highlighted fields.</div>
                @endif

                <form method="POST" action="{{ route('rig-hub.charter') }}" class="form" novalidate>
                    @csrf
                    <input type="hidden" name="_form" value="charter">
                    <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <div class="form__grid">
                        @include('partials.field', ['bag' => 'charter', 'name' => 'company_name', 'label' => 'Company name', 'required' => true])
                        @include('partials.field', ['bag' => 'charter', 'name' => 'contact_person', 'label' => 'Contact person', 'required' => true])
                        @include('partials.field', ['bag' => 'charter', 'name' => 'email', 'label' => 'Corporate email', 'type' => 'email', 'required' => true])
                        @include('partials.field', ['bag' => 'charter', 'name' => 'whatsapp', 'label' => 'WhatsApp number', 'type' => 'tel', 'required' => true])
                        @include('partials.field', ['bag' => 'charter', 'name' => 'country', 'label' => 'Target country', 'type' => 'select', 'options' => $formCountries, 'required' => true])
                        @include('partials.field', ['bag' => 'charter', 'name' => 'location', 'label' => 'Oilfield / location', 'placeholder' => 'e.g. West Qurna'])
                        @include('partials.field', ['bag' => 'charter', 'name' => 'rig_type', 'label' => 'Required rig type', 'type' => 'select', 'options' => $hub['rig_types'], 'required' => true])
                        @include('partials.field', ['bag' => 'charter', 'name' => 'hp_rating', 'label' => 'HP rating', 'type' => 'select', 'options' => $hub['hp_ratings']])
                        @include('partials.field', ['bag' => 'charter', 'name' => 'depth_rating', 'label' => 'Depth rating', 'placeholder' => 'e.g. 18,000 ft'])
                        @include('partials.field', ['bag' => 'charter', 'name' => 'spud_window', 'label' => 'Expected spud / start window', 'placeholder' => 'e.g. March 2027', 'required' => true])
                        @include('partials.field', ['bag' => 'charter', 'name' => 'contract_duration', 'label' => 'Estimated contract duration', 'placeholder' => 'e.g. 2 years + 1 year option'])
                        @include('partials.field', ['bag' => 'charter', 'name' => 'rig_ref', 'label' => 'Rig reference (if you saw one)', 'placeholder' => 'e.g. BG-IRQ-01'])
                        @php $picked = old('_form') === 'charter' ? (array) old('services', []) : []; @endphp
                        <fieldset class="field field--wide rig-services">
                            <legend>Additional services needed</legend>
                            <div class="rig-services__grid">
                                @foreach($hub['extra_services'] as $svc)
                                    <label class="rig-check"><input type="checkbox" name="services[]" value="{{ $svc }}" @checked(in_array($svc, $picked, true))> <span>{{ $svc }}</span></label>
                                @endforeach
                            </div>
                        </fieldset>
                        @include('partials.field', ['bag' => 'charter', 'name' => 'message', 'label' => 'Anything else we should know', 'type' => 'textarea', 'wide' => true])
                    </div>
                    <fieldset class="consent-box">
                        <legend>Your consent <span class="req" aria-hidden="true">*</span></legend>
                        <label class="consent @error('consent', 'charter') is-invalid @enderror">
                            <input type="checkbox" name="consent" value="1" required @checked(old('_form') === 'charter' && old('consent'))>
                            <span>I confirm that I am providing these details voluntarily, and I give Black Gold Consultants my explicit consent to store and process them to handle this request and contact me about it.</span>
                        </label>
                        @error('consent', 'charter')<p class="field__error">{{ $message }}</p>@enderror
                        <p class="consent-box__note">You can withdraw your consent at any time by emailing <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>. Read our <a href="{{ route('privacy') }}" target="_blank" rel="noopener">Privacy Policy</a>.</p>
                    </fieldset>
                    <button type="submit" class="btn btn--gold">Send Charter Request <x-icon name="arrow"/></button>
                </form>
            </div>
        </div>

        <p class="rig-disclaimer"><strong>Disclaimer.</strong> Macro counts cite dated public sources. Availability and estimated crew numbers are verified manually or through partner submissions, and are provided for information only. Black Gold Consultants does not publish rig owners’ identities or contact details.</p>
    </div>
</section>
@endsection
