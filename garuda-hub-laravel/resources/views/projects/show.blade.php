@extends('layouts.app')

@section('title', 'Detail Project - Garuda-Hub')

@section('styles')
    .detail-container {
        max-width: 900px;
        margin: auto;
    }

    .detail-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 22px;
        margin-bottom: 25px;
    }

    .detail-card p {
        line-height: 1.6;
        margin: 12px 0;
    }

    .detail-label {
        font-weight: bold;
        color: #17365d;
    }

    .bid-card {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 18px;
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

    .rating-section {
        border-top: 1px solid #ddd;
        margin-top: 18px;
        padding-top: 15px;
    }

    .rating-section label {
        display: block;
        font-weight: bold;
        margin-top: 12px;
    }

    .rating-section textarea {
        min-height: 90px;
        resize: vertical;
    }

    .back-button {
        background: #6b7280;
    }
@endsection

@section('content')

<div class="detail-container">

    <h2>Detail Project</h2>

    <div class="detail-card">

        <h3>{{ $project->judul }}</h3>

        <p>
            <span class="detail-label">Klien:</span>
            {{ $project->client->nama ?? '-' }}
        </p>

        <p>
            <span class="detail-label">Kategori:</span>
            {{ $project->kategori }}
        </p>

        <p>
            <span class="detail-label">Deskripsi:</span>
            {{ $project->deskripsi }}
        </p>

        <p>
            <span class="detail-label">Budget:</span>
            Rp{{ number_format($project->budget_min, 0, ',', '.') }}
            -
            Rp{{ number_format($project->budget_max, 0, ',', '.') }}
        </p>

        <p>
            <span class="detail-label">Status:</span>
            {{ ucfirst($project->status) }}
        </p>

        <p>
            <span class="detail-label">Batas Lelang:</span>
            {{ $project->batas_lelang }}
        </p>

    </div>

    <h3>Daftar Penawaran</h3>

    @php
        $user = auth()->user();

        $isOwner = $user->role === 'klien'
            && (int) $project->client_id === (int) $user->id;

        $isAdmin = $user->role === 'admin';

        $visibleBids = $project->bids->filter(function ($bid) use ($user, $isAdmin, $isOwner) {
            return $isAdmin
                || $isOwner
                || (
                    $user->role === 'developer'
                    && (int) $bid->developer_id === (int) $user->id
                );
        });
    @endphp

    @forelse ($visibleBids as $bid)

        <div class="bid-card">

            <h4>Penawaran dari {{ $bid->developer->nama ?? '-' }}</h4>

            <p>
                <strong>Harga:</strong>
                Rp{{ number_format($bid->harga, 0, ',', '.') }}
            </p>

            <p>
                <strong>Durasi:</strong>
                {{ $bid->durasi }} hari
            </p>

            <p>
                <strong>Proposal:</strong>
                {{ $bid->proposal }}
            </p>

            <p>
                <strong>Status Pemenang:</strong>

                @if($bid->is_winner)
                    <span class="winner">Pemenang</span>
                @else
                    <span class="not-winner">Belum Menang</span>
                @endif
            </p>

            @if ($isOwner && $bid->is_winner)

                <div class="rating-section">

                    <h4>Rating Developer</h4>

                    @php
                        $existingRating = $project->ratings->firstWhere(
                            'developer_id',
                            $bid->developer_id
                        );
                    @endphp

                    @if ($existingRating)

                        <p>
                            <strong>Rating:</strong>
                            {{ $existingRating->rating }}/5 ⭐
                        </p>

                        <p>
                            <strong>Komentar:</strong>
                            {{ $existingRating->komentar ?? '-' }}
                        </p>

                        <p>Developer ini sudah kamu beri rating.</p>

                    @else

                        <form action="{{ route('ratings.store') }}" method="POST">
                            @csrf

                            <input
                                type="hidden"
                                name="project_id"
                                value="{{ $project->id }}"
                            >

                            <input
                                type="hidden"
                                name="developer_id"
                                value="{{ $bid->developer_id }}"
                            >

                            <label>Berikan Rating</label>

                            <select name="rating" required>
                                <option value="">Pilih Rating</option>
                                <option value="5">5 - Sangat Baik ⭐⭐⭐⭐⭐</option>
                                <option value="4">4 - Baik ⭐⭐⭐⭐</option>
                                <option value="3">3 - Cukup ⭐⭐⭐</option>
                                <option value="2">2 - Kurang ⭐⭐</option>
                                <option value="1">1 - Sangat Kurang ⭐</option>
                            </select>

                            <label>Komentar</label>

                            <textarea
                                name="komentar"
                                maxlength="1000"
                                placeholder="Tulis komentar untuk developer..."
                            ></textarea>

                            <button type="submit">
                                Kirim Rating
                            </button>
                        </form>

                    @endif

                </div>

            @endif

        </div>

    @empty

        <p>Belum ada penawaran yang dapat ditampilkan.</p>

    @endforelse

    <a href="{{ route('projects.index') }}" class="button back-button">
        Kembali
    </a>

</div>

@endsection
