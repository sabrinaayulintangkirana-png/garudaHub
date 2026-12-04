<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// NIM 252410102104
class BidController extends Controller
{
    // Menampilkan penawaran sesuai hak akses pengguna.
    public function index()
    {
        $user = auth()->user();

        $query = Bid::with(['project', 'developer'])->latest();

        if ($user->role === 'klien') {
            $query->whereHas('project', function ($projectQuery) use ($user) {
                $projectQuery->where('client_id', $user->id);
            });
        } elseif ($user->role === 'developer') {
            $query->where('developer_id', $user->id);
        }

        $bids = $query->get();

        return view('bids.index', compact('bids'));
    }

    // Menampilkan form tambah penawaran.
    public function create()
    {
        $user = auth()->user();

        $projects = Project::where('status', 'terbuka')->get();

        // Developer hanya dapat membuat penawaran atas namanya sendiri.
        $developers = $user->role === 'admin'
            ? User::where('role', 'developer')->get()
            : collect([$user]);

        return view('bids.create', compact('projects', 'developers'));
    }

    // Menyimpan penawaran baru.
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'project_id' => [
                'required',
                Rule::exists('projects', 'id')->where('status', 'terbuka'),
            ],
            'developer_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'developer'),
                Rule::unique('bids', 'developer_id')
                    ->where(fn ($query) => $query->where(
                        'project_id',
                        $request->input('project_id')
                    )),
            ],
            'harga' => 'required|integer|min:1',
            'durasi' => 'required|integer|min:1',
            'proposal' => 'required|string',
        ]);

        // Developer hanya boleh menggunakan identitas sendiri.
        if ($user->role === 'developer') {
            $validated['developer_id'] = $user->id;
        }

        Bid::create($validated);

        return redirect()->route('bids.index')
            ->with('success', 'Penawaran berhasil ditambahkan.');
    }

    // Menampilkan detail penawaran.
    public function show(Bid $bid)
    {
        $this->authorizeBid($bid);

        $bid->load(['project', 'developer']);

        return view('bids.show', compact('bid'));
    }

    // Menampilkan form edit penawaran.
    public function edit(Bid $bid)
    {
        $this->authorizeBid($bid);

        $user = auth()->user();

        $projects = Project::all();

        $developers = $user->role === 'admin'
            ? User::where('role', 'developer')->get()
            : collect([$user]);

        return view('bids.edit', compact('bid', 'projects', 'developers'));
    }

    // Memperbarui penawaran.
    public function update(Request $request, Bid $bid)
    {
        $this->authorizeBid($bid);

        $user = $request->user();

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'developer_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'developer'),
                Rule::unique('bids', 'developer_id')
                    ->where(fn ($query) => $query->where(
                        'project_id',
                        $request->input('project_id')
                    ))
                    ->ignore($bid->id),
            ],
            'harga' => 'required|integer|min:1',
            'durasi' => 'required|integer|min:1',
            'proposal' => 'required|string',
        ]);

        // Developer tidak boleh mengganti identitas penawaran.
        if ($user->role === 'developer') {
            $validated['developer_id'] = $user->id;
        }

        // Hanya admin yang boleh mengubah status pemenang.
        if ($user->role === 'admin') {
            $winner = $request->validate([
                'is_winner' => 'required|boolean',
            ]);

            $validated['is_winner'] = $winner['is_winner'];
        }

        // Project tertutup tidak boleh dipilih sebagai project baru.
        if (
            $validated['project_id'] != $bid->project_id &&
            Project::where('id', $validated['project_id'])
                ->where('status', 'terbuka')
                ->doesntExist()
        ) {
            return back()->withErrors([
                'project_id' => 'Project sudah ditutup.',
            ])->withInput();
        }

        $bid->update($validated);

        return redirect()->route('bids.index')
            ->with('success', 'Penawaran berhasil diperbarui.');
    }

    // Menghapus penawaran.
    public function destroy(Bid $bid)
    {
        $this->authorizeBid($bid);

        $bid->delete();

        return redirect()->route('bids.index')
            ->with('success', 'Penawaran berhasil dihapus.');
    }

    /**
     * Memastikan penawaran boleh diakses oleh pengguna.
     */
    private function authorizeBid(Bid $bid): void
    {
        $user = auth()->user();

        $allowed = $user->role === 'admin'
            || (
                $user->role === 'developer' &&
                (int) $bid->developer_id === (int) $user->id
            )
            || (
                $user->role === 'klien' &&
                (int) $bid->project->client_id === (int) $user->id
            );

        abort_unless(
            $allowed,
            403,
            'Kamu tidak memiliki hak untuk mengakses penawaran ini.'
        );
    }
}
