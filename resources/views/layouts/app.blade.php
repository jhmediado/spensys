<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SpenSys')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @yield('head')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        aside::-webkit-scrollbar {
            display: none;
        }
        aside {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        /* Ensure Bootstrap Icons are displayed properly */
        .bi {
            display: inline-block;
            font-family: "bootstrap-icons" !important;
            font-style: normal;
            font-weight: normal !important;
            font-variant: normal;
            text-transform: none;
            line-height: 1;
            vertical-align: -.125em;
        }
        
        /* Consistent page styling */
        .page-container {
            @apply w-full space-y-4;
        }
        
        .page-header {
            @apply bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6;
        }
        
        .page-content {
            @apply bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden;
        }
        
        .search-bar {
            @apply bg-white rounded-xl shadow-sm border border-gray-200 p-4;
        }
        
        /* Enhanced table styling */
        .data-table {
            @apply min-w-full divide-y divide-gray-200;
        }
        
        .data-table thead {
            @apply bg-gradient-to-r from-gray-50 to-gray-100;
        }
        
        .data-table th {
            @apply px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider;
        }
        
        .data-table tbody {
            @apply bg-white divide-y divide-gray-200;
        }
        
        .data-table td {
            @apply px-6 py-4 whitespace-nowrap text-sm text-gray-900;
        }
        
        /* Search input styling */
        .search-input {
            @apply w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-sm;
        }
    </style>
</head>

<body 
    x-data="{
        loading: true,
        mobileSidebarOpen: false
    }"
    x-init="
        setTimeout(() => {
            loading = false
        }, 500) // 🔴 TESTING DELAY (remove later)
    "
    x-on:keydown.escape.window="mobileSidebarOpen = false"
    class="overflow-x-hidden bg-[#f2f2f2]"
    style="margin:0;padding:0;"
>

    <!-- 🌿 MOBILE FULL-SCREEN SLIDE-IN DRAWER -->
    <div 
        x-show="mobileSidebarOpen"
        class="fixed inset-0 z-[9999] flex lg:hidden"
        aria-labelledby="slide-over-title" role="dialog" aria-modal="true"
        x-cloak
    >
        <!-- Background Overlay -->
        <div 
            x-show="mobileSidebarOpen"
            x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black bg-opacity-50"
            @click="mobileSidebarOpen = false"
        ></div>

        <!-- 🔥 Mobile Drawer Panel -->
        <div 
            x-show="mobileSidebarOpen"
            x-transition:enter="transform transition ease-in-out duration-300"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transform transition ease-in-out duration-300"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="relative w-80 max-w-[85vw] h-full bg-slate-900 shadow-2xl overflow-y-auto"
        >
            @include('partials.sidenav')
        </div>
    </div>

    <!-- 🧱 DESKTOP SIDEBAR -->
    <div class="hidden lg:block fixed top-0 left-0 bottom-0 w-64 bg-[#f2f2f2] shadow-inner overflow-y-auto"
        style="scrollbar-width: none; -ms-overflow-style: none;"
    >
        @include('partials.sidenav')
    </div>

    <!-- 🌿 MAIN LAYOUT -->
    <div class="lg:ml-64">
        
        <!-- HEADER -->
        @include('partials.header')

        <!-- MAIN CONTENT -->
<main
    x-show="!loading"
    x-transition:enter="transition ease-out duration-500 delay-150"
    x-transition:enter-start="opacity-0 translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    class="p-4 sm:p-6 bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen"
>            <div class="max-w-7xl mx-auto">
                @yield('content')
            </div>
        </main>

        <!-- FOOTER -->
        @include('partials.footer')
    </div>

    <x-loading />

    <!-- 🔔 TOAST -->
    <div 
        x-data="{ show: false, message: '', type: 'error' }"
        x-show="show"
        x-transition:enter="transform transition ease-out duration-300"
        x-transition:enter-start="translate-x-full opacity-0"
        x-transition:enter-end="translate-x-0 opacity-100"
        x-transition:leave="transform transition ease-in duration-300"
        x-transition:leave-start="translate-x-0 opacity-100"
        x-transition:leave-end="translate-x-full opacity-0"
        x-init="
            window.showToast = (msg, t = 'error') => {
                if (!msg) return;
                message = msg;
                type = t;
                show = true;
                setTimeout(() => show = false, 4000);
            }
        "
        class="fixed top-4 sm:top-5 right-4 sm:right-5 z-[9999] max-w-[calc(100vw-2rem)]"
    >
        <div 
            x-bind:class="type === 'error' ? 'bg-red-600' : 'bg-green-600'"
            class="text-white px-3 sm:px-4 py-2 sm:py-3 rounded-lg shadow-lg flex items-center space-x-2 min-w-[200px] sm:min-w-[250px]"
        >
            <svg xmlns="http://www.w3.org/2000/svg"
                class="h-4 sm:h-5 w-4 sm:w-5 flex-shrink-0 text-white"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01M12 5a7 7 0 100 14 7 7 0 000-14z" />
            </svg>
            <span x-text="message" class="text-xs sm:text-sm font-medium break-words"></span>
        </div>
    </div>

    @yield('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
           document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', () => {
        document.body.__x.$data.loading = true;
    });
});

           document.querySelectorAll('a[data-loading]').forEach(link => {
    link.addEventListener('click', () => {
        document.body.__x.$data.loading = true;
    });
});
            
            // Fix sidebar scroll position
            if (history.scrollRestoration) {
                history.scrollRestoration = 'manual';
            }
            
            const sidebar = document.getElementById('sidebar');
            if (sidebar) {
                // Restore saved position immediately
                const savedPos = localStorage.getItem('sidebarPos');
                if (savedPos) {
                    sidebar.scrollTop = parseInt(savedPos);
                }
                
                // Save position before any navigation
                window.addEventListener('beforeunload', () => {
                    localStorage.setItem('sidebarPos', sidebar.scrollTop);
                });
                
                // Save on sidebar link clicks
                sidebar.addEventListener('click', (e) => {
                    if (e.target.tagName === 'A' || e.target.closest('a')) {
                        localStorage.setItem('sidebarPos', sidebar.scrollTop);
                    }
                });
            }
        });
    </script>

</body>
</html>
