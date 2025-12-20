<div class="relative">
    <div class="absolute left-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
        <i class="bi bi-search text-gray-400 text-sm"></i>
    </div>
    <input 
        type="text" 
        {{ $attributes->merge(['class' => 'w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 placeholder-gray-400']) }}
    />
</div>