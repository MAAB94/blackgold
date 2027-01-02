@php
    $site = config('blackgold');
    $pk = $site['contacts']['pakistan'];
    $qa = $site['contacts']['qatar'];
    $waText = rawurlencode($site['whatsapp_message']);
    $social = array_filter($site['social']);
    $home = request()->routeIs('home') ? '' : route('home');
    $locales = \App\Http\Middleware\SetLocale::LOCALES;
    $locale = app()->getLocale();
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locales[$locale]['dir'] ?? 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $site['name'])</title>
    <meta name="description" content="@yield('description', $site['tagline'])">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $site['name'] }}">
    <meta property="og:title" content="@yield('title', $site['name'])">
    <meta property="og:description" content="@yield('description', $site['tagline'])">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#0d0d0f">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    @if($locale === 'ar')
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @endif
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=15">
    @foreach($locales as $code => $l)
        <link rel="alternate" hreflang="{{ $code }}" href="{{ url()->current() }}?lang={{ $code }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}?lang=en">

    @stack('head')
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    {{-- Sticky header --}}
    <header class="header" id="top">
        <div class="container header__inner">
            <a href="{{ route('home') }}" class="brand" aria-label="{{ $site['name'] }} home">
                @if(file_exists(public_path('images/logo.png')))
                    <img src="{{ asset('images/logo.png') }}" alt="{{ $site['name'] }} logo" class="brand__logo" width="160" height="56">
                @else
                    <span class="brand__mark" aria-hidden="true">BG</span>
                    <span class="brand__text">Black Gold<small>Consultants</small></span>
                @endif
            </a>

            <button class="nav-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Open menu">
                <span></span><span></span><span></span>
            </button>

            <nav class="nav" id="main-nav" aria-label="Main">
                <ul>
                    <li><a href="{{ $home }}#about">About</a></li>
                    <li><a href="{{ route('manpower') }}" @class(['is-active' => request()->routeIs('manpower')])>Manpower Recruitment</a></li>
                    <li class="has-dropdown">
                        <a href="{{ route('training.asp-csp') }}" @class(['is-active' => request()->routeIs('training.*')])>Training</a>
                        <ul class="dropdown">
                            <li><a href="{{ route('training.asp-csp') }}#training-hse">HSE Training &amp; Field Safety</a></li>
                            <li><a href="{{ route('training.asp-csp') }}#training-iso">ISO Training &amp; Lead Auditors</a></li>
                            <li><a href="{{ route('training.asp-csp') }}">ASP / CSP Exam Preparation</a></li>
                            <li><a href="{{ route('training.pmp') }}">PMP&reg; &amp; Leadership Programmes</a></li>
                            <li><a href="{{ route('training.asp-csp') }}#training-inspections">Equipment Inspection &amp; Operator Assessment</a></li>
                        </ul>
                    </li>
                    <li class="has-dropdown">
                        <a href="{{ route('services') }}" @class(['is-active' => request()->routeIs('services')])>Services</a>
                        <ul class="dropdown">
                            <li><a href="{{ route('services') }}">All Services</a></li>
                            <li><a href="{{ route('manpower') }}">Manpower Recruitment</a></li>
                            <li><a href="{{ route('services') }}#mud-logging">Mud Logging</a></li>
                            <li><a href="{{ route('training.asp-csp') }}">Training (ASP / CSP)</a></li>
                            <li><a href="{{ route('services') }}#consultancy">Consultancy</a></li>
                            <li><a href="{{ route('services') }}#audit-iso">Audit &amp; ISO</a></li>
                            <li><a href="{{ route('services') }}#equipment-inspection">Inspection &amp; Certification</a></li>
                            <li><a href="{{ route('services') }}#esg">ESG</a></li>
                            <li><a href="{{ route('alliance') }}">New HSE Horizon Alliance</a></li>
                        </ul>
                    </li>
                    <li><a href="{{ route('alliance') }}" @class(['is-active' => request()->routeIs('alliance')])>Alliance</a></li>
                    <li><a href="{{ route('markets') }}" @class(['is-active' => request()->routeIs('markets')])>Markets</a></li>
                    <li><a href="{{ route('rig-hub') }}" @class(['is-active' => request()->routeIs('rig-hub')])>Rig Hub</a></li>
                    <li><a href="{{ $home }}#jobs">Careers</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <div class="nav__ctas">
                    <a href="{{ $home }}#request-manpower" class="btn btn--outline btn--sm nav__cta">Request Manpower</a>
                    <a href="{{ $home }}#submit-cv" class="btn btn--gold btn--sm nav__cta">Submit CV</a>
                </div>
            </nav>

            <div class="lang" data-lang>
                <button type="button" class="lang__btn" aria-haspopup="true" aria-expanded="false" aria-label="Change language">
                    <x-icon name="globe"/> {{ strtoupper($locale) }} <span class="lang__caret" aria-hidden="true">▼</span>
                </button>
                <ul class="lang__menu">
                    @foreach($locales as $code => $l)
                        <li><a href="{{ url()->current() }}?lang={{ $code }}" lang="{{ $code }}" @if($code === $locale) aria-current="true" @endif>{{ $l['name'] }} <small>{{ strtoupper($code) }}</small></a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </header>

    <main id="main">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="footer" id="contact">
        <div class="container footer__grid">
            <div>
                <a href="{{ route('home') }}" class="brand brand--footer">
                    @if(file_exists(public_path('images/logo.png')))
                        <img src="{{ asset('images/logo.png') }}" alt="{{ $site['name'] }} logo" class="brand__logo" width="160" height="56" loading="lazy">
                    @else
                        <span class="brand__mark" aria-hidden="true">BG</span>
                        <span class="brand__text">Black Gold<small>Consultants</small></span>
                    @endif
                </a>
                <p class="footer__about">Manpower, training, ISO consultancy, audits, inspections, and third-party certifications, supporting employers across Qatar, Iraq, the Gulf, Africa, Europe, and global partner networks with vetted talent and rig availability intelligence.</p>
                @if($site['licence'])
                    <p class="footer__licence">OEP Licence No. {{ $site['licence'] }}</p>
                @endif
                @if($social)
                    <div class="social">
                        @foreach($social as $network => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}"><x-icon :name="$network"/></a>
                        @endforeach
                    </div>
                @endif
            </div>
            <div>
                <h3>Our services</h3>
                <ul>
                    <li><a href="{{ route('services') }}">All Services</a></li>
                    <li><a href="{{ route('manpower') }}">Manpower Recruitment</a></li>
                    <li><a href="{{ route('services') }}#mud-logging">Mud Logging</a></li>
                    <li><a href="{{ route('training.asp-csp') }}">ASP / CSP Exam Preparation</a></li>
                    <li><a href="{{ route('training.pmp') }}">PMP&reg; Exam Preparation</a></li>
                    <li><a href="{{ route('training.asp-csp') }}#courses">HSE &amp; ISO Courses</a></li>
                    <li><a href="{{ route('services') }}#consultancy">Consultancy</a></li>
                    <li><a href="{{ route('services') }}#audit-iso">Audit &amp; ISO</a></li>
                    <li><a href="{{ route('services') }}#esg">ESG</a></li>
                </ul>
                <h3 class="footer__h3-gap">Quick links</h3>
                <ul>
                    <li><a href="{{ $home }}#jobs">Careers</a></li>
                    <li><a href="{{ $home }}#submit-cv">Submit CV</a></li>
                    <li><a href="{{ route('markets') }}">Markets</a></li>
                    <li><a href="{{ route('rig-hub') }}">Rig Intelligence Hub</a></li>
                    <li><a href="{{ route('alliance') }}">New HSE Horizon Alliance</a></li>
                    <li><a href="{{ $home }}#faq">FAQ</a></li>
                </ul>
            </div>
            <div>
                <h3>Qatar head office</h3>
                <p>{{ $qa['address'] }}</p>
                @if($qa['phone'])<p><a href="tel:{{ preg_replace('/\s+/', '', $qa['phone']) }}">{{ $qa['phone'] }}</a></p>@endif
                <p><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></p>
                <p><a href="{{ route('markets') }}#offices" class="footer__more">Global presence &amp; markets &rarr;</a></p>
            </div>
            <div>
                <h3>Pakistan office</h3>
                <p>{{ $pk['address'] }}</p>
                <p><a href="tel:{{ preg_replace('/\s+/', '', $pk['phone']) }}">{{ $pk['phone'] }}</a></p>
                <p>{{ $site['hours'] }}</p>
            </div>
        </div>
        <div class="footer__fraud">
            <div class="container">
                <strong>Fraud notice:</strong> Black Gold Consultants never asks candidates for payment through personal accounts or social media messages. Verify any offer by calling our office directly.
            </div>
        </div>
        <div class="container footer__bottom">
            <span>&copy; {{ date('Y') }} {{ $site['name'] }}. All rights reserved.</span>
            <span class="footer__links"><a href="{{ route('privacy') }}">Privacy Policy</a> <a href="#top">Back to top &uarr;</a></span>
        </div>
    </footer>

    {{-- Floating WhatsApp --}}
    <div class="wa" data-wa>
        <div class="wa__menu" id="wa-menu" hidden>
            <p>Chat with us on WhatsApp</p>
            <a href="https://wa.me/{{ $pk['whatsapp'] }}?text={{ $waText }}" target="_blank" rel="noopener">Pakistan office</a>
            @if($qa['whatsapp'])
                <a href="https://wa.me/{{ $qa['whatsapp'] }}?text={{ $waText }}" target="_blank" rel="noopener">Qatar office</a>
            @endif
        </div>
        <button class="wa__btn" aria-expanded="false" aria-controls="wa-menu" aria-label="Chat on WhatsApp">
            <x-icon name="whatsapp"/>
        </button>
    </div>

    <script src="{{ asset('js/site.js') }}?v=5" defer></script>
    @stack('scripts')
    <span hidden id="i18n-found">found</span><span hidden id="i18n-nomatch">No match, ask us</span>
</body>
</html>
