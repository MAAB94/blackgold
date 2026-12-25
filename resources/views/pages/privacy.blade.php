@extends('layouts.app')

@section('title', 'Privacy Policy | Black Gold Consultants')
@section('description', 'How Black Gold Consultants collects, uses, shares and protects the personal data of candidates and clients, and how to exercise your data protection rights.')

@section('content')
<section class="page-hero">
    <div class="container">
        <nav class="crumbs" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span aria-hidden="true">/</span> <span>Privacy Policy</span>
        </nav>
        <p class="eyebrow">Your data</p>
        <h1>Privacy{{ app()->getLocale() === 'de' ? '' : ' ' }}<span class="gold">Policy</span></h1>
        <p class="hero__lead">How we collect, use and protect the personal data you share with us.</p>
    </div>
</section>

<section class="section">
    <div class="container container--narrow legal">
        <p class="legal__updated">Last updated: <time datetime="{{ $site['privacy_version'] }}">{{ \Carbon\Carbon::parse($site['privacy_version'])->format('d.m.Y') }}</time></p>

        <h2>Who we are</h2>
        <p>Black Gold Consultants is the data controller for the personal data collected through this website. You can reach us at <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>.</p>

        <h2>What we collect</h2>
        <p>Candidates: your name, email, phone or WhatsApp number, trade, years of experience, preferred country, and the CV and certificates you upload.</p>
        <p>Clients: your company name, contact person, work email, phone, project country and the details of your manpower requirement.</p>

        <h2>Why we use it and our legal basis</h2>
        <p>We process your data only with your explicit consent, which you give by ticking the consent boxes on our forms. We use it to assess your application or request, match candidates with job openings, and contact you about them.</p>
        <p>With your consent, we may share a candidate's CV with prospective employers and alliance partners, including outside your country of residence. We never sell your data.</p>

        <h2>How long we keep it</h2>
        <p>We keep candidate CVs for up to 24 months after your last contact with us, and client requests for as long as needed to handle them. After that we delete them, or sooner if you ask.</p>

        <h2>How we protect it</h2>
        <p>Uploaded CVs are stored on a private server that is not publicly accessible, and only our recruitment team can view them.</p>

        <h2>Your rights</h2>
        <ul>
            <li>Access the personal data we hold about you.</li>
            <li>Correct data that is wrong or incomplete.</li>
            <li>Ask us to delete your data.</li>
            <li>Withdraw your consent at any time, without affecting processing done before you withdrew it.</li>
            <li>Ask us to restrict processing or to send your data to you in a portable format.</li>
            <li>Complain to your local data protection authority.</li>
        </ul>
        <p>To use any of these rights, email <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>. We reply within 30 days.</p>
    </div>
</section>
@endsection
