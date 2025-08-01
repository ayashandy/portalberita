<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Log In</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script> {{-- ikon mata --}}
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Besley&display=swap" rel="stylesheet">
    </head>
<body>
<div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <h1 class="text-5xl font-bold text-gray-800 mb-8 text-center" style="font-family: 'Besley', serif;">LOG IN</h1>
        <div class="bg-blue-200 border-2 border-gray-800 rounded-lg p-10 text-center">
            <form action="/login" method="POST" class="space-y-6">
            @csrf
            <div class="text-left">
                <label for="email" class="block text-sm font-bold text-gray-800 mb-2 uppercase" style="font-family: 'Bebas Neue', sans-serif;">
                Email
                </label>
                <input
                type="email"
                id="email"
                name="email"
                required
                class="w-full px-3 py-3 border-2 border-gray-800 rounded-md text-base bg-white focus:outline-none focus:border-gray-600 transition-colors"
                style="font-family: 'Besley', serif;"
                >
            </div>

            <div class="text-left relative">
                <label for="password" class="block text-sm font-bold text-gray-800 mb-2 uppercase" style="font-family: 'Bebas Neue', sans-serif;"> Password</label>
                <input
                type="password"
                id="password"
                name="password"
                required
                class="w-full px-3 py-3 border-2 border-gray-800 rounded-md text-base bg-white focus:outline-none focus:border-gray-600 transition-colors pr-10"
                style="font-family: 'Besley', serif;"
                >
                <button type="button" onclick="togglePassword()" class="absolute top-10 right-3 text-gray-600 focus:outline-none">
                <i data-feather="eye" id="toggleIcon"></i>
                </button>
            </div>

            <div class="text-right">
                <a href="/forgot-password" class="text-sm text-blue-900 hover:underline font-semibold">Lupa password?</a>
            </div>

            <div class="mt-2">
                <button
                type="submit"
                class="bg-pink-200 hover:bg-pink-300 border-2 border-gray-800 rounded-md px-8 py-3 text-base font-bold text-gray-800 uppercase cursor-pointer transition-colors duration-200 inline-flex items-center space-x-2"
                >
                <span>Log In</span>
                <span class="text-lg">→</span>
                </button>
            </div>

            <div class="text-center mt-2">
                <span class="text-sm text-gray-700">Belum punya akun?
                <a href="/register" class="text-blue-900 hover:underline font-semibold">Daftar</a>
                </span>
            </div>

            <div class="text-center mt-4">
                <a
                href="/"
                class="inline-block bg-white hover:bg-gray-200 border-2 border-gray-800 text-gray-800 font-semibold px-6 py-2 rounded-md transition-colors duration-200"
                >
                ← Kembali ke Beranda
                </a>
            </div>

            </form>
        </div>
    </div>
</div>

<script>
feather.replace();

function togglePassword() {
const input = document.getElementById("password");
const icon = document.getElementById("toggleIcon");

if (input.type === "password") {
    input.type = "text";
    icon.setAttribute("data-feather", "eye-off");
} else {
    input.type = "password";
    icon.setAttribute("data-feather", "eye");
}
feather.replace();
}
</script>
</body>
</html>
