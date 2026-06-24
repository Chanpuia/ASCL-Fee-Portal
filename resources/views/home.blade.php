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



@endsection