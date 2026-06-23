@extends('layouts.app')
@section('title', 'Payment Submitted — ASCL Fee Portal')

@section('content')
<div class="confirmation-box">
    <div class="check">✅</div>
    <h2>Submission Received</h2>
    <p>
        Your payment details have been submitted successfully.
        Please allow <strong>1–2 working days</strong> for verification.
        You will be contacted if there are any issues.
    </p>
    <a href="{{ route('home') }}" class="btn btn-primary" style="display:inline-block;width:auto;padding:11px 32px;">
        Return to Home
    </a>
</div>
@endsection