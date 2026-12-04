@extends('layouts.app')

@section('title', 'Daftar Project - Garuda-Hub')

@section('content')

<h2>Daftar Project</h2>

<p>
    Selamat datang, {{ auth()->user()->nama }}!
    Role: <strong>{{ ucfirst(auth()->user()->role) }}</strong>
</p>

@if(in_array(auth()->user()->role, ['admin', 'klien']))
    <p>
        <a href="{{ route('projects.create') }}" class="button">
            + Tambah Project
        </a>
    </p>
@endif

@if($projects->count() > 0)

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Project</th>
                <th>Klien</th>
                <th>Kategori</th>
                <th>Budget</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($projects as $project)
                @php
                    $user = auth()->user();

                    $canManage = $user->role === 'admin'
                        || (
                            $user->role === 'klien'
                            && (int) $project->client_id === (int) $user->id
                        );
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $project->judul }}</td>
                    <td>{{ $project->client->nama ?? '-' }}</td>
                    <td>{{ $project->kategori }}</td>
                    <td>
                        Rp{{ number_format($project->budget_min, 0, ',', '.') }}
                        -
                        Rp{{ number_format($project->budget_max, 0, ',', '.') }}
                    </td>
                    <td>{{ ucfirst($project->status) }}</td>
                    <td>
                        <a href="{{ route('projects.show', $project->id) }}">
                            Detail
                        </a>

                        @if($canManage)
                            |
                            <a href="{{ route('projects.edit', $project->id) }}">
                                Edit
                            </a>

                            |

                            <form
                                action="{{ route('projects.destroy', $project->id) }}"
                                method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Yakin ingin menghapus project ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    style="background:#dc3545;">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

@else
    <p>Belum ada project yang tersedia.</p>
@endif

@endsection
