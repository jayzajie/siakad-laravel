<?php

namespace App\Http\Controllers;

use App\Models\ForumDiskusi;
use App\Models\ForumPost;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    public function index()
    {
        $forums = ForumDiskusi::with(['creator', 'kelas', 'mataPelajaran'])
            ->where('is_active', true)
            ->withCount('posts')
            ->latest()
            ->paginate(15);

        return view('forum.index', compact('forums'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        $mapels = MataPelajaran::all();
        return view('forum.create', compact('kelas', 'mapels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kelas_id' => 'nullable|exists:kelas,id',
            'mata_pelajaran_id' => 'nullable|exists:mata_pelajaran,id',
        ]);

        $validated['created_by'] = auth()->id();

        ForumDiskusi::create($validated);

        return redirect()->route('forum.index')
            ->with('success', 'Forum berhasil dibuat');
    }

    public function show(ForumDiskusi $forum)
    {
        $forum->load(['creator', 'kelas', 'mataPelajaran', 'topLevelPosts.user', 'topLevelPosts.replies.user']);
        return view('forum.show', compact('forum'));
    }

    public function edit(ForumDiskusi $forum)
    {
        $kelas = Kelas::all();
        $mapels = MataPelajaran::all();
        return view('forum.edit', compact('forum', 'kelas', 'mapels'));
    }

    public function update(Request $request, ForumDiskusi $forum)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kelas_id' => 'nullable|exists:kelas,id',
            'mata_pelajaran_id' => 'nullable|exists:mata_pelajaran,id',
            'is_active' => 'boolean',
        ]);

        $forum->update($validated);

        return redirect()->route('forum.index')
            ->with('success', 'Forum berhasil diupdate');
    }

    public function destroy(ForumDiskusi $forum)
    {
        $forum->delete();

        return redirect()->route('forum.index')
            ->with('success', 'Forum berhasil dihapus');
    }

    public function storePost(Request $request, ForumDiskusi $forum)
    {
        $validated = $request->validate([
            'content' => 'required|string',
            'parent_id' => 'nullable|exists:forum_posts,id',
        ]);

        $validated['forum_id'] = $forum->id;
        $validated['user_id'] = auth()->id();

        ForumPost::create($validated);

        return back()->with('success', 'Balasan berhasil ditambahkan');
    }
}
