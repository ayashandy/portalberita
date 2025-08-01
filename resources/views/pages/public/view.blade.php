@extends('layouts.app')

@section('title', $berita->judul_berita)

@section('content')

    <div class="min-h-screen bg-gray-50 pt-30" style="padding-top: 320px;">
        <div class="max-w-4xl mx-auto px-4 py-8">
            <!-- Main Image -->
            @if ($berita->gambar_berita)
                <div class="bg-gray-300 h-64 md:h-96 rounded-lg mb-6 overflow-hidden">
                    <img src="{{ asset('berita/' . $berita->gambar_berita) }}" alt="{{ $berita->judul_berita }}"
                        class="w-full h-full object-cover">
                </div>
            @else
                <div class="bg-gray-300 h-64 md:h-96 rounded-lg mb-6 flex items-center justify-center">
                    <span class="text-gray-500 text-lg">No Image Available</span>
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-2 mb-6">
                <div class="flex items-center gap-2 px-4 py-2 border-gray-300 bg-pink-200 rounded-full text-black">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M1.5 12s4.5-7.5 10.5-7.5S22.5 12 22.5 12s-4.5 7.5-10.5 7.5S1.5 12 1.5 12z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    <span
                        class="text-sm font-medium text-black">{{ number_format($berita->jumlah_dilihat_berita / 1000, 1) }}K</span>
                </div>
                <button
                    class="w-8 h-8 bg-pink-200 rounded-full flex items-center justify-center text-black hover:text-black transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                </button>
                <button id="shareBtn"
                    class="w-8 h-8 bg-pink-200 rounded-full flex items-center justify-center text-black hover:text-pink-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z" />
                    </svg>
                </button>
            </div>

            <!-- Title -->
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6 leading-tight font-besley">
                {{ $berita->judul_berita }}
            </h1>

            <!-- Subtitle -->
            @if ($berita->sub_judul_berita)
                <h2 class="text-xl font-semibold text-gray-700 mb-6 font-besley">
                    {{ $berita->sub_judul_berita }}
                </h2>
            @endif

            <!-- Meta Information -->
            <div class="flex items-center text-sm text-gray-500 mb-6 space-x-4">
                <span>{{ $berita->created_at->format('d M Y') }}</span>
                @if ($berita->kategori_berita)
                    <span>•</span>
                    <span>{{ $berita->kategori_berita }}</span>
                @endif
            </div>

            <!-- Article Content -->
            <div class="prose prose-lg max-w-3xl mx-auto font-besley text-justify break-words">
                <div id="shortContent">
                    {!! nl2br(e(Str::limit($berita->isi_berita, 1500, '...'))) !!}
                </div>

                @if (strlen($berita->isi_berita) > 1500)
                    <div id="fullContent" class="hidden">
                        {!! nl2br(e($berita->isi_berita)) !!}
                    </div>
                    <button id="readMoreBtn" class="mt-4 text-blue-600 hover:text-blue-800 font-medium">
                        Read More →
                    </button>
                @endif

            </div>

            <!-- Back Link -->
            <div class="mt-8 mb-8">
                <a href="{{ route('home') }}" class="text-blue-600 hover:underline text-sm">
                    ← Back to Home
                </a>
            </div>

            <!-- Comments Section -->
            <div class="bg-blue-100 rounded-lg p-6 mt-12">
                <h2 class="text-xl font-semibold text-gray-900 mb-6 font-besley">Comment ({{ $berita->komentar->count() }})
                </h2>

                <!-- Success/Error Messages -->
                @if (session('success'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Comment Form -->
                <form action="{{ route('komentar.store') }}" method="POST" class="mb-8">
                    @csrf
                    <input type="hidden" name="id_berita" value="{{ $berita->id_berita }}">
                    <div class="relative">
                        <textarea name="isi_komentar" placeholder="Your comment here..."
                            class="w-full p-4 pr-12 border border-gray-300 rounded-lg resize-none h-32 focus:outline-none focus:border-pink-500 focus:ring-1 focus:ring-pink-500 font-besley"
                            required maxlength="500"></textarea>
                        <button type="submit"
                            class="absolute right-4 bottom-4 bg-pink-200 text-white p-2 rounded-full hover:bg-black transition-colors">
                            <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                style="transform: rotate(45deg);">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                        </button>
                    </div>
                    <small class="text-gray-600 mt-2 block">Maximum 500 characters</small>
                </form>

                <!-- Comments List -->
                <div class="space-y-6">
                    @forelse ($berita->komentar->sortByDesc('created_at') as $komentar)
                        <div class="bg-white rounded-lg p-4">
                            <div class="flex items-start justify-between mb-2">
                                <h3 class="font-semibold text-gray-900 font-bebas uppercase">
                                    {{ $komentar->pengguna->nama_pengguna ?? 'ANONIM' }}
                                </h3>
                                <span class="text-xs text-gray-500">
                                    {{ $komentar->created_at->format('d M Y • H:i') }}
                                </span>
                            </div>
                            <p class="text-gray-700 text-sm leading-relaxed font-besley">
                                {{ $komentar->isi_komentar }}
                            </p>
                        </div>
                    @empty
                        <div class="bg-white rounded-lg p-8 text-center">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <p class="text-gray-500 font-besley">No comments yet.</p>
                            <p class="text-gray-400 text-sm font-besley">Be the first to comment!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Share Modal -->
    <div id="shareModal"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 opacity-0 invisible transition-all duration-300 z-50">
        <div class="bg-white rounded-2xl px-6 py-6 max-w-4xl w-full transform scale-95 transition-transform duration-300">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-semibold text-gray-900">Share With</h2>
                <button id="closeModal" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="grid grid-cols-6 gap-4 mb-6">
                <button class="flex flex-col items-center p-4 rounded-xl hover:bg-gray-50 transition-colors group">
                    <div
                        class="w-12 h-12 bg-pink-200 rounded-full flex items-center justify-center mb-2 group-hover:bg-blue-300 transition-colors">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <span class="text-sm text-gray-700">Chat</span>
                </button>

                <button class="flex flex-col items-center p-4 rounded-xl hover:bg-gray-50 transition-colors group">
                    <div
                        class="w-12 h-12 bg-pink-200 rounded-full flex items-center justify-center mb-2 group-hover:bg-blue-300 transition-colors">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            style="transform: rotate(45deg);">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                    </div>
                    <span class="text-sm text-gray-700">Telegram</span>
                </button>

                <button class="flex flex-col items-center p-4 rounded-xl hover:bg-gray-50 transition-colors group">
                    <div
                        class="w-12 h-12 bg-pink-200 rounded-full flex items-center justify-center mb-2 group-hover:bg-blue-300 transition-colors">
                        <svg class="w-6 h-6 text-gray-700" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                        </svg>
                    </div>
                    <span class="text-sm text-gray-700">Twitter</span>
                </button>

                <button class="flex flex-col items-center p-4 rounded-xl hover:bg-gray-50 transition-colors group">
                    <div
                        class="w-12 h-12 bg-pink-200 rounded-full flex items-center justify-center mb-2 group-hover:bg-blue-300 transition-colors">
                        <svg class="w-6 h-6 text-gray-700" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.085" />
                        </svg>
                    </div>
                    <span class="text-sm text-gray-700">Whatsapp</span>
                </button>

                <button class="flex flex-col items-center p-4 rounded-xl hover:bg-gray-50 transition-colors group">
                    <div
                        class="w-12 h-12 bg-pink-200 rounded-full flex items-center justify-center mb-2 group-hover:bg-blue-300 transition-colors">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span class="text-sm text-gray-700">E-mail</span>
                </button>

                <button class="flex flex-col items-center p-4 rounded-xl hover:bg-gray-50 transition-colors group">
                    <div
                        class="w-12 h-12 bg-pink-200 rounded-full flex items-center justify-center mb-2 group-hover:bg-blue-300 transition-colors">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z" />
                        </svg>
                    </div>
                    <span class="text-sm text-gray-700">More</span>
                </button>
            </div>

            <div class="border-t pt-6">
                <p class="text-center text-black mb-4">Or share with link</p>
                <div class="flex items-center gap-3 bg-gray-50 rounded-lg p-3">
                    <input type="text" value="{{ url()->current() }}"
                        class="flex-1 bg-transparent text-sm text-gray-700 outline-none" readonly id="shareUrl">
                    <button class="text-gray-500 hover:text-gray-700 transition-colors" onclick="copyToClipboard()">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Share Modal functionality
        const shareBtn = document.getElementById('shareBtn');
        const shareModal = document.getElementById('shareModal');
        const closeModal = document.getElementById('closeModal');

        shareBtn.addEventListener('click', function() {
            shareModal.classList.remove('opacity-0', 'invisible');
            shareModal.querySelector('.bg-white').classList.remove('scale-95');
            shareModal.querySelector('.bg-white').classList.add('scale-100');
            document.body.classList.add('overflow-hidden');
        });

        closeModal.addEventListener('click', function() {
            shareModal.classList.add('opacity-0', 'invisible');
            shareModal.querySelector('.bg-white').classList.remove('scale-100');
            shareModal.querySelector('.bg-white').classList.add('scale-95');
            document.body.classList.remove('overflow-hidden');
        });

        shareModal.addEventListener('click', function(e) {
            if (e.target === shareModal) {
                shareModal.classList.add('opacity-0', 'invisible');
                shareModal.querySelector('.bg-white').classList.remove('scale-100');
                shareModal.querySelector('.bg-white').classList.add('scale-95');
                document.body.classList.remove('overflow-hidden');
            }
        });

        // Read more functionality
        const readMoreBtn = document.getElementById('readMoreBtn');
        if (readMoreBtn) {
            readMoreBtn.addEventListener('click', function() {
                const shortContent = document.getElementById('shortContent');
                const fullContent = document.getElementById('fullContent');

                if (fullContent.classList.contains('hidden')) {
                    fullContent.classList.remove('hidden');
                    shortContent.style.display = 'none';
                    this.textContent = '← Read Less';
                } else {
                    fullContent.classList.add('hidden');
                    shortContent.style.display = 'block';
                    this.textContent = 'Read More →';
                }
            });
        }

        // Copy to clipboard functionality
        function copyToClipboard() {
            const shareUrl = document.getElementById('shareUrl');
            shareUrl.select();
            shareUrl.setSelectionRange(0, 99999);
            document.execCommand('copy');

            // Show feedback
            const button = event.target.closest('button');
            const originalHTML = button.innerHTML;
            button.innerHTML =
                '<svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';

            setTimeout(() => {
                button.innerHTML = originalHTML;
            }, 2000);
        }
    </script>
@endsection
