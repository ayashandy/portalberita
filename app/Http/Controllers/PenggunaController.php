<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use Illuminate\Support\Carbon;
use App\Models\Komentar;

class PenggunaController extends Controller
{
    public function index()
    {
        $breakingNews = Berita::orderByDesc('jumlah_dilihat_berita')->orderByDesc('created_at')->take(3)->get();
        $latestNews = Berita::orderByDesc('created_at')->take(4)->get();
        $recommended = Berita::orderByDesc('jumlah_dilihat_berita')->take(3)->get();
        $mostPopular = Berita::orderByDesc('jumlah_dilihat_berita')->take(5)->get();
        $featuredStories = Berita::orderByDesc('jumlah_dilihat_berita')
            ->take(5)
            ->get();

        $dailyFeed = Berita::whereDate('created_at', Carbon::today())
            ->orderByDesc('created_at')
            ->get();

        return view('pages.public.home', compact('breakingNews', 'latestNews', 'recommended', 'mostPopular', 'featuredStories', 'dailyFeed'));
    }

    public function featured(Request $request)
    {
        $query = Berita::orderBy('jumlah_dilihat_berita', 'desc');

        // Optional: filter jika ada pencarian
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('judul_berita', 'like', "%$search%")
                ->orWhere('isi_berita', 'like', "%$search%");
        }

        $beritas = $query->paginate(9);

        return view('pages.public.featured', compact('beritas'));
    }

    public function search(Request $request)
    {
        $query = Berita::query();

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('judul_berita', 'like', '%' . $search . '%')
                ->orWhere('kategori_berita', 'like', '%' . $search . '%')
                ->orWhere('isi_berita', 'like', '%' . $search . '%');
        }

        $beritas = $query->orderByDesc('created_at')->paginate(12);

        return view('pages.public.search-result', compact('beritas'));
    }

    public function show($id)
    {
        // Gunakan id_berita sebagai primary key yang benar
        $berita = Berita::with(['komentar' => function($query) {
            $query->orderBy('created_at', 'desc');
        }, 'komentar.pengguna'])->findOrFail($id);

        $berita->increment('jumlah_dilihat_berita');

        return view('pages.public.view', compact('berita'));
    }

    public function store(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('showLogin')->with('error', 'Anda harus login untuk memberikan komentar.');
        }

        $request->validate([
            'id_berita' => 'required|exists:berita,id_berita',
            'isi_komentar' => 'required|string|max:500',
        ]);

        try {
            Komentar::create([
                'id_berita' => $request->id_berita,
                'id_pengguna' => auth()->user()->id_pengguna, // Pastikan menggunakan primary key yang benar
                'isi_komentar' => $request->isi_komentar,
            ]);

            return back()->with('success', 'Komentar berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambahkan komentar. Silakan coba lagi.');
        }
    }
}
