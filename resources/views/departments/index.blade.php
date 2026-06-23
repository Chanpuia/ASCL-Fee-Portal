@extends('layouts.app')
@section('title', 'Departments — ASCL Fee Portal')

@section('content')
<h1 class="page-title">Departments</h1>
<p class="page-subtitle">Select your department to view fee plans.</p>

<div class="link-list">
    @forelse($departments as $dept)
        <a href="{{ route('departments.plans', $dept) }}">
            <span>{{ $dept->name }}</span>
            <span class="arrow">›</span>
        </a>
    @empty
        <div style="padding:20px;color:var(--muted);text-align:center;">No departments available.</div>
    @endforelse
</div>
@endsection