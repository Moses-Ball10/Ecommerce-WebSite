@if ($paginator->hasPages())
    <nav class="flex justify-center mt-6 space-x-2 mb-4 ">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="px-3 py-1 rounded bg-gray-200 text-gray-500 cursor-not-allowed">Prev</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
                class="px-3 py-1 rounded bg-blue-600 text-white hover:bg-blue-700">Prev</a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="px-3 py-1">{{ $element }}</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="px-3 py-1 rounded bg-blue-600 text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-3 py-1 rounded bg-gray-200 hover:bg-blue-100">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
                class="px-3 py-1 rounded bg-blue-600 text-white hover:bg-blue-700">Next</a>
        @else
            <span class="px-3 py-1 rounded bg-gray-200 text-gray-500 cursor-not-allowed">Next</span>
        @endif
    </nav>
@endif