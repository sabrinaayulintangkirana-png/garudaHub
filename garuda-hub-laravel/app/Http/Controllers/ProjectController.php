<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// NIM 252410102104
class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('client')
            ->latest()
            ->get();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $user = auth()->user();

        $clients = $user->role === 'admin'
            ? User::where('role', 'klien')->get()
            : collect([$user]);

        return view('projects.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'client_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'klien'),
            ],
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:100',
            'budget_min' => 'required|integer|min:0',
            'budget_max' => 'required|integer|min:0|gte:budget_min',
            'batas_lelang' => 'required|date',
            'status' => 'required|in:terbuka,ditutup',
        ]);

        // Klien hanya boleh membuat project atas namanya sendiri.
        if ($user->role === 'klien') {
            $validated['client_id'] = $user->id;
        }

        Project::create($validated);

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil ditambahkan.');
    }

    public function show(Project $project)
    {
        $project->load([
            'client',
            'bids.developer',
            'ratings',
        ]);

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $this->authorizeProject($project);

        $clients = auth()->user()->role === 'admin'
            ? User::where('role', 'klien')->get()
            : collect([$project->client]);

        return view('projects.edit', compact('project', 'clients'));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorizeProject($project);

        $user = $request->user();

        $validated = $request->validate([
            'client_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'klien'),
            ],
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:100',
            'budget_min' => 'required|integer|min:0',
            'budget_max' => 'required|integer|min:0|gte:budget_min',
            'batas_lelang' => 'required|date',
            'status' => 'required|in:terbuka,ditutup',
        ]);

        // Klien tidak boleh memindahkan project ke akun klien lain.
        if ($user->role === 'klien') {
            $validated['client_id'] = $user->id;
        }

        $project->update($validated);

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        $this->authorizeProject($project);

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil dihapus.');
    }

    /**
     * Memastikan project boleh dikelola oleh pengguna.
     */
    private function authorizeProject(Project $project): void
    {
        $user = auth()->user();

        abort_unless(
            $user->role === 'admin' ||
            (
                $user->role === 'klien' &&
                (int) $project->client_id === (int) $user->id
            ),
            403,
            'Kamu tidak memiliki hak untuk mengelola project ini.'
        );
    }
}
