<footer class="bg-gray-50 border-t border-black mt-15 py-10">
    <div class="max-w-screen-2xl mx-auto grid grid-cols-3 items-center px-10">
        <!-- Kolom kiri: Logo -->
        <div class="flex items-center">
            <img src="{{ asset('logo.webp') }}" width="220" height="75" alt="Logo">
        </div>

        <!-- Kolom tengah: WORLD NEWS -->
        <div class="text-center">
            <div class="border-t border-b border-gray-400 inline-block py-2 px-4">
                <span class="text-5xl italic" style="font-family: 'Libre Bodoni', serif;">WORLD NEWS</span>
            </div>
        </div>

        <!-- Kolom kanan: Ikon sosial media -->
        <div class="flex justify-end gap-4">
            <img src="{{ asset('ig.png') }}" alt="IG" class="w-8 h-8 object-cover hover:opacity-75 transition duration-200">
            <img src="{{ asset('yt.png') }}" alt="YT" class="w-8 h-8 object-cover hover:opacity-75 transition duration-200">
            <img src="{{ asset('twt.png') }}" alt="TWT" class="w-8 h-8 object-cover hover:opacity-75 transition duration-200">
        </div>
    </div>

    <!-- Copyright -->
    <div class="max-w-screen-2xl mx-auto px-10 mt-6">
        <p class="text-sm font-light" style="font-family: 'Bricolage Grotesque', sans-serif;">
            🔗 Copyright © 2024 - The News - All rights reserved
        </p>
    </div>
</footer>
