@extends('layouts.app')

@section('title', 'Tambah Penawaran - Garuda-Hub')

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

    <h2>Tambah Penawaran</h2>

    <p>Masukkan informasi penawaran dari developer.</p>

    <p>
        Login sebagai:
        <strong>{{ ucfirst(auth()->user()->role) }}</strong>
    </p>

    <form action="{{ route('bids.store') }}" method="POST">
        @csrf

        <label>Project</label>

        <select name="project_id" required>
            <option value="">-- Pilih Project --</option>

            @foreach($projects as $project)
                <option
                    value="{{ $project->id }}"
                    {{ old('project_id') == $project->id ? 'selected' : '' }}
                >
                    {{ $project->judul }}
                </option>
            @endforeach
        </select>

        @error('project_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Developer</label>

        @if(auth()->user()->role === 'admin')

            <select name="developer_id" required>
                <option value="">-- Pilih Developer --</option>

                @foreach($developers as $developer)
                    <option
                        value="{{ $developer->id }}"
                        {{ old('developer_id') == $developer->id ? 'selected' : '' }}
                    >
                        {{ $developer->nama }}
                    </option>
                @endforeach
            </select>

        @else

            <input
                type="text"
                value="{{ auth()->user()->nama }}"
                disabled
            >

            <input
                type="hidden"
                name="developer_id"
                value="{{ auth()->id() }}"
            >

        @endif

        @error('developer_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Harga Penawaran (Rp)</label>

        <input
            type="number"
            name="harga"
            min="1"
            value="{{ old('harga') }}"
            required
        >

        @error('harga')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Durasi Pengerjaan (hari)</label>

        <input
            type="number"
            name="durasi"
            min="1"
            value="{{ old('durasi') }}"
            required
        >

        @error('durasi')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Proposal</label>

        <textarea name="proposal" required>{{ old('proposal') }}</textarea>

        @error('proposal')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="button">
            Simpan Penawaran
        </button>

        <a href="{{ route('bids.index') }}" class="button back">
            Kembali
        </a>

    </form>

</div>

@endsection
