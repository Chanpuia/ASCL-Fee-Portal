@extends('layouts.app')
@section('title', $entity->name . ' — Fee Plans')

@section('content')
<a href="{{ url()->previous() }}" class="back-link">← Back</a>

<h1 class="page-title">{{ $entity->name }}</h1>
<p class="page-subtitle">Select a fee plan to proceed with payment.</p>

<div class="link-list">
    @forelse($plans as $plan)
        <a href="{{ route('payment.pay', $plan) }}">
            <span>
                <strong>{{ $plan->name }}</strong>
                @if($plan->description)
                    <br><small style="color:var(--muted);font-weight:400;">{{ $plan->description }}</small>
                @endif
            </span>
            <span>
                <span class="amount">₹{{ number_format($plan->amount, 0) }}</span>
                <span class="arrow" style="margin-left:12px">›</span>
            </span>
        </a>
    @empty
        <div style="padding:20px;color:var(--muted);text-align:center;">No fee plans available.</div>
    @endforelse
</div>
@endsection