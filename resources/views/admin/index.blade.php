@extends('layouts.admin')
@section('title', 'Subscriptions — ASCL Admin')

@section('content')
<div class="admin-page-header">
    <h1 class="admin-page-title">Subscription Overview</h1>
    <p class="admin-page-sub">{{ $subscriptions->count() }} active subscription{{ $subscriptions->count() === 1 ? '' : 's' }}</p>
</div>

@if(session('success'))
    <div class="admin-flash admin-flash--success">{{ session('success') }}</div>
@endif

@if($subscriptions->isEmpty())
    <div class="admin-empty">
        <div class="admin-empty-icon">📋</div>
        <div class="admin-empty-text">No active subscriptions found.</div>
    </div>
@else
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Department</th>
                    <th>Service</th>
                    <th>Cycle</th>
                    <th>Amount</th>
                    <th>Start Date</th>
                    <th>Next Due Date</th>
                    <th>Countdown</th>
                    <th>Late Fee</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subscriptions as $sub)
                @php
                    $lf        = $sub->lateFeeData;
                    $overdue   = $lf['is_overdue'];
                    $dueDate   = $lf['due_date'];
                    $today     = \Carbon\Carbon::today();
                    $daysUntil = $dueDate ? (int) $today->diffInDays($dueDate, false) : null;
                @endphp
                <tr class="{{ $overdue ? 'admin-row--overdue' : '' }}">
                    <td class="admin-cell-dept">{{ $sub->department->name }}</td>
                    <td>{{ $sub->service->name }}</td>
                    <td class="admin-muted">{{ $sub->billing_cycle }}</td>
                    <td>₹{{ number_format($lf['base_amount'], 2) }}</td>
                    <td class="admin-muted">{{ $sub->start_date->format('d M Y') }}</td>
                    <td>
                        @if($dueDate)
                            {{ $dueDate->format('d M Y') }}
                        @else
                            <span class="admin-muted">—</span>
                        @endif
                    </td>
                    <td>
                        @if(! $dueDate)
                            <span class="admin-muted">—</span>
                        @elseif($overdue)
                            <span class="admin-badge admin-badge--overdue">{{ $lf['days_late'] }}d overdue</span>
                        @elseif($daysUntil === 0)
                            <span class="admin-badge admin-badge--due">Due today</span>
                        @elseif($daysUntil <= 7)
                            <span class="admin-badge admin-badge--soon">{{ $daysUntil }}d left</span>
                        @else
                            <span class="admin-badge admin-badge--ok">{{ $daysUntil }}d left</span>
                        @endif
                    </td>
                  <td>
                        @if($overdue && $lf['late_fee'] > 0)
                            <span class="admin-late-fee">₹{{ number_format($lf['late_fee'], 2) }}</span>
                        @else
                            <span class="admin-muted">—</span>
                        @endif
                    </td>
                    <td>
                        @if(! $sub->is_active)
                            <span class="admin-badge" style="background:#F3F4F6;color:#6B7280;">Inactive</span>
                        @elseif($overdue)
                            <span class="admin-badge admin-badge--overdue">Overdue</span>
                        @elseif($daysUntil !== null && $daysUntil <= 7)
                            <span class="admin-badge admin-badge--soon">Due Soon</span>
                        @else
                            <span class="admin-badge admin-badge--ok">Active</span>
                        @endif
                    </td>
                    <td>
                        <form method="POST"
                              action="{{ route('admin.confirm', $sub) }}"
                              onsubmit="return confirm('Confirm payment received for {{ addslashes($sub->department->name) }} — {{ addslashes($sub->service->name) }}?')">
                            @csrf
                            <button type="submit" class="admin-btn admin-btn--paid">
                                ✓ Confirm Payment
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection