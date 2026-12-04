@extends('layouts.app')

@section('title', 'Edit Penawaran - Garuda-Hub')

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

    .winner-option {
        display: flex !important;
        align-items: center;
        gap: 10px;
        margin-top: 20px !important;
        font-weight: normal !important;
    }

    .winner-option input {
        width: auto;
        margin: 0;
    }
@endsection

@section('content')

<div class="form-container">

    <h2>Edit Penawaran</h2>

    <p>Perbarui informasi penawaran berikut.</p>

    <p>
        Login sebagai:
        <strong>{{ ucfirst(auth()->user()->role) }}</strong>
    </p>

    <form action="{{ route('bids.update', $bid->id) }}" method="POST">
        @csrf
        @method('PUT')

        @if(auth()->user()->role === 'admin')

            <label>Project</label>

            <select name="project_id" required>
                @foreach($projects as $project)
                    <option
                        value="{{ $project->id }}"
                        {{ old('project_id', $bid->project_id) == $project->id ? 'selected' : '' }}
                    >
                        {{ $project->judul }}
                    </option>
                @endforeach
            </select>

        @else

            <label>Project</label>

            <input
                type="text"
                value="{{ $bid->project->judul ?? '-' }}"
                disabled
            >

            <input
                type="hidden"
                name="project_id"
                value="{{ $bid->project_id }}"
            >

        @endif

        @error('project_id')
            <div class="error">{{ $message }}</div>
        @enderror

        @if(auth()->user()->role === 'admin')

            <label>Developer</label>

            <select name="developer_id" required>
                @foreach($developers as $developer)
                    <option
                        value="{{ $developer->id }}"
                        {{ old('developer_id', $bid->developer_id) == $developer->id ? 'selected' : '' }}
                    >
                        {{ $developer->nama }}
                    </option>
                @endforeach
            </select>

        @else

            <label>Developer</label>

            <input
                type="text"
                value="{{ $bid->developer->nama ?? '-' }}"
                disabled
            >

            <input
                type="hidden"
                name="developer_id"
                value="{{ $bid->developer_id }}"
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
            value="{{ old('harga', $bid->harga) }}"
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
            value="{{ old('durasi', $bid->durasi) }}"
            required
        >

        @error('durasi')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Proposal</label>

        <textarea name="proposal" required>{{ old('proposal', $bid->proposal) }}</textarea>

        @error('proposal')
            <div class="error">{{ $message }}</div>
        @enderror

        @if(auth()->user()->role === 'admin')

            <label class="winner-option">
                <input type="hidden" name="is_winner" value="0">

                <input
                    type="checkbox"
                    name="is_winner"
                    value="1"
                    {{ old('is_winner', $bid->is_winner) ? 'checked' : '' }}
                >

                Jadikan pemenang
            </label>

        @endif

        <button type="submit" class="button">
            Simpan Perubahan
        </button>

        <a href="{{ route('bids.index') }}" class="button back">
            Kembali
        </a>

    </form>

</div>

@endsection
