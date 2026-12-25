<section class="page-hero">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="container page-hero__inner">
        <nav class="crumbs" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            @foreach($crumbs ?? [] as $crumb)
                <span aria-hidden="true">/</span> <span>{{ $crumb }}</span>
            @endforeach
        </nav>
        <p class="eyebrow">{{ $eyebrow }}</p>
        <h1>{!! $title !!}</h1>
        <p class="hero__lead">{{ $lead }}</p>
        @isset($actions)
            <div class="hero__actions">{!! $actions !!}</div>
        @endisset
    </div>
</section>
