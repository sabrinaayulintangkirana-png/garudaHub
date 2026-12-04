@extends('layouts.app')

@section('title', 'Daftar Penawaran - Garuda-Hub')

@section('styles')
    .page-container {
        max-width: 1100px;
        margin: auto;
    }

    .page-description {
        color: #64748b;
        margin-bottom: 20px;
    }

    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .delete-button {
        background: #dc3545;
        padding: 7px 10px;
        font-size: 13px;
    }

    .detail-link {
        margin-right: 8px;
    }

    .edit-link {
        margin-right: 8px;
    }

    .winner {
        display: inline-block;
        background: #d1e7dd;
        color: #0f5132;
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 12px;
        font-weight: bold;
    }

    .not-winner {
        display: inline-block;
        background: #f1f1f1;
        color: #555;
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 12px;
    }

    .empty-data {
        text-align: center;
        padding: 25px;
        color: #777;
    }
@endsection

@section('content')

<div class="page-container">

    <h2>Daftar Penawaran</h2>

    <p class="page-description">
        Daftar penawaran yang masuk pada project Garuda-Hub.
    </p>

    <p>
        Login sebagai:
        <strong>{{ ucfirst(auth()->user()->role) }}</strong>
    </p>

    <div class="action-buttons">

        @if(in_array(auth()->user()->role, ['admin', 'developer']))
            <a href="{{ route('bids.create') }}" class="button">
                + Tambah Penawaran
            </a>
        @endif

        <a href="{{ route('projects.index') }}" class="button">
            Daftar Project
        </a>

    </div>

    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Project</th>
                    <th>Developer</th>
                    <th>Harga</th>
                    <th>Durasi</th>
                    <th>Pemenang</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($bids as $bid)

                    @php
                        $user = auth()->user();

                        $canManage = $user->role === 'admin'
                            || (
                                $user->role === 'developer'
                                && (int) $bid->developer_id === (int) $user->id
                            );
                    @endphp

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $bid->project->judul ?? '-' }}</td>

                        <td>{{ $bid->developer->nama ?? '-' }}</td>

                        <td>
                            Rp{{ number_format($bid->harga, 0, ',', '.') }}
                        </td>

                        <td>{{ $bid->durasi }} hari</td>

                        <td>
                            @if($bid->is_winner)
                                <span class="winner">Ya</span>
                            @else
                                <span class="not-winner">Tidak</span>
                            @endif
                        </td>

                        <td>
                            <a
                                href="{{ route('bids.show', $bid->id) }}"
                                class="detail-link"
                            >
                                Detail
                            </a>

                            @if($canManage)

                                <a
                                    href="{{ route('bids.edit', $bid->id) }}"
                                    class="edit-link"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('bids.destroy', $bid->id) }}"
                                    method="POST"
                                    style="display:inline;"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="delete-button"
                                        data-confirm="Hapus penawaran ini?"
                                    >
                                        Hapus
                                    </button>
                                </form>

                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty-data">
                            Belum ada penawaran.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

</div>

@endsection

@section('scripts')
    <script src="{{ asset('js/confirm-delete.js') }}" defer></script>
@endsection
