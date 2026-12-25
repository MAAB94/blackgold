@extends('layouts.app')

@section('title', 'Black Gold Consultants | Oil & Gas Manpower Recruitment Qatar & Pakistan')
@section('description', 'Black Gold Consultants supplies certified oil and gas and construction manpower from Pakistan to Qatar, Iraq, Libya and the Gulf, with ASP/CSP safety training and ISO consultancy.')

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'EmploymentAgency',
    'name' => $site['name'],
    'url' => url('/'),
    'telephone' => $site['contacts']['pakistan']['phone'],
    'email' => $site['email'],
    'address' => [
        [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Al Shoumoukh Towers, Tower A, 6th Floor, Unit 4, C Ring Road',
            'addressLocality' => 'Doha',
            'addressCountry' => 'QA',
        ],
        [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Office Ground Floor, I-14/4, Street No. 77',
            'addressLocality' => 'Islamabad',
            'addressCountry' => 'PK',
        ],
    ],
    'areaServed' => ['Qatar', 'Iraq', 'Libya', 'Pakistan'],
    'sameAs' => array_values(array_filter($site['social'])),
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')

{{-- HERO SLIDER --}}
<section class="hero hero--slider" data-slider aria-roledescription="carousel" aria-label="Black Gold services">
    <div class="slides" aria-hidden="true">
        @foreach($site['slides'] as $i => $slide)
            @php $img = 'images/slider/'.$slide['image']; @endphp
            <div class="slide-bg {{ $i === 0 ? 'is-active' : '' }}"
                 @if(file_exists(public_path($img))) style="background-image:url('{{ asset($img) }}')" @endif></div>
        @endforeach
        <div class="slides__shade"></div>
    </div>
    <div class="container hero__inner">
        <div class="hero__copy">
            <div class="slide-captions">
                @foreach($site['slides'] as $i => $slide)
                    <div class="slide-caption {{ $i === 0 ? 'is-active' : '' }}" role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ count($site['slides']) }}" @if($i !== 0) aria-hidden="true" @endif>
                        <p class="eyebrow">{{ $slide['eyebrow'] }}</p>
                        @if($i === 0)
                            <h1>{!! $slide['title'] !!}</h1>
                        @else
                            <h2 class="h1">{!! $slide['title'] !!}</h2>
                        @endif
                        <p class="hero__lead">{{ $slide['text'] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="hero__actions">
                <a href="#request-manpower" class="btn btn--gold">Hire Manpower <x-icon name="arrow"/></a>
                <a href="#contact" class="btn btn--ghost">Contact Us</a>
            </div>
            <div class="slider-nav">
                <button class="slider-arrow" data-prev aria-label="Previous slide"><x-icon name="arrow" style="transform:rotate(180deg)"/></button>
                <div class="slider-dots" role="tablist">
                    @foreach($site['slides'] as $i => $slide)
                        <button class="slider-dot {{ $i === 0 ? 'is-active' : '' }}" data-dot="{{ $i }}" aria-label="Go to slide {{ $i + 1 }}: {{ $slide['eyebrow'] }}"><span></span></button>
                    @endforeach
                </div>
                <button class="slider-arrow" data-next aria-label="Next slide"><x-icon name="arrow"/></button>
            </div>
        </div>
        <div class="hero__card" aria-label="Quick help">
            <h2>How can we help you today?</h2>
            <a href="#request-manpower" class="help-link">
                <span class="help-link__icon"><x-icon name="briefcase"/></span>
                <span><strong>I need workers</strong><small>Send a manpower requirement</small></span>
                <x-icon name="arrow" class="help-link__arrow"/>
            </a>
            <a href="#submit-cv" class="help-link">
                <span class="help-link__icon"><x-icon name="file"/></span>
                <span><strong>I'm looking for a job</strong><small>Upload your CV in 2 minutes</small></span>
                <x-icon name="arrow" class="help-link__arrow"/>
            </a>
            <a href="{{ route('training.asp-csp') }}" class="help-link">
                <span class="help-link__icon"><x-icon name="cap"/></span>
                <span><strong>Training &amp; ISO</strong><small>ASP / CSP prep and ISO consultancy</small></span>
                <x-icon name="arrow" class="help-link__arrow"/>
            </a>
        </div>
    </div>
</section>

{{-- TRUST STRIP --}}
<section class="strip" aria-label="Highlights">
    <div class="container strip__grid">
        <div><x-icon name="globe"/><span><strong>4 continents</strong> Asia, Europe, Africa, Americas</span></div>
        <div><x-icon name="rig"/><span><strong>Oil &amp; gas focus</strong> Drilling, offshore, production</span></div>
        <div><x-icon name="shield"/><span><strong>HSE first</strong> Safety-trained crews</span></div>
        <div><x-icon name="handshake"/><span><strong>Strategic alliance</strong> with New HSE Horizon</span></div>
    </div>
</section>

{{-- ABOUT / HOW WE HELP --}}
<section class="section" id="about">
    <div class="container split">
        <div>
            <p class="eyebrow">About Black Gold</p>
            <h2 class="section__title">Field experience you can rely on</h2>
            <p>Black Gold Consultants is a manpower, training and consultancy company serving the oil and gas sector. Our team has hands-on field experience in Qatar, Iraq, Libya and Pakistan, so we understand the trades, certifications and site conditions your project demands.</p>
            <p>From a single specialist to a full rig crew, we manage the full cycle: requirement planning, sourcing, trade testing, medicals, visas and mobilisation.</p>
            <a href="#process" class="link-arrow">See our recruitment process <x-icon name="arrow"/></a>
        </div>
        <div class="why">
            <h3>Why choose us</h3>
            <ul>
                <li><x-icon name="check"/><span><strong>Sector specialists.</strong> We focus on oil, gas and construction, not general labour.</span></li>
                <li><x-icon name="check"/><span><strong>Verified candidates.</strong> Documents, experience and certificates are checked before shortlisting.</span></li>
                <li><x-icon name="check"/><span><strong>Safety built in.</strong> Our in-house HSE training raises the standard of every crew.</span></li>
                <li><x-icon name="check"/><span><strong>One point of contact.</strong> A dedicated coordinator from requirement to deployment.</span></li>
                <li><x-icon name="check"/><span><strong>Ethical recruitment.</strong> Transparent process with no hidden charges to candidates.</span></li>
            </ul>
        </div>
    </div>
</section>

{{-- SERVICES --}}
<section class="section section--dark" id="services">
    <div class="container">
        <div class="section__head">
            <p class="eyebrow">What we do</p>
            <h2 class="section__title">Our services</h2>
            <p class="section__sub">Four ways we help energy and construction companies build safe, capable teams.</p>
        </div>
        <div class="cards cards--4">
            <article class="card card--service">
                <span class="card__icon"><x-icon name="users"/></span>
                <h3>Manpower Recruitment</h3>
                <p>Skilled, semi-skilled and professional staff for rigs, plants and sites, sourced and trade-tested in Pakistan.</p>
                <a href="{{ route('manpower') }}" class="link-arrow">Learn more <x-icon name="arrow"/></a>
            </article>
            <article class="card card--service">
                <span class="card__icon"><x-icon name="cap"/></span>
                <h3>Training</h3>
                <p>ASP and CSP exam preparation and practical HSE courses that keep your workforce compliant and safe.</p>
                <a href="{{ route('training.asp-csp') }}" class="link-arrow">ASP / CSP course <x-icon name="arrow"/></a>
            </article>
            <article class="card card--service">
                <span class="card__icon"><x-icon name="clipboard"/></span>
                <h3>Consultancy</h3>
                <p>Workforce planning, HSE management systems and operational support for oil and gas projects.</p>
                <a href="{{ route('services') }}#consultancy" class="link-arrow">Learn more <x-icon name="arrow"/></a>
            </article>
            <article class="card card--service">
                <span class="card__icon"><x-icon name="award"/></span>
                <h3>Audit &amp; ISO</h3>
                <p>Implementation and internal audits for ISO 9001, ISO 14001 and ISO 45001 certification.</p>
                <a href="{{ route('services') }}#audit-iso" class="link-arrow">Learn more <x-icon name="arrow"/></a>
            </article>
        </div>
        <p class="svc-more"><a href="{{ route('services') }}" class="btn btn--ghost">View all services <x-icon name="arrow"/></a></p>
    </div>
</section>

{{-- INDUSTRIES --}}
<section class="section" id="industries">
    <div class="container">
        <div class="section__head">
            <p class="eyebrow">Industries</p>
            <h2 class="section__title">Crews for every stage of the energy value chain</h2>
        </div>
        <div class="cards cards--4">
            @php $icons = ['offshore' => 'wave', 'drilling' => 'rig', 'production' => 'factory', 'construction' => 'crane']; @endphp
            @foreach($site['industries'] as $industry)
                <article class="card card--industry">
                    <span class="card__icon card__icon--gold"><x-icon :name="$icons[$industry['key']]"/></span>
                    <h3>{{ $industry['title'] }}</h3>
                    <p>{{ $industry['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- PROCESS --}}
<section class="section section--muted" id="process">
    <div class="container">
        <div class="section__head">
            <p class="eyebrow">Our process</p>
            <h2 class="section__title">From requirement to site in five steps</h2>
        </div>
        <ol class="steps">
            <li><span class="steps__num">1</span><h3>Requirement</h3><p>We agree trades, headcount, certifications and start date with you.</p></li>
            <li><span class="steps__num">2</span><h3>Sourcing</h3><p>We search our database and advertise to reach qualified candidates.</p></li>
            <li><span class="steps__num">3</span><h3>Screening &amp; trade test</h3><p>Interviews, document checks and practical trade tests.</p></li>
            <li><span class="steps__num">4</span><h3>Medical &amp; visa</h3><p>Medicals, protector and visa processing handled end to end.</p></li>
            <li><span class="steps__num">5</span><h3>Mobilisation</h3><p>Travel, briefing and arrival on site, with follow-up after deployment.</p></li>
        </ol>
    </div>
</section>

{{-- LATEST JOBS --}}
<section class="section" id="jobs">
    <div class="container">
        <div class="section__head section__head--row">
            <div>
                <p class="eyebrow">Careers</p>
                <h2 class="section__title">Latest job openings</h2>
            </div>
            <a href="#submit-cv" class="btn btn--outline">Submit a general CV</a>
        </div>

        @if($jobs->isEmpty())
            <p class="empty">No openings are listed right now. Submit your CV and we will contact you when a matching role opens.</p>
        @else
            <div class="jobs">
                @foreach($jobs as $job)
                    <article class="job">
                        <div class="job__top">
                            <span class="badge">{{ $job->industry ?? $job->trade }}</span>
                            @if($job->vacancies)<span class="job__count">{{ $job->vacancies }} {{ Str::plural('vacancy', $job->vacancies) }}</span>@endif
                        </div>
                        <h3>{{ $job->title }}</h3>
                        <ul class="job__meta">
                            <li><x-icon name="pin"/> {{ $job->country }}</li>
                            @if($job->salary_range)<li><x-icon name="briefcase"/> {{ $job->salary_range }}</li>@endif
                            @if($job->closing_date)<li><x-icon name="calendar"/> Closes {{ $job->closing_date->format('d M Y') }}</li>@endif
                        </ul>
                        <a href="#submit-cv" class="btn btn--gold btn--sm" data-apply="{{ $job->id }}" data-trade="{{ $job->title }}">Apply Now</a>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ALLIANCE --}}
<section class="section ally" id="alliance">
    <div class="container">
        <div class="section__head ally__head">
            <p class="eyebrow">Strategic Alliance</p>
            <h2 class="section__title">One partnership: the right people, working safely</h2>
            <p class="section__sub">Black Gold supplies the workforce. New HSE Horizon brings process-safety expertise. Together, clients get verified crews and the safety systems to protect them.</p>
        </div>

        <div class="ally__map">
            {{-- Black Gold --}}
            <article class="ally__partner ally__partner--bg">
                <div class="ally__brand">
                    <span class="ally__mark"><img src="{{ asset('images/favicon.png') }}" alt="Black Gold Consultants logo" width="56" height="56"></span>
                    <div><strong>Black Gold Consultants</strong><small>Pakistan &middot; Qatar &middot; Italy</small></div>
                </div>
                <p class="ally__role">Manpower &amp; training</p>
                <ul>
                    <li><x-icon name="users"/> Skilled oil &amp; gas crews</li>
                    <li><x-icon name="clipboard"/> Screening and trade testing</li>
                    <li><x-icon name="plane"/> Visa and mobilisation</li>
                    <li><x-icon name="cap"/> ASP / CSP and HSE training</li>
                </ul>
            </article>

            {{-- Connector --}}
            <div class="ally__link" aria-hidden="true">
                <svg class="ally__wire" viewBox="0 0 200 40" preserveAspectRatio="none">
                    <path d="M0 20 H200" />
                    <circle r="4" class="ally__pulse"><animateMotion dur="2.4s" repeatCount="indefinite" path="M0 20 H200"/></circle>
                    <circle r="4" class="ally__pulse ally__pulse--rev" opacity="0"><set attributeName="opacity" to="1" begin="1.2s"/><animateMotion dur="2.4s" begin="1.2s" repeatCount="indefinite" path="M200 20 H0"/></circle>
                </svg>
                <div class="ally__hub">
                    <x-icon name="handshake"/>
                    <span>Alliance</span>
                </div>
            </div>

            {{-- New HSE Horizon --}}
            <article class="ally__partner ally__partner--nhh">
                <div class="ally__brand">
                    <span class="ally__mark"><img src="{{ asset('images/new-hse-horizon-logo.png') }}" alt="New HSE Horizon logo" width="72" height="55"></span>
                    <div><strong>New HSE Horizon</strong><small>Canada &middot; Qatar</small></div>
                </div>
                <p class="ally__role">Process safety &amp; HSE systems</p>
                <ul>
                    <li><x-icon name="shield"/> Barrier management</li>
                    <li><x-icon name="search"/> HAZOP facilitation</li>
                    <li><x-icon name="award"/> MAH assurance</li>
                    <li><x-icon name="check"/> ISO-certified management systems</li>
                </ul>
            </article>
        </div>

        {{-- Combined outcome --}}
        <div class="ally__result">
            <div class="ally__arrow" aria-hidden="true"></div>
            <h3>What clients get</h3>
            <div class="ally__outcomes">
                <div><span>1</span><strong>Safety-ready crews</strong><p>Workers trained and verified against HSE standards before they reach site.</p></div>
                <div><span>2</span><strong>One point of contact</strong><p>Manpower and process-safety support coordinated through a single partnership.</p></div>
                <div><span>3</span><strong>Marine &amp; offshore coverage</strong><p>Support for high-hazard operations across Qatar, the Gulf and beyond.</p></div>
            </div>
            <div class="ally__actions">
                <a href="{{ $home ?? '' }}#request-manpower" class="btn btn--gold">Request safety-ready manpower</a>
                <a href="{{ route('alliance') }}" class="btn btn--outline">Explore the alliance</a>
            </div>
        </div>
    </div>
</section>

{{-- FORMS --}}
<section class="section section--muted" id="get-started">
    <div class="container">
        <div class="section__head">
            <p class="eyebrow">Get started</p>
            <h2 class="section__title">Tell us what you need</h2>
        </div>

        <div class="tabs" data-tabs>
            <div class="tabs__list" role="tablist">
                <button role="tab" id="tab-manpower" aria-controls="request-manpower" aria-selected="true">I'm an employer</button>
                <button role="tab" id="tab-cv" aria-controls="submit-cv" aria-selected="false">I'm a candidate</button>
            </div>

            {{-- Request Manpower --}}
            <div class="tabs__panel" role="tabpanel" id="request-manpower" aria-labelledby="tab-manpower">
                <h3>Request Manpower</h3>
                <p class="form-intro">Share your requirement and we will reply within one working day.</p>

                @if(session('manpower_success'))
                    <div class="alert alert--success" role="status">{{ session('manpower_success') }}</div>
                @endif
                @if($errors->manpower->any())
                    <div class="alert alert--error" role="alert">Please correct the highlighted fields.</div>
                @endif

                <form method="POST" action="{{ route('manpower.store') }}" class="form" novalidate>
                    @csrf
                    <input type="hidden" name="_form" value="manpower">
                    <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <div class="form__grid">
                        @include('partials.field', ['bag' => 'manpower', 'name' => 'company_name', 'label' => 'Company name', 'required' => true])
                        @include('partials.field', ['bag' => 'manpower', 'name' => 'contact_person', 'label' => 'Contact person', 'required' => true])
                        @include('partials.field', ['bag' => 'manpower', 'name' => 'email', 'label' => 'Work email', 'type' => 'email', 'required' => true])
                        @include('partials.field', ['bag' => 'manpower', 'name' => 'phone', 'label' => 'Phone / WhatsApp', 'type' => 'tel', 'required' => true])
                        @include('partials.field', ['bag' => 'manpower', 'name' => 'country', 'label' => 'Project country', 'type' => 'select', 'options' => $site['countries'], 'required' => true])
                        @include('partials.field', ['bag' => 'manpower', 'name' => 'industry', 'label' => 'Industry', 'type' => 'select', 'options' => array_column($site['industries'], 'title')])
                        @include('partials.field', ['bag' => 'manpower', 'name' => 'positions', 'label' => 'Positions / trades needed', 'placeholder' => 'e.g. 10 Derrickmen, 5 Welders', 'required' => true, 'wide' => true])
                        @include('partials.field', ['bag' => 'manpower', 'name' => 'headcount', 'label' => 'Total headcount', 'type' => 'number'])
                        @include('partials.field', ['bag' => 'manpower', 'name' => 'start_date', 'label' => 'Required start date', 'type' => 'date'])
                        @include('partials.field', ['bag' => 'manpower', 'name' => 'message', 'label' => 'Additional details', 'type' => 'textarea', 'wide' => true])
                    </div>
                    <fieldset class="consent-box">
                        <legend>Your consent <span class="req" aria-hidden="true">*</span></legend>
                        <label class="consent @error('consent', 'manpower') is-invalid @enderror">
                            <input type="checkbox" name="consent" value="1" required @checked(old('_form') === 'manpower' && old('consent'))>
                            <span>I confirm that I am providing these details voluntarily, and I give Black Gold Consultants my explicit consent to store and process them to handle this request and contact me about it.</span>
                        </label>
                        @error('consent', 'manpower')<p class="field__error">{{ $message }}</p>@enderror
                        <p class="consent-box__note">You can withdraw your consent at any time by emailing <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>. Read our <a href="{{ route('privacy') }}" target="_blank" rel="noopener">Privacy Policy</a>.</p>
                    </fieldset>
                    <button type="submit" class="btn btn--gold">Send Request <x-icon name="arrow"/></button>
                </form>
            </div>

            {{-- Submit CV --}}
            <div class="tabs__panel" role="tabpanel" id="submit-cv" aria-labelledby="tab-cv" hidden>
                <h3>Submit your CV</h3>
                <p class="form-intro">Applying is free. Upload your CV and certificates as one PDF or Word file (max 5 MB).</p>

                @if(session('cv_success'))
                    <div class="alert alert--success" role="status">{{ session('cv_success') }}</div>
                @endif
                @if($errors->cv->any())
                    <div class="alert alert--error" role="alert">Please correct the highlighted fields.</div>
                @endif

                <form method="POST" action="{{ route('cv.store') }}" class="form" enctype="multipart/form-data" novalidate>
                    @csrf
                    <input type="hidden" name="_form" value="cv">
                    <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <input type="hidden" name="job_opening_id" value="{{ old('job_opening_id') }}" data-job-id>
                    <div class="form__grid">
                        @include('partials.field', ['bag' => 'cv', 'name' => 'full_name', 'label' => 'Full name', 'required' => true])
                        @include('partials.field', ['bag' => 'cv', 'name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true])
                        @include('partials.field', ['bag' => 'cv', 'name' => 'phone', 'label' => 'Phone / WhatsApp', 'type' => 'tel', 'required' => true])
                        @include('partials.field', ['bag' => 'cv', 'name' => 'trade', 'label' => 'Trade / position applied for', 'required' => true])
                        @include('partials.field', ['bag' => 'cv', 'name' => 'experience_years', 'label' => 'Years of experience', 'type' => 'number'])
                        @include('partials.field', ['bag' => 'cv', 'name' => 'preferred_country', 'label' => 'Preferred country', 'type' => 'select', 'options' => $site['countries']])
                        @include('partials.field', ['bag' => 'cv', 'name' => 'cv', 'label' => 'CV and certificates (PDF or Word)', 'type' => 'file', 'required' => true, 'wide' => true])
                    </div>
                    <fieldset class="consent-box">
                        <legend>Your consent <span class="req" aria-hidden="true">*</span></legend>
                        <label class="consent @error('consent', 'cv') is-invalid @enderror">
                            <input type="checkbox" name="consent" value="1" required @checked(old('_form') === 'cv' && old('consent'))>
                            <span>I confirm that I am providing my personal data, CV and certificates voluntarily, and I give Black Gold Consultants my explicit consent to store and process them for recruitment and to contact me about job opportunities.</span>
                        </label>
                        @error('consent', 'cv')<p class="field__error">{{ $message }}</p>@enderror
                        <label class="consent @error('consent_share', 'cv') is-invalid @enderror">
                            <input type="checkbox" name="consent_share" value="1" required @checked(old('_form') === 'cv' && old('consent_share'))>
                            <span>I agree that my CV may be shared with prospective employers and partners, including outside my country of residence, for the purpose of job placement.</span>
                        </label>
                        @error('consent_share', 'cv')<p class="field__error">{{ $message }}</p>@enderror
                        <p class="consent-box__note">You can withdraw your consent at any time and ask us to access, correct or delete your data by emailing <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>. Read our <a href="{{ route('privacy') }}" target="_blank" rel="noopener">Privacy Policy</a>.</p>
                    </fieldset>
                    <button type="submit" class="btn btn--gold">Submit CV <x-icon name="arrow"/></button>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="section" id="faq">
    <div class="container container--narrow">
        <div class="section__head">
            <p class="eyebrow">FAQ</p>
            <h2 class="section__title">Frequently asked questions</h2>
        </div>
        <div class="faq">
            @foreach($site['faqs'] as $faq)
                <details>
                    <summary>{{ $faq['q'] }}</summary>
                    <p>{{ $faq['a'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

{{-- GLOBAL PRESENCE MAP --}}
<section class="section section--dark geo-section" id="markets">
    <div class="container">
        <div class="geo-section__head">
            <div>
                <p class="eyebrow">Global Presence</p>
                <h2 class="section__title">Where we work</h2>
                <p class="section__sub">Head office in Qatar, an office in Pakistan, field presence across Europe, the Middle East, Africa and the USA, and alliance partners in Saudi Arabia and Canada.</p>
            </div>
            @include('partials.presence-stats')
        </div>
        @include('partials.presence-map', ['mapId' => 'geo-home'])
        <div class="geo-section__more">
            <a href="{{ route('markets') }}" class="btn btn--ghost">Explore our markets <x-icon name="arrow"/></a>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="cta">
    <div class="container cta__inner">
        <div>
            <h2>Need a crew on site soon?</h2>
            <p>Talk to our team today and get a mobilisation plan for your project.</p>
        </div>
        <div class="cta__actions">
            <a href="#request-manpower" class="btn btn--dark">Request Manpower</a>
            <a href="https://wa.me/{{ $site['contacts']['pakistan']['whatsapp'] }}?text={{ rawurlencode($site['whatsapp_message']) }}" class="btn btn--light" target="_blank" rel="noopener"><x-icon name="whatsapp"/> WhatsApp us</a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
@if($errors->cv->any() || session('cv_success'))
<script>window.BG_OPEN_TAB = 'cv';</script>
@endif
@endpush
