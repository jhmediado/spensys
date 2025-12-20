<!DOCTYPE html>
<html>

<head>
    <title>@yield('title', 'Spensys')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('head')
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>

<body x-data="{ loading: false }" style="margin:0;padding:0;">

    <!-- Sidebar -->
    <div style="
        width: 250px; 
        position: fixed; 
        top: 0; 
        left: 0; 
        bottom: 0; 
        background: #f8f9fa; 
        overflow-y: auto; 
        scrollbar-width: none;    
        -ms-overflow-style: none;
    ">
        <style>
            /* Hide scrollbar (Chrome, Edge, Safari) */
            div::-webkit-scrollbar {
                display: none;
            }
        </style>
        @include('partials.sidenav')
    </div>

    <!-- Main Wrapper (Header + Content + Footer scroll together) -->
    <div style="
        margin-left: 250px; 
        display: flex; 
        flex-direction: column; 
        height: 100vh; 
        overflow-y: auto;
    ">
        <!-- Sticky Header -->
        <!-- <header style="
            background:#fff; 
            border-bottom:1px solid #ddd; 
            position: sticky; 
            top: 0; 
            z-index: 10;
        ">
            @include('partials.header')
        </header> -->

        <!-- Scrollable Content -->
        <main class="flex flex-col flex-1 overflow-auto p-4">
            <div class="flex-1">
                @yield('content')
            </div>
        </main>

        <!-- Footer (scrolls with content) -->
        <footer style="
            background:#fff; 
            border-top:1px solid #ddd; 
            text-align:center;
        ">
            @include('partials.footer')
        </footer>
    </div>

    <x-loading />
    @yield('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Show loading for all form submissions
            document.querySelectorAll('form').forEach(function (form) {
                form.addEventListener('submit', function () {
                    loading = true;
                });
            });

            // Optional: Show loading for links with a certain class
            document.querySelectorAll('a[data-loading]').forEach(function (link) {
                link.addEventListener('click', function () {
                    loading = true;
                });
            });
        });
    </script>

    <!-- Include the AI Chat Component -->
    @auth
        @include('components.ai-chat')
    @endauth

</body>

</html>