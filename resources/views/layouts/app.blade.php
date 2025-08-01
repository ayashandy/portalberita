<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'World News')</title>

    {{-- Include Custom Styles --}}
    @include('partials.styles')

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- AOS Animation --}}
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

    {{-- Custom CSS --}}
    <link href="{{ secure_asset('static/css/app.css') }}" rel="stylesheet">

    {{-- Additional Head Content --}}
    @stack('head')
    @stack('styles')
</head>
<body>
    {{-- Header --}}
    @include('partials.header')

    {{-- Main Content --}}
    <main class="mt-5" style="min-height: 70vh;">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- AOS Animation --}}
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

    @stack('scripts')

    {{-- Global Scripts --}}
    <script>
        // SweetAlert2 Flash Messages
        @if (session('success'))
            Swal.fire({ icon: 'success', title: 'Success!', text: '{{ session('success') }}', confirmButtonColor: '#FF5722' });
        @endif
        @if (session('error'))
            Swal.fire({ icon: 'error', title: 'Oops...', text: '{{ session('error') }}', confirmButtonColor: '#FF5722' });
        @endif
        @if (session('warning'))
            Swal.fire({ icon: 'warning', title: 'Warning!', text: '{{ session('warning') }}', confirmButtonColor: '#FF5722' });
        @endif
        @if (session('info'))
            Swal.fire({ icon: 'info', title: 'Info', text: '{{ session('info') }}', confirmButtonColor: '#FF5722' });
        @endif

        // AOS Init
        AOS.init({ duration: 1000, once: true, offset: 50 });

        // Search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('.search-input');
            const searchBtn = document.querySelector('.search-btn');
            if (searchBtn) {
                searchBtn.addEventListener('click', function() {
                    const query = searchInput.value.trim();
                    if (query) {
                        window.location.href = `/search?q=${encodeURIComponent(query)}`;
                    }
                });
            }
            if (searchInput) {
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        const query = this.value.trim();
                        if (query) {
                            window.location.href = `/search?q=${encodeURIComponent(query)}`;
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>
