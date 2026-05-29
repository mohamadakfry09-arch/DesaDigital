<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::with('penulis')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $beritas = $query->paginate(10)->withQueryString();
        return view('admin.berita.index', compact('beritas'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'     => ['required', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'isi'       => ['required', 'string'],
            'kategori'  => ['nullable', 'string', 'max:100'],
            'gambar'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status'    => ['required', 'in:draft,published'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        $validated['user_id']      = Auth::id();
        $validated['slug']         = Str::slug($validated['judul']) . '-' . time();
        $validated['published_at'] = $validated['status'] === 'published' ? now() : null;

        Berita::create($validated);
        Cache::forget('api_berita_published');

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan!');
    }

    public function edit(Berita $beritum)
    {
        return view('admin.berita.edit', ['berita' => $beritum]);
    }

    public function update(Request $request, Berita $beritum)
    {
        $validated = $request->validate([
            'judul'     => ['required', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'isi'       => ['required', 'string'],
            'kategori'  => ['nullable', 'string', 'max:100'],
            'gambar'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status'    => ['required', 'in:draft,published'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($beritum->gambar) {
                Storage::disk('public')->delete($beritum->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        if ($beritum->status !== 'published' && $validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        $beritum->update($validated);
        Cache::forget('api_berita_published');

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui!');
    }

    public function destroy(Berita $beritum)
    {
        if ($beritum->gambar) {
            Storage::disk('public')->delete($beritum->gambar);
        }
        $beritum->delete();
        Cache::forget('api_berita_published');

        return back()->with('success', 'Berita berhasil dihapus.');
    }

    // API Endpoint for AJAX auto-refresh
    public function api()
    {
        $beritas = Cache::remember('api_berita_published', 60, function () {
            return Berita::where('status', 'published')
                ->select('id', 'judul', 'ringkasan', 'gambar', 'kategori', 'published_at')
                ->latest('published_at')
                ->take(6)
                ->get()
                ->map(function ($b) {
                    $b->gambar_url = $b->gambar
                        ? asset('storage/' . $b->gambar)
                        : 'https://images.unsplash.com/photo-1574686036495-2dfb9f931d87?auto=format&fit=crop&w=600&q=80';
                    $b->tanggal = \Carbon\Carbon::parse($b->published_at)->locale('id')->isoFormat('D MMMM YYYY');
                    return $b;
                });
        });

        return response()->json($beritas);
    }
}
