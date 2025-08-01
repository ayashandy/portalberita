@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
    <div class="container mx-auto px-4" style="margin-top: 350px;">
        <div class="w-full">
            <h1 class="text-2xl font-bold mb-8 pb-3 border-b-2 border-gray-300">Articles</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $articles = [
                    ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '15 Des 2024', 'author' => 'Admin'],
                    ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '14 Des 2024', 'author' => 'Admin'],
                    ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '13 Des 2024', 'author' => 'Admin'],
                    ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '12 Des 2024', 'author' => 'Admin'],
                    ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '11 Des 2024', 'author' => 'Admin'],
                    ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '10 Des 2024', 'author' => 'Admin'],
                    ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '09 Des 2024', 'author' => 'Admin'],
                    ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '08 Des 2024', 'author' => 'Admin'],
                    ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '07 Des 2024', 'author' => 'Admin'],
                    ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '06 Des 2024', 'author' => 'Admin'],
                    ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '05 Des 2024', 'author' => 'Admin'],
                    ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '04 Des 2024', 'author' => 'Admin'],
                ];
            @endphp

            @foreach($articles as $article)
                <div class="bg-white p-4 border border-gray-300 rounded-lg mb-8 h-full">
                    <div class="h-48 bg-gray-200 rounded-lg mb-4"></div>
                    <div class="text-xs text-gray-500 mb-1">{{ $article['date'] }} | {{ $article['author'] }}</div>
                    <div class="text-sm font-semibold mb-2 leading-5">{{ $article['title'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
@endsection