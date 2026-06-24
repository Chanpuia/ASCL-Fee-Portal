@extends('layouts.app')
@section('title', $service->name . ' Plans — ' . $department->name)

@section('content')
<a href="{{ route('departments.services', $department) }}" class="back-link">← Back to Services</a>

<h1 class="page-title">{{ $service->name }}</h1>
<p class="page-subtitle">{{ $department->name }} — select a fee plan to proceed.</p>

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
                <span class="arrow" style="margin-left:12px;">›</span>
            </span>
        </a>
    @empty
        <div style="padding:20px;color:var(--muted);text-align:center;">No plans available.</div>
    @endforelse
</div>
@endsection