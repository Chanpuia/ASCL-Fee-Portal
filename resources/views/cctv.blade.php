@extends('layouts.app')
@section('title', 'Security Surveillance — ASCL')

@section('content')

{{-- Hero --}}
<div class="ofc-hero" style="background: linear-gradient(135deg, #1a3a5c 0%, #2d6099 100%);">
    <div class="ofc-hero-badge">ASCL Security</div>
    <h1 class="ofc-hero-title">Security Surveillance System</h1>
    <p class="ofc-hero-sub">City-wide CCTV network managed by ASCL — footage access available to the public on request.</p>
</div>

{{-- Info + Access --}}
<div class="ofc-two-col">
    <div class="card">
        <div class="card-body">
            <h2 class="card-title">About the System</h2>
            <p class="ofc-para">
                ASCL operates a city-wide IP-based CCTV surveillance network across key locations
                in Aizawl, all centrally monitored from the Integrated Command and Control Centre (ICCC).
                The system covers major roads, public spaces, and critical infrastructure.
            </p>
            <ul class="ofc-feature-list">
                <li>✔ IP-based HD cameras</li>
                <li>✔ 24/7 live monitoring at ICCC</li>
                <li>✔ Recorded footage with retention</li>
                <li>✔ Integrated with city traffic & safety systems</li>
            </ul>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 class="card-title">Public Footage Access</h2>
            <div class="ofc-price-box" style="background:#eef4fb;border-color:#b6cfea;">
                <span class="ofc-price" style="color:#1a3a5c;">₹100</span>
                <span class="ofc-price-unit">per request</span>
            </div>
            <p class="ofc-para" style="margin-top:14px;">
                Members of the public, legal representatives, or law enforcement may request
                access to specific CCTV footage by contacting the ASCL surveillance team.
                A processing fee of <strong>₹100</strong> applies per footage request.
            </p>
            <p class="ofc-para">
                Requests are subject to approval and must include the date, time, and
                location of the incident.
            </p>
        </div>
    </div>
</div>

{{-- Contact --}}
<div class="card" style="margin-top:24px;margin-bottom:8px;">
    <div class="card-body">
        <h2 class="card-title">Contact — Surveillance Division</h2>
        <div class="ofc-contacts" style="margin-top:16px;">
            <div class="ofc-contact-card">
                <div>
                    <div class="ofc-contact-name">Er. Jane Smith</div>
                    <div class="ofc-contact-role">Surveillance Systems Manager</div>
                    <a href="tel:+913892111222" class="ofc-contact-detail">+91 389 211 1222</a>
                    <a href="mailto:cctv@aizawlsmartcity.com" class="ofc-contact-detail"> cctv@aizawlsmartcity.com</a>
                </div>
            </div>
            <div class="ofc-contact-card">
                <div class="ofc-contact-icon"></div>
                <div>
                    <div class="ofc-contact-name">ASCL — ICCC Division</div>
                    <div class="ofc-contact-role">General Enquiries</div>
                    <a href="tel:+913892654321" class="ofc-contact-detail"> +91 389 265 4321</a>
                    <a href="mailto:info@aizawlsmartcity.com" class="ofc-contact-detail"> info@aizawlsmartcity.com</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection