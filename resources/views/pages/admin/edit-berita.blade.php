@extends('layouts.app')

@section('title', 'Edit Berita - Ping! World News')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pt-75 font-sans">
    <div class="bg-blue-100 rounded-lg p-8">
        <h1 class="text-2xl font-bold text-center text-gray-800 mb-8 font-besley">EDIT BERITA</h1>

        <form action="{{ route('admin.update', $berita->id_berita) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2 font-bebas">JUDUL</label>
                <input type="text" name="title" value="{{ old('title', $berita->judul_berita) }}" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 font-besley" required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2 font-bebas">SUB JUDUL</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $berita->sub_judul_berita) }}" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 font-besley" required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2 font-bebas">ISI BERITA</label>
                <textarea name="content" rows="8" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 font-besley" required>{{ old('content', $berita->isi_berita) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2 font-bebas">GAMBAR</label>

                @if($berita->gambar_berita)
                <div class="mb-4">
                    <img src="{{ asset('berita/' . $berita->gambar_berita) }}" alt="Gambar Berita" class="w-48 h-auto rounded shadow">
                </div>
                @endif

                <div class="w-full h-64 border-2 border-dashed border-gray-300 rounded-md flex items-center justify-center bg-white">
                    <div class="text-center">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <input type="file" name="image" class="hidden" id="imageInput" accept="image/*">
                        <label for="imageInput" class="cursor-pointer text-blue-600 hover:text-blue-700 font-medium font-besley">Click to upload new image</label>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2 font-bebas">KATEGORI</label>
                <select name="category" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 font-besley" required>
                    <option value="">Select Category</option>
                    <option value="politics" {{ $berita->kategori_berita == 'politics' ? 'selected' : '' }}>Politics</option>
                    <option value="fashion" {{ $berita->kategori_berita == 'fashion' ? 'selected' : '' }}>Fashion</option>
                    <option value="sports" {{ $berita->kategori_berita == 'sports' ? 'selected' : '' }}>Sports</option>
                    <option value="tech" {{ $berita->kategori_berita == 'tech' ? 'selected' : '' }}>Tech</option>
                    <option value="business" {{ $berita->kategori_berita == 'business' ? 'selected' : '' }}>Business</option>
                    <option value="health" {{ $berita->kategori_berita == 'health' ? 'selected' : '' }}>Health</option>
                </select>
            </div>

            <div class="text-center pt-4">
                <button type="submit" class="px-8 py-3 bg-pink-300 text-gray-800 font-regular rounded-md hover:bg-pink-400 transition-colors flex items-center mx-auto font-bebas">
                    UPDATE
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
