@extends('layouts.app')

@section('title', 'Favorites - Ping! World News')

@section('content')
<div class="container mx-auto px-4" style="padding-top: 300px;">
    <h1 class="text-2xl font-bold mb-8 pb-3 border-b-2 border-gray-300">Favorite</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @php
            $favorites = [
                ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '23 MAY 2023', 'author' => 'Admin'],
                ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '22 MAY 2023', 'author' => 'Admin'],
                ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '21 MAY 2023', 'author' => 'Admin'],
                ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '20 MAY 2023', 'author' => 'Admin'],
                ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '19 MAY 2023', 'author' => 'Admin'],
                ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '18 MAY 2023', 'author' => 'Admin'],
                ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '17 MAY 2023', 'author' => 'Admin'],
                ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '16 MAY 2023', 'author' => 'Admin'],
                ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '15 MAY 2023', 'author' => 'Admin'],
                ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '14 MAY 2023', 'author' => 'Admin'],
                ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '13 MAY 2023', 'author' => 'Admin'],
                ['title' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'date' => '12 MAY 2023', 'author' => 'Admin'],
            ];
        @endphp

        @foreach($favorites as $favorite)
            <div class="bg-white p-4 border border-gray-300 rounded-lg mb-8 h-full">
                <div class="h-48 bg-gray-200 rounded-lg mb-4"></div>
                <div class="text-xs text-gray-500 mb-1">{{ $favorite['date'] }} | {{ $favorite['author'] }}</div>
                <div class="text-sm font-semibold mb-2 leading-5">{{ $favorite['title'] }}</div>
            </div>
        @endforeach
    </div>
</div>
@endsection