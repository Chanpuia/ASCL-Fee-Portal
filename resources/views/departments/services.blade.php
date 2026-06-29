@extends('layouts.app')
@section('title', $department->name . ' — Services')

@section('content')
<a href="{{ route('departments.index') }}" class="back-link">← Back to Departments</a>

<h1 class="page-title">{{ $department->name }}</h1>
<p class="page-subtitle">Select a service to pay, or view your subscription status.</p>

<div class="link-list">
    @forelse($services as $service)
        <div class="service-row">
            <a href="{{ route('departments.service.plans', [$department, $service]) }}" class="service-row-main">
                <span>
                    <strong>{{ $service->name }}</strong>
                    <br><small style="color:var(--muted);font-weight:400;">
                        ₹{{ number_format($service->base_amount, 0) }} / {{ $service->billing_cycle }}
                    </small>
                </span>
                <span class="arrow">›</span>
            </a>
            <a href="{{ route('departments.service.status', [$department, $service]) }}" class="service-row-status">
                View Status
            </a>
        </div>
    @empty
        <div style="padding:20px;color:var(--muted);text-align:center;">No subscribed services found.</div>
    @endforelse
</div>
@endsection