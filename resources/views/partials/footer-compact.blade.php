<!-- Compact Footer -->
<footer class="bg-slate-900 text-white">
    <div class="px-6 py-4">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <!-- Left: Logo & Info -->
                <div class="flex items-center gap-3 mb-3 md:mb-0">
                    <img src="{{ asset('image/nnhslogo.png') }}" alt="NNHS Logo" class="w-8 h-8 rounded-full object-cover ring-1 ring-blue-400/50">
                    <div>
                        <p class="text-sm font-medium text-white">© {{ date('Y') }} SpenSys Enrollment System</p>
                        <p class="text-xs text-gray-400">Developed for Nabua National High School</p>
                    </div>
                </div>
                
                <!-- Right: Status & Tech -->
                <div class="flex items-center gap-4">
                    <!-- System Status -->
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                        <span class="text-xs text-gray-400">System Online</span>
                    </div>
                    
                    <!-- Tech Stack -->
                    <div class="hidden sm:flex items-center gap-2">
                        <div class="bg-red-500/20 text-red-400 px-2 py-1 rounded text-xs font-mono">Laravel</div>
                        <div class="bg-blue-500/20 text-blue-400 px-2 py-1 rounded text-xs font-mono">Tailwind</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>