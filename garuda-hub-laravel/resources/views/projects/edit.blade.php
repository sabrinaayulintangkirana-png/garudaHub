@extends('layouts.app')

@section('title', 'Edit Project - Garuda-Hub')

@section('styles')
    .form-container {
        max-width: 700px;
        margin: auto;
    }

    .form-container h2 {
        margin-bottom: 10px;
    }

    .form-container label {
        display: block;
        margin-top: 16px;
        margin-bottom: 7px;
        font-weight: bold;
    }

    .form-container textarea {
        min-height: 110px;
        resize: vertical;
    }

    .form-container .error {
        color: #dc2626;
        font-size: 13px;
        margin-top: -10px;
        margin-bottom: 10px;
    }

    .form-container .back {
        background: #6b7280;
        margin-left: 5px;
    }
@endsection

@section('content')

<div class="form-container">

    <h2>Edit Project</h2>

    <p>Perbarui informasi project berikut.</p>

    <p>
        Login sebagai:
        <strong>{{ ucfirst(auth()->user()->role) }}</strong>
    </p>

    <form action="{{ route('projects.update', $project->id) }}" method="POST">
        @csrf
        @method('PUT')

        @if(auth()->user()->role === 'admin')

            <label>Klien</label>

            <select name="client_id" required>
                @foreach($clients as $client)
                    <option
                        value="{{ $client->id }}"
                        {{ old('client_id', $project->client_id) == $client->id ? 'selected' : '' }}
                    >
                        {{ $client->nama }}
                    </option>
                @endforeach
            </select>

        @else

            <label>Klien</label>

            <input
                type="text"
                value="{{ $project->client->nama ?? '-' }}"
                disabled
            >

            <input
                type="hidden"
                name="client_id"
                value="{{ $project->client_id }}"
            >

        @endif

        <label>Judul Project</label>

        <input
            type="text"
            name="judul"
            maxlength="255"
            value="{{ old('judul', $project->judul) }}"
            required
        >

        @error('judul')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Deskripsi</label>

        <textarea name="deskripsi" required>{{ old('deskripsi', $project->deskripsi) }}</textarea>

        @error('deskripsi')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Kategori</label>

        <input
            type="text"
            name="kategori"
            maxlength="100"
            value="{{ old('kategori', $project->kategori) }}"
            required
        >

        @error('kategori')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Budget Minimum (Rp)</label>

        <input
            type="number"
            name="budget_min"
            min="0"
            value="{{ old('budget_min', $project->budget_min) }}"
            required
        >

        @error('budget_min')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Budget Maksimum (Rp)</label>

        <input
            type="number"
            name="budget_max"
            min="0"
            value="{{ old('budget_max', $project->budget_max) }}"
            required
        >

        @error('budget_max')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Batas Lelang</label>

        <input
            type="date"
            name="batas_lelang"
            value="{{ old('batas_lelang', $project->batas_lelang ? \Carbon\Carbon::parse($project->batas_lelang)->format('Y-m-d') : '') }}"
            required
        >

        @error('batas_lelang')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Status Project</label>

        <select name="status" required>
            <option
                value="terbuka"
                {{ old('status', $project->status) == 'terbuka' ? 'selected' : '' }}
            >
                Terbuka
            </option>

            <option
                value="ditutup"
                {{ old('status', $project->status) == 'ditutup' ? 'selected' : '' }}
            >
                Ditutup
            </option>
        </select>

        @error('status')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="button">
            Simpan Perubahan
        </button>

        <a href="{{ route('projects.index') }}" class="button back">
            Kembali
        </a>

    </form>

</div>

@endsection
