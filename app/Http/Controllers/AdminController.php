<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $beritas = Berita::latest()->get(); // ambil semua data berita, urut terbaru
        return view('pages.admin.dashboard', compact('beritas'));
    }

    public function add()
    {
        return view('pages.admin.add-berita');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $fileName = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('berita'), $fileName);
        }

        Berita::create([
            'judul_berita' => $request->input('title'),
            'sub_judul_berita' => $request->input('subtitle'),
            'isi_berita' => $request->input('content'),
            'kategori_berita' => $request->input('category'),
            'gambar_berita' => $fileName ? 'berita/' . $fileName : null,
            'jumlah_dilihat_berita' => 0,
            'id_pengguna' => auth()->id() ?? 1,
        ]);

        return redirect()->route('dashboard')->with('success', 'Berita berhasil disimpan!');
    }

    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        return view('pages.admin.edit-berita', compact('berita'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $berita = Berita::findOrFail($id);
        $berita->judul_berita = $request->input('title');
        $berita->sub_judul_berita = $request->input('subtitle');
        $berita->isi_berita = $request->input('content');
        $berita->kategori_berita = $request->input('category');

        if ($request->hasFile('image')) {
            if ($berita->gambar_berita && file_exists(public_path($berita->gambar_berita))) {
                unlink(public_path($berita->gambar_berita));
            }

            $file = $request->file('image');
            $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('berita'), $fileName);
            $berita->gambar_berita = 'berita/' . $fileName;
        }

        $berita->save();

        return redirect()->route('dashboard')->with('success', 'Berita berhasil diperbarui');
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);

        if ($berita->gambar_berita && file_exists(public_path($berita->gambar_berita))) {
            unlink(public_path($berita->gambar_berita));
        }

        $berita->delete();

        return redirect()->route('dashboard')->with('success', 'Berita berhasil dihapus');
    }
}
