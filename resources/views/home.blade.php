@extends('layouts.app')
@section('title', 'ASCL Fee Portal — Home')

@section('content')

{{-- Hero --}}
<div class="home-hero">
    <div class="home-hero-inner">
        <p class="home-hero-badge">Official Portal</p>
        <h1>ASCL Fee Payment Portal</h1>
        <p>The official platform to view and pay subscription fees for services and departments under Aizawl Smart City Limited.</p>
        <div class="home-cta-row">
            <a href="{{ route('departments.index') }}" class="btn btn-hero-primary">Pay a Fee</a>
            <a href="{{ route('services.index') }}"    class="btn btn-hero-outline">Our Services</a>
        </div>
    </div>
</div>

{{-- How it works --}}
<div class="home-steps">
    <h2 class="home-section-title">How It Works</h2>
    <div class="steps-row">
        <div class="step-card">
            <div class="step-num">1</div>
            <div class="step-title">Select</div>
            <div class="step-desc">Choose your service or department from the list</div>
        </div>
        <div class="step-arrow">→</div>
        <div class="step-card">
            <div class="step-num">2</div>
            <div class="step-title">Pay</div>
            <div class="step-desc">Scan the UPI QR code or use the UPI ID to pay</div>
        </div>
        <div class="step-arrow">→</div>
        <div class="step-card">
            <div class="step-num">3</div>
            <div class="step-title">Submit</div>
            <div class="step-desc">Enter your UTR reference number to confirm</div>
        </div>
        <div class="step-arrow">→</div>
        <div class="step-card">
            <div class="step-num">4</div>
            <div class="step-title">Verified</div>
            <div class="step-desc">ASCL staff verify your payment within 1–2 working days</div>
        </div>
    </div>
</div>


@endsection