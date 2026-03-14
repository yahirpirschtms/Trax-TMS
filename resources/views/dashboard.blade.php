@extends('layouts.dashboard')

@section('title', 'Dashboard - TMS TRAX')
@section('page-title', 'Dashboard')

@section('page-styles')
<style>
    .welcome-banner {
        background: #fff;
        border-radius: 12px;
        padding: 1.75rem 2rem;
        margin-bottom: 1.5rem;
        border: 1px solid var(--border-color);
        border-left: 4px solid var(--primary-red);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .welcome-banner h1 {
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
    }

    .welcome-banner p {
        font-size: 0.82rem;
        color: var(--text-secondary);
        letter-spacing: 0.5px;
    }

    .welcome-banner .welcome-date {
        font-size: 0.78rem;
        color: var(--text-secondary);
        text-align: right;
        white-space: nowrap;
    }

    .welcome-banner .welcome-date i {
        color: var(--primary-blue);
        margin-right: 0.3rem;
    }

    .modules-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1rem;
    }

    .module-card {
        background: #fff;
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid var(--border-color);
        transition: all 0.25s;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }

    .module-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        border-color: var(--primary-blue);
    }

    .module-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .module-icon.billing {
        background: linear-gradient(135deg, var(--primary-red), var(--primary-red-dark));
        color: #fff;
    }

    .module-info h3 {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .module-info p {
        font-size: 0.82rem;
        color: var(--text-secondary);
        line-height: 1.4;
    }

    .module-badge {
        display: inline-block;
        background: var(--primary-blue);
        color: #fff;
        font-size: 0.65rem;
        font-weight: 600;
        padding: 0.2rem 0.5rem;
        border-radius: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 0.5rem;
    }

    @media (max-width: 768px) {
        .welcome-banner { padding: 1.25rem; flex-direction: column; gap: 0.5rem; }
        .welcome-banner h1 { font-size: 1.2rem; }
        .modules-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('page-content')
<div class="welcome-banner">
    <div>
        <h1>Welcome, {{ Auth::user()->username }}</h1>
        <p>TMS TRAX &mdash; Billing Management System</p>
    </div>
    <div class="welcome-date">
        <i class="fa-regular fa-calendar"></i> {{ now()->format('D, M d Y') }}
    </div>
</div>

<div class="modules-grid">
    <a href="{{ route('billing-block.index') }}" class="module-card">
        <div class="module-icon billing">
            <i class="fa-solid fa-file-invoice-dollar"></i>
        </div>
        <div class="module-info">
            <h3>Billing Block</h3>
            <p>Carga archivos Trax Plano, revisa y exporta los Bill of Lading procesados.</p>
            <span class="module-badge">Active</span>
        </div>
    </a>
</div>
@endsection
