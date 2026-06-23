@extends('layouts.app')
@section('title', 'Contact Us — ASCL Fee Portal')

@section('content')

<h1 class="page-title">Contact Us</h1>

<div class="card" style="margin-bottom:16px;">
    <div class="card-body contact-section">

        {{-- Office Address --}}
        <div class="contact-block">
            <h2 class="contact-heading">Office Address</h2>
            <p class="contact-line">Urban Resource Centre Building</p>
            <p class="contact-line">Opposite Dte. Office of ACB</p>
            <p class="contact-line">New Secretariat Complex</p>
            <p class="contact-line">Pin - 796001, Aizawl, Mizoram</p>
            <p class="contact-line" style="margin-top:10px;">
                <a href="tel:03892335554" class="contact-link">0389 2335554</a>
                <span class="contact-muted"> (CEO)</span>
                &nbsp;&nbsp;
                <a href="tel:03892333737" class="contact-link">0389 2333737</a>
                <span class="contact-muted"> (Dy. CEO)</span>
            </p>
            <p class="contact-line" style="margin-top:6px;">
                <a href="mailto:smartcityaizawl@gmail.com" class="contact-link">smartcityaizawl@gmail.com</a>
            </p>
        </div>

        <hr class="contact-divider">


        {{-- Staff contacts --}}
        <div class="contact-block">
            <h2 class="contact-heading">Staff Contacts</h2>
            <div class="contact-staff-list">
                <div class="contact-staff-row">
                    <span class="contact-staff-num">1.</span>
                    <span class="contact-staff-name">Website Manager — Rony Zarzokima</span>
                    <a href="tel:8787783480" class="contact-link contact-staff-phone">8787783480</a>
                </div>
            </div>
        </div>

        <hr class="contact-divider">

        {{-- Grievance --}}
        <div class="contact-block">
            <h2 class="contact-heading">Grievance Redressal Officer</h2>
            <p class="contact-line">
                Lawrence Lalrammawia
                <span class="contact-muted">(Asst. Administrative Officer)</span>
            </p>
        </div>

    </div>
</div>

@endsection