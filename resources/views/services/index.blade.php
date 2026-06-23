@extends('layouts.app')
@section('title', 'Services — ASCL Fee Portal')

@section('content')
<h1 class="page-title">Our Services</h1>
<p class="page-subtitle">Infrastructure and services managed by Aizawl Smart City Ltd.</p>

<div class="link-list">
    <a href="{{ route('ofc') }}">
        <span>
            <strong>Optic Fibre Cable (OFC)</strong>
            <br><small style="color:var(--muted);font-weight:400;">24-core fibre network across Aizawl — ₹0.70/metre</small>
        </span>
        <span class="arrow">›</span>
    </a>
    <a href="{{ route('cctv') }}">
        <span>
            <strong>Security Surveillance / CCTV</strong>
            <br><small style="color:var(--muted);font-weight:400;">City-wide CCTV network — footage access at ₹100</small>
        </span>
        <span class="arrow">›</span>
    </a>
</div>
@endsection