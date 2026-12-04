@extends('layouts.app')

@section('title', 'Tambah Project - Garuda-Hub')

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

    <h2>Tambah Project</h2>

    <p>Isi formulir berikut untuk menambahkan project baru.</p>

    <p>
        Login sebagai:
        <strong>{{ ucfirst(auth()->user()->role) }}</strong>
    </p>

    <form action="{{ route('projects.store') }}" method="POST">
        @csrf

        @if(auth()->user()->role === 'admin')

            <label>Klien</label>

            <select name="client_id" required>
                <option value="">-- Pilih Klien --</option>

                @foreach($clients as $client)
                    <option
                        value="{{ $client->id }}"
                        {{ old('client_id') == $client->id ? 'selected' : '' }}
                    >
                        {{ $client->nama }}
                    </option>
                @endforeach
            </select>

        @else

            <label>Klien</label>

            <input
                type="text"
                value="{{ auth()->user()->nama }}"
                disabled
            >

            <input
                type="hidden"
                name="client_id"
                value="{{ auth()->id() }}"
            >

        @endif

        <label>Judul Project</label>

        <input
            type="text"
            name="judul"
            value="{{ old('judul') }}"
            maxlength="255"
            required
        >

        @error('judul')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Deskripsi</label>

        <textarea name="deskripsi" required>{{ old('deskripsi') }}</textarea>

        @error('deskripsi')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Kategori</label>

        <input
            type="text"
            name="kategori"
            value="{{ old('kategori') }}"
            maxlength="100"
            required
        >

        @error('kategori')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Budget Minimum (Rp)</label>

        <input
            type="number"
            name="budget_min"
            value="{{ old('budget_min', 0) }}"
            min="0"
            required
        >

        <label>Budget Maksimum (Rp)</label>

        <input
            type="number"
            name="budget_max"
            value="{{ old('budget_max', 0) }}"
            min="0"
            required
        >

        <label>Batas Lelang</label>

        <input
            type="date"
            name="batas_lelang"
            value="{{ old('batas_lelang') }}"
            required
        >

        <label>Status Project</label>

        <select name="status" required>
            <option
                value="terbuka"
                {{ old('status', 'terbuka') == 'terbuka' ? 'selected' : '' }}
            >
                Terbuka
            </option>

            <option
                value="ditutup"
                {{ old('status') == 'ditutup' ? 'selected' : '' }}
            >
                Ditutup
            </option>
        </select>

        <button type="submit" class="button">
            Simpan Project
        </button>

        <a href="{{ route('projects.index') }}" class="button back">
            Kembali
        </a>

    </form>

</div>

@endsection
