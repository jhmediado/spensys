@props([
    'headers' => [],
    'data' => null,
    'showPagination' => true,
    'emptyMessage' => 'No data available',
    'sortable' => false
])

<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
        @if(count($headers) > 0)
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                <tr>
                    @foreach($headers as $header)
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            @if($sortable && isset($header['sortable']) && $header['sortable'])
                                <div class="flex items-center gap-2 cursor-pointer hover:text-gray-900" 
                                     onclick="window.location.href='{{ request()->fullUrlWithQuery(['sort' => $header['key'], 'direction' => request('sort') === $header['key'] && request('direction') === 'asc' ? 'desc' : 'asc']) }}'">
                                    <span>{{ $header['label'] }}</span>
                                    @if(request('sort') === $header['key'])
                                        <i class="bi bi-chevron-{{ request('direction') === 'asc' ? 'up' : 'down' }} text-blue-600"></i>
                                    @else
                                        <i class="bi bi-chevron-expand text-gray-400"></i>
                                    @endif
                                </div>
                            @else
                                <div class="flex items-center gap-2">
                                    @if(isset($header['icon']))
                                        <i class="bi bi-{{ $header['icon'] }} text-sm"></i>
                                    @endif
                                    <span>{{ is_array($header) ? $header['label'] : $header }}</span>
                                </div>
                            @endif
                        </th>
                    @endforeach
                </tr>
            </thead>
        @endif

        <tbody class="bg-white divide-y divide-gray-200">
            {{ $slot }}
        </tbody>
    </table>

    @if($data && $data->isEmpty())
        <div class="text-center py-12">
            <div class="flex flex-col items-center">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <i class="bi bi-inbox text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $emptyMessage }}</h3>
                <p class="text-gray-600">There are currently no records to display.</p>
            </div>
        </div>
    @endif
</div>

@if($showPagination && $data && method_exists($data, 'links'))
    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="text-sm text-gray-600">
                Showing {{ $data->firstItem() ?? 0 }} - {{ $data->lastItem() ?? 0 }} of {{ $data->total() ?? 0 }} results
            </div>
            <div class="flex justify-center">
                {{ $data->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
@endif