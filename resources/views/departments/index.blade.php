@extends('layouts.app')
@section('title', 'Departments — ASCL Fee Portal')

@section('content')
<h1 class="page-title">Subcribers</h1>
<p class="page-subtitle">Choose your department to see the services you are subscribed to.</p>

<div class="link-list">
    @forelse($departments as $dept)
        <a href="{{ route('departments.services', $dept) }}">
            <span>{{ $dept->name }}</span>
            <span class="arrow">›</span>
        </a>
    @empty
        <div style="padding:20px;color:var(--muted);text-align:center;">No departments available.</div>
    @endforelse
</div>
@endsection