@extends('layouts.app')
@section('title', $department->name . ' — Subscription Status')

@section('content')
<a href="{{ route('departments.index') }}" class="back-link">← Back to Departments</a>

<h1 class="page-title">{{ $department->name }}</h1>
<p class="page-subtitle">Subscription status for your ASCL services.</p>

@forelse($subscriptions as $sub)
    @php
        $lf      = $sub->lateFeeData;
        $overdue = $lf['is_overdue'];
        $dueDate = $lf['due_date'];
        $today   = \Carbon\Carbon::today();
        $daysUntil = $dueDate ? $today->diffInDays($dueDate, false) : null;
    @endphp

    <div class="status-card {{ $overdue ? 'status-card--overdue' : 'status-card--ok' }}">

        {{-- Service name + billing cycle --}}
        <div class="status-card-header">
            <div class="status-service-name">{{ $sub->service->name }}</div>
            <span class="status-badge {{ $overdue ? 'status-badge--overdue' : 'status-badge--ok' }}">
                {{ $overdue ? 'Overdue' : 'Active' }}
            </span>
        </div>

        <div class="status-card-body">

            {{-- Countdown --}}
            <div class="status-countdown {{ $overdue ? 'status-countdown--overdue' : '' }}">
                @if(! $dueDate)
                    <div class="status-countdown-num">—</div>
                    <div class="status-countdown-label">No due date yet</div>
                @elseif($overdue)
                    <div class="status-countdown-num">{{ $lf['days_late'] }}</div>
                    <div class="status-countdown-label">days overdue</div>
                @elseif($daysUntil === 0)
                    <div class="status-countdown-num">Today</div>
                    <div class="status-countdown-label">payment due</div>
                @else
                    <div class="status-countdown-num">{{ $daysUntil }}</div>
                    <div class="status-countdown-label">days until due</div>
                @endif
            </div>

            {{-- Details grid --}}
            <div class="status-details">
                <div class="status-detail-row">
                    <span class="status-detail-label">Billing Cycle</span>
                    <span class="status-detail-value">{{ $sub->billing_cycle }}</span>
                </div>
                <div class="status-detail-row">
                    <span class="status-detail-label">Amount</span>
                    <span class="status-detail-value">₹{{ number_format($lf['base_amount'], 2) }}</span>
                </div>
                @if($dueDate)
                <div class="status-detail-row">
                    <span class="status-detail-label">Next Due Date</span>
                    <span class="status-detail-value">{{ $dueDate->format('d M Y') }}</span>
                </div>
                @endif
                <div class="status-detail-row">
                    <span class="status-detail-label">Service Start</span>
                    <span class="status-detail-value">{{ $sub->start_date->format('d M Y') }}</span>
                </div>
                @if($overdue && $lf['late_fee'] > 0)
                <div class="status-detail-row status-detail-row--fee">
                    <span class="status-detail-label">Late Fee</span>
                    <span class="status-detail-value status-fee-amount">+ ₹{{ number_format($lf['late_fee'], 2) }}</span>
                </div>
                <div class="status-detail-row status-detail-row--total">
                    <span class="status-detail-label">Total Due</span>
                    <span class="status-detail-value status-total-amount">₹{{ number_format($lf['total'], 2) }}</span>
                </div>
                @endif
            </div>

        </div>
    </div>
@empty
    <div class="status-empty">No active subscriptions found for this department.</div>
@endforelse

@endsection