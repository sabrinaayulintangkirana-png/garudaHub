@extends('layouts.app')

@section('title', 'Detail Penawaran - Garuda-Hub')

@section('styles')
    .detail-container {
        max-width: 800px;
        margin: auto;
    }

    .detail-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 25px;
        margin-top: 20px;
    }

    .detail-item {
        padding: 15px 0;
        border-bottom: 1px solid #e5e7eb;
        line-height: 1.6;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-item strong {
        color: #17365d;
    }

    .winner {
        display: inline-block;
        background: #d1e7dd;
        color: #0f5132;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 13px;
        font-weight: bold;
    }

    .not-winner {
        display: inline-block;
        background: #f1f1f1;
        color: #555;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 13px;
    }

    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 20px;
    }

    .back-button {
        background: #6b7280;
    }
@endsection

@section('content')

@php
    $user = auth()->user();

    $canEdit = $user->role === 'admin'
        || (
            $user->role === 'developer'
            && (int) $bid->developer_id === (int) $user->id
        );
@endphp

<div class="detail-container">

    <h2>Detail Penawaran</h2>

    <p>
        Login sebagai:
        <strong>{{ ucfirst($user->role) }}</strong>
    </p>

    <div class="detail-card">

        <div class="detail-item">
            <strong>Project:</strong>
            {{ $bid->project->judul ?? '-' }}
        </div>

        <div class="detail-item">
            <strong>Klien:</strong>
            {{ $bid->project->client->nama ?? '-' }}
        </div>

        <div class="detail-item">
            <strong>Developer:</strong>
            {{ $bid->developer->nama ?? '-' }}
        </div>

        <div class="detail-item">
            <strong>Harga Penawaran:</strong>
            Rp{{ number_format($bid->harga, 0, ',', '.') }}
        </div>

        <div class="detail-item">
            <strong>Durasi Pengerjaan:</strong>
            {{ $bid->durasi }} hari
        </div>

        <div class="detail-item">
            <strong>Proposal:</strong>
            <p>{{ $bid->proposal }}</p>
        </div>

        <div class="detail-item">
            <strong>Status Pemenang:</strong>

            @if($bid->is_winner)
                <span class="winner">Pemenang</span>
            @else
                <span class="not-winner">Belum Menang</span>
            @endif
        </div>

    </div>

    <div class="action-buttons">

        <a href="{{ route('bids.index') }}" class="button back-button">
            Kembali
        </a>

        @if($canEdit)
            <a href="{{ route('bids.edit', $bid->id) }}" class="button">
                Edit Penawaran
            </a>
        @endif

    </div>

</div>

@endsection
