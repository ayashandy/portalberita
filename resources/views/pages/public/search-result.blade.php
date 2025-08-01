@extends('layouts.app')

@section('title', 'Cari Berita - Ping! World News')

@section('content')
    <div class="container mx-auto px-4 py-6" style="padding-top: 320px">
    @if(request('search'))
        <h2 class="text-xl font-semibold mb-4">Hasil pencarian untuk: "{{ request('search') }}"</h2>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @forelse($beritas as $berita)
            <div class="bg-white shadow rounded overflow-hidden">
                <img src="{{ asset('berita/' . $berita->gambar_berita) }}" alt="{{ $berita->judul_berita }}" class="w-full h-48 object-cover">
                <div class="p-4">
                    <h3 class="text-lg font-semibold">{{ $berita->judul_berita }}</h3>
                    <p class="text-sm text-gray-500 mb-2">{{ $berita->created_at->format('d M Y') }}</p>
                    <p class="text-sm text-gray-700">{{ Str::limit(strip_tags($berita->isi_berita), 100) }}</p>
                    <a href="{{ route('show', $berita->id_berita) }}" class="text-blue-500 text-sm mt-2 inline-block">Baca selengkapnya</a>
                </div>
            </div>
        @empty
            <p class="col-span-3 text-center text-gray-500">Tidak ada berita ditemukan.</p>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $beritas->withQueryString()->links() }}
    </div>
</div>

@endsection
