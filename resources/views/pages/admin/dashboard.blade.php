@extends('layouts.app')

@section('title', 'Dashboard Admin - Ping! World News')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" style="padding-top: 320px;">
        <h1 class="text-3xl text-black-800 mb-8 font-besley italic">Dashboard Admin</h1>
        <div class="bg-white border border-gray-300 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border border-gray-300 border-collapse">
                    <thead class="bg-pink-100">
                        <tr class="text-left text-sm text-black-700 font-bebas uppercase tracking-wider text-center">
                            <th class="px-6 py-3 border border-gray-300">GAMBAR</th>
                            <th class="px-6 py-3 border border-gray-300">JUDUL</th>
                            <th class="px-6 py-3 border border-gray-300">SUB JUDUL</th>
                            <th class="px-6 py-3 border border-gray-300">ISI BERITA</th>
                            <th class="px-6 py-3 border border-gray-300">KATEGORI</th>
                            <th class="px-6 py-3 border border-gray-300">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 font-besley text-sm text-gray-700">
                        @foreach ($beritas as $berita)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 border border-gray-300">
                                    <img src="{{ asset('berita/' . $berita->gambar_berita) }}" alt="gambar berita"
                                        class="w-20 h-16 object-cover">
                                </td>
                                <td class="px-6 py-4 border border-gray-300">{{ $berita->judul_berita }}</td>
                                <td class="px-6 py-4 border border-gray-300">{{ $berita->sub_judul_berita }}</td>
                                <td class="px-6 py-4 border border-gray-300">
                                    {{ \Illuminate\Support\Str::limit($berita->isi_berita, 60, '...') }}</td>
                                <td class="px-6 py-4 border border-gray-300">{{ $berita->kategori_berita }}</td>
                                <td class="px-6 py-4 border border-gray-300">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.edit', $berita->id_berita) }}"
                                            class="px-3 py-1 bg-blue-300 text-white text-sm hover:bg-blue-400 rounded border border-black">Edit</a>
                                        <form action="{{ route('admin.delete', $berita->id_berita) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                class="px-3 py-1 bg-pink-200 text-gray-800 text-sm hover:bg-pink-300 rounded border border-black">Delete</button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-8 flex justify-end">
            <a href="{{ route('admin.add') }}"
                class="flex items-center px-4 py-2 bg-pink-200 rounded-full hover:bg-pink-300 transition-colors group">
                <span class="text-sm text-black">Add Berita</span>
                <svg class="w-6 h-6 text-black ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </a>
        </div>
    </div>
@endsection
