@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="main-content" style="padding-top: 150px">
        {{-- Sidebar kiri --}}
        <aside class="sidebar-left">
            {{-- Latest Articles --}}
            <div class="latest-articles">
                <h3 class="section-title">LATEST ARTICLES</h3>
                <ul>
                    @foreach ($latestNews as $news)
                        <li>
                            <a href="{{ route('show', ['id' => $news->id_berita]) }}" class="text-blue-600 hover:underline">
                                {{ $news->judul_berita }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Recommended --}}
            <div class="recommended">
                <h3 class="section-title">RECOMMENDED</h3>
                @foreach ($recommended as $news)
                    <div class="recommended-item">
                        <a href="{{ route('show', ['id' => $news->id_berita]) }}">
                            <img src="{{ asset('berita/' . $news->gambar_berita) }}" class="rec-image" />
                            <div class="rec-text">{{ Str::limit($news->isi_berita, 100) }}</div>
                        </a>
                    </div>
                @endforeach
            </div>

            {{-- Most Popular --}}
            <div class="most-popular">
                <h3 class="section-title">MOST POPULAR</h3>
                <ol>
                    @foreach ($mostPopular as $news)
                        <li>
                            <a href="{{ route('show', ['id' => $news->id_berita]) }}" class="text-blue-600 hover:underline">
                                {{ $news->judul_berita }}
                            </a>
                        </li>
                    @endforeach
                </ol>
            </div>
        </aside>

        {{-- Konten Utama --}}
        <main class="content-main">
            {{-- Breaking News --}}
            <section class="breaking-news">
                <h2 class="section-header">Breaking News</h2>
                <div class="breaking-main">
                    @foreach ($breakingNews as $news)
                        <div class="breaking-item">
                            <a href="{{ route('show', ['id' => $news->id_berita]) }}">
                                <img src="{{ asset('berita/' . $news->gambar_berita) }}" class="breaking-image" />
                                <div class="article-date">{{ $news->created_at->format('d M Y') }} |</div>
                                <h3 class="article-title">{{ $news->judul_berita }}</h3>
                                <p class="article-excerpt">{{ Str::limit($news->isi_berita, 150) }}</p>
                                <span class="read-more">READ MORE</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Featured Stories --}}
            <section class="featured-stories">
                <div class="featured-header">
                    <h2 class="featured-title">Featured Stories</h2>
                    <a href="{{ route('berita.featured') }}"
                        class="see-all flex items-center text-blue-600 hover:underline">
                        <span>See All</span>
                        <span class="ml-1">→</span>
                    </a>

                </div>
                <div class="featured-grid">
                    @foreach ($featuredStories as $story)
                        <div class="featured-item">
                            <a href="{{ route('show', ['id' => $story->id_berita]) }}">
                                <div class="featured-image">
                                    <img src="{{ asset('berita/' . $story->gambar_berita) }}" alt=""
                                        class="w-full h-32 object-cover">
                                </div>
                                <div class="article-date">{{ $story->created_at->format('d M Y') }} |</div>
                                <h4 class="article-title">{{ Str::limit($story->judul_berita, 50) }}</h4>
                                <p class="article-excerpt">{{ Str::limit($story->isi_berita, 80) }}</p>
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>
        </main>

        {{-- Sidebar kanan --}}
        <aside class="sidebar-right">
            <div class="daily-feed">
                <h3 class="section-header">Daily Feed</h3>
                @forelse($dailyFeed as $item)
                    <div class="daily-feed-item">
                        <a href="{{ route('show', ['id' => $item->id_berita]) }}">
                            <div class="daily-feed-date">{{ $item->created_at->format('d M Y') }} |</div>
                            <h4 class="daily-feed-title">{{ Str::limit($item->judul_berita, 50) }}</h4>
                            <p class="daily-feed-excerpt">{{ Str::limit($item->isi_berita, 80) }}</p>
                        </a>
                    </div>
                @empty
                    <p class="text-sm italic">Belum ada berita hari ini.</p>
                @endforelse
            </div>
        </aside>
    </div>
@endsection
