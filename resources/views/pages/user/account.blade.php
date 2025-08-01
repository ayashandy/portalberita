@extends('layouts.app')

@section('title', 'Account - Ping! World News')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8" style="padding-top: 300px;">
    <div class="bg-blue-100 p-8">
        <div class="border-b border-gray-300 pb-4 mb-8">
            <h1 class="text-xl font-besley text-black">Account</h1>
        </div>

        <div class="mb-8">
            <h2 class="text-lg font-besley text-black mb-6">Hi there!</h2>

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-bebas text-gray-700 mb-2">NAME</label>
                    <input type="text" value="christian yu" class="w-full px-0 py-2 border-0 border-b border-gray-400 bg-transparent focus:outline-none focus:border-gray-600 font-besley" readonly>
                </div>
                <div class="border-b border-black my-4"></div>

                <div>
                    <label class="block text-sm font-bebas text-gray-700 mb-2">EMAIL</label>
                    <input type="email" value="christian.yu" class="w-full px-0 py-2 border-0 border-b border-gray-400 bg-transparent focus:outline-none focus:border-gray-600 font-besley" readonly>
                </div>
                <div class="border-b border-black my-4"></div>

                {{-- <div>
                    <label class="block text-sm font-bebas text-gray-700 mb-2">PASSWORD</label>
                    <input type="password" value="christian yu" class="w-full px-0 py-2 border-0 border-b border-gray-400 bg-transparent focus:outline-none focus:border-gray-600 font-besley" readonly>
                </div>
            </div> --}}
        </div>

            <button class="flex items-center px-4 py-2 bg-pink-200 rounded-full hover:bg-pink-300 transition-colors group">
                <span class="text-sm text-black">Favorite</span>
                <svg class="w-4 h-4 text-black ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                </svg>
            </button>
    </div>
</div>
@endsection
