<div class="absolute top-0 left-0 right-0 bg-white z-[1000] border-b border-black">
    {{-- Top Bar --}}
    <div class="flex justify-between items-center px-15 py-2.5 border-b border-black text-sm"
        style="font-family: 'Bricolage Grotesque', sans-serif;">
        <div class="flex items-center gap-2">
            <img src="{{ asset('svg-bulat.svg') }}" alt="Date icon" class="w-4 h-4">
            <span>{{ date('l, F j, Y') }}</span>
        </div>
        @if (Auth::check())
            <div class="flex items-center gap-4">
                @if (Auth::user()->role_pengguna == 'admin')
                    <a href="{{ route('dashboard') }}" class="text-current no-underline">Dashboard Admin</a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="text-current no-underline">Logout</button>
                </form>
            </div>
        @else
            <div class="flex items-center gap-2.5 text-xs">
                <img src="{{ asset('user-profile-circle.svg') }}" alt="Account icon" class="w-4 h-4">
                <a href="{{ route('showLogin') }}" class="text-current no-underline">Account</a>
            </div>
        @endif
    </div>

    {{-- Logo and Navigation --}}
    <div class="flex justify-between items-center px-[60px] py-[20px]">
        <div class="flex items-center gap-[300px]">
            <a href="{{ route('home') }}">
                <div class="flex items-center">
            <img src="{{ asset('logo.webp') }}" width="220" height="75" alt="Logo">
        </div>
            </a>
            <a href="{{ route('home') }}">
                <div class="text-center">
            <div class="border-t border-b border-gray-400 inline-block py-2 px-4">
                <span class="text-5xl italic" style="font-family: 'Libre Bodoni', serif;">WORLD NEWS</span>
            </div>
        </div>
            </a>
        </div>
        <div class="relative w-[300px]">
            <form action="{{ route('search') }}" method="GET" class="relative w-[300px]">
                <input type="text" name="search"
                    class="w-full py-[8px] pr-[35px] pl-[15px] border border-black text-sm bg-transparent placeholder-gray-600"
                    style="font-family: 'Besley', serif;" placeholder="Search here...." value="{{ request('search') }}">
                <button type="submit"
                    class="absolute right-[10px] top-1/2 transform -translate-y-1/2 bg-transparent border-none cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
            </form>

        </div>
    </div>

    {{-- Navigation --}}
    <nav class="bg-pink-200 border-t border-b border-black">
        <div class="max-w-screen-xl mx-auto px-[60px] py-[10px]">
            <div class="flex justify-around items-center text-[24px]" style="font-family: 'Bebas Neue', sans-serif;">
                <div class="cursor-pointer transition-opacity duration-300 hover:opacity-70">
                    <a href="{{ route('home') }}" class="text-current no-underline">HOME</a>
                </div>
                <div class="cursor-pointer transition-opacity duration-300 hover:opacity-70">
                    <a href="{{ route('search', ['search' => 'politics']) }}"
                        class="text-current no-underline">POLITICS</a>
                </div>
                <div class="cursor-pointer transition-opacity duration-300 hover:opacity-70">
                    <a href="{{ route('search', ['search' => 'fashion']) }}"
                        class="text-current no-underline">FASHION</a>
                </div>
                <div class="cursor-pointer transition-opacity duration-300 hover:opacity-70">
                    <a href="{{ route('search', ['search' => 'sports']) }}"
                        class="text-current no-underline">SPORTS</a>
                </div>
                <div class="cursor-pointer transition-opacity duration-300 hover:opacity-70">
                    <a href="{{ route('search', ['search' => 'tech']) }}" class="text-current no-underline">TECH</a>
                </div>

                {{-- Dropdown --}}
                <div class="relative inline-block overflow-visible">
                    <button class="flex items-center px-3 py-2 cursor-pointer" id="tailwind-more-button">
                        MORE
                        <svg class="w-4 h-4 ml-2 transition-transform duration-300" id="tailwind-dropdown-arrow"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </button>
                    <div class="absolute top-full left-0 w-auto min-w-[200px] bg-pink-100 border border-black shadow-lg transform transition-all duration-300 ease-in-out opacity-0 scale-95 pointer-events-none z-50 origin-top px-4 py-2"
                        id="tailwind-dropdown-menu">
                        <a href="{{ route('search', ['search' => 'politics']) }}"
                            class="block px-4 py-2 text-black hover:bg-pink-200 transition-colors duration-200 whitespace-nowrap">POLITICS</a>
                        <a href="{{ route('search', ['search' => 'fashion']) }}"
                            class="block px-4 py-2 text-black hover:bg-pink-200 transition-colors duration-200 whitespace-nowrap">FASHION</a>
                        <a href="{{ route('search', ['search' => 'sports']) }}"
                            class="block px-4 py-2 text-black hover:bg-pink-200 transition-colors duration-200 whitespace-nowrap">SPORTS</a>
                        <a href="{{ route('search', ['search' => 'technology']) }}"
                            class="block px-4 py-2 text-black hover:bg-pink-200 transition-colors duration-200 whitespace-nowrap">TECHNOLOGY</a>
                        <a href="{{ route('search', ['search' => 'business']) }}"
                            class="block px-4 py-2 text-black hover:bg-pink-200 transition-colors duration-200 whitespace-nowrap">BUSINESS</a>
                        <a href="{{ route('search', ['search' => 'health']) }}"
                            class="block px-4 py-2 text-black hover:bg-pink-200 transition-colors duration-200 whitespace-nowrap">HEALTH</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>


    {{-- JavaScript untuk dropdown --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tailwindMoreButton = document.getElementById('tailwind-more-button');
            const tailwindDropdownMenu = document.getElementById('tailwind-dropdown-menu');
            const tailwindDropdownArrow = document.getElementById('tailwind-dropdown-arrow');

            tailwindMoreButton.addEventListener('click', function(e) {
                e.stopPropagation();

                const isOpen = !tailwindDropdownMenu.classList.contains('opacity-0');

                if (isOpen) {
                    tailwindDropdownMenu.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
                    tailwindDropdownMenu.classList.remove('opacity-100', 'scale-100',
                        'pointer-events-auto');
                    tailwindDropdownArrow.classList.remove('rotate-180');
                } else {
                    tailwindDropdownMenu.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
                    tailwindDropdownMenu.classList.add('opacity-100', 'scale-100', 'pointer-events-auto');
                    tailwindDropdownArrow.classList.add('rotate-180');
                }
            });

            document.addEventListener('click', function() {
                tailwindDropdownMenu.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
                tailwindDropdownMenu.classList.remove('opacity-100', 'scale-100', 'pointer-events-auto');
                tailwindDropdownArrow.classList.remove('rotate-180');
            });
        });
    </script>
</div>
