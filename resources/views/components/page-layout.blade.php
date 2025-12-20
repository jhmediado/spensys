@props([
    'title' => 'Page Title',
    'description' => '',
    'showSearch' => true,
    'searchPlaceholder' => 'Search...',
    'searchRoute' => null,
    'showFilters' => false,
    'showActions' => false,
    'showSort' => false,
    'sortOptions' => []
])

<div class="w-full space-y-4">
    <!-- Page Header with Border -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <!-- Left: Title & Description -->
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900">{{ $title }}</h1>
                @if($description)
                    <p class="text-gray-600 text-sm mt-1">{{ $description }}</p>
                @endif
            </div>

            <!-- Right: Actions -->
            @if($showActions)
                <div class="flex items-center gap-3">
                    {{ $actions ?? '' }}
                </div>
            @endif
        </div>
    </div>

    <!-- Search & Filters Bar -->
    @if($showSearch || $showFilters || $showSort)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                
                <!-- Left: Search Bar -->
                @if($showSearch)
                    <div class="flex-1 max-w-md">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="bi bi-search text-gray-400"></i>
                            </div>
                            <form method="GET" action="{{ $searchRoute ?? request()->url() }}" class="w-full">
                                @foreach(request()->except(['search', 'page']) as $key => $value)
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endforeach
                                <input 
                                    type="text" 
                                    name="search" 
                                    value="{{ request('search') }}"
                                    placeholder="{{ $searchPlaceholder }}"
                                    class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-sm"
                                    onchange="this.form.submit()"
                                >
                            </form>
                        </div>
                    </div>
                @endif

                <!-- Right: Filters & Sort -->
                <div class="flex items-center gap-3 flex-wrap">
                    
                    <!-- Custom Filters -->
                    @if($showFilters)
                        {{ $filters ?? '' }}
                    @endif

                    <!-- Sort Dropdown -->
                    @if($showSort && count($sortOptions) > 0)
                        <div class="relative">
                            <select 
                                name="sort" 
                                onchange="window.location.href = this.value"
                                class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                            >
                                <option value="">Sort by...</option>
                                @foreach($sortOptions as $value => $label)
                                    <option value="{{ request()->fullUrlWithQuery(['sort' => $value]) }}" 
                                            @selected(request('sort') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <!-- Items per page -->
                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-600">Show:</label>
                        <form method="GET" action="{{ request()->url() }}">
                            @foreach(request()->except(['per_page', 'page']) as $key => $value)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endforeach
                            <select 
                                name="per_page" 
                                onchange="this.form.submit()"
                                class="px-2 py-1 border border-gray-300 rounded text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            >
                                @foreach([10, 25, 50, 100] as $perPage)
                                    <option value="{{ $perPage }}" @selected(request('per_page', 10) == $perPage)>
                                        {{ $perPage }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Main Content Area with Border -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        {{ $slot }}
    </div>
</div>