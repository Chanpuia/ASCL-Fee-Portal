@extends('layouts.admin')

@section('title', 'Pending Submissions — ASCL Admin')

@section('content')
<div class="admin-page-header">
    <h1 class="admin-page-title">Pending Payment Submissions</h1>
    <p class="admin-page-sub">
        {{ $submissions->count() }} submission{{ $submissions->count() === 1 ? '' : 's' }} awaiting review
    </p>
</div>

@if($submissions->isEmpty())
    <div class="admin-empty">
        <div class="admin-empty-icon">✅</div>
        <div class="admin-empty-text">No pending submissions. All caught up.</div>
    </div>
@else
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Department</th>
                    <th>Service</th>
                    <th>Plan</th>
                    <th>Payer</th>
                    <th>UTR / Reference</th>
                    <th>Amount</th>
                    <th>Due Date</th>
                    <th>Days Overdue</th>
                    <th>Submitted</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($submissions as $sub)
                <tr>
                    <td>{{ $sub->feePlan->department->name ?? '—' }}</td>
                    <td>{{ $sub->feePlan->service->name ?? '—' }}</td>
                    <td>{{ $sub->feePlan->name }}</td>
                    <td>
                        <div class="admin-payer-name">{{ $sub->payer_name }}</div>
                        @if($sub->payer_phone)
                            <div class="admin-payer-meta">{{ $sub->payer_phone }}</div>
                        @endif
                        @if($sub->payer_email)
                            <div class="admin-payer-meta">{{ $sub->payer_email }}</div>
                        @endif
                    </td>
                    <td><code class="admin-utr">{{ $sub->upi_reference_number }}</code></td>
                    <td>
                        <div class="admin-amount">₹{{ number_format($sub->total_amount, 2) }}</div>
                        @if($sub->late_fee_amount > 0)
                            <div class="admin-amount-meta">incl. ₹{{ number_format($sub->late_fee_amount, 2) }} late fee</div>
                        @endif
                    </td>
                    <td>
                        @if($sub->due_date)
                            {{ \Carbon\Carbon::parse($sub->due_date)->format('d M Y') }}
                        @else
                            <span class="admin-muted">First payment</span>
                        @endif
                    </td>
                    <td>
                        @if($sub->days_overdue > 0)
                            <span class="admin-badge admin-badge--overdue">{{ $sub->days_overdue }}d</span>
                        @else
                            <span class="admin-badge admin-badge--ontime">On time</span>
                        @endif
                    </td>
                    <td class="admin-muted">{{ $sub->created_at->format('d M Y, H:i') }}</td>
                    <td>
                        <div class="admin-action-form">
                            <form method="POST" action="{{ route('admin.submissions.action', $sub) }}">
                                @csrf
                                <textarea
                                    name="remarks"
                                    class="admin-remarks"
                                    placeholder="Remarks (optional)"
                                    rows="2"
                                ></textarea>
                                <div class="admin-action-btns">
                                    <button type="submit" name="action" value="paid" class="admin-btn admin-btn--paid">
                                        ✓ Mark as Paid
                                    </button>
                                    <button type="submit" name="action" value="reject" class="admin-btn admin-btn--reject"
                                        onclick="return confirm('Reject this submission?')">
                                        ✗ Reject
                                    </button>
                                </div>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection