@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation">
        <ul class="flex items-center gap-2">

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <li class="px-3 py-1 rounded border text-gray-400 select-none">«</li>
            @else
                <li>
                    <button
                        wire:click="previousPage"
                        wire:loading.attr="disabled"
                        class="px-3 py-1 rounded border hover:bg-gray-100"
                        type="button"
                    >«</button>
                </li>
            @endif

            {{-- Numbers --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="px-3 py-1 text-gray-400 select-none">{{ $element }}</li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="px-3 py-1 rounded border bg-gray-200 font-semibold select-none">{{ $page }}</li>
                        @else
                            <li>
                                <button
                                    wire:click="gotoPage({{ $page }})"
                                    wire:loading.attr="disabled"
                                    class="px-3 py-1 rounded border hover:bg-gray-100"
                                    type="button"
                                >{{ $page }}</button>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <li>
                    <button
                        wire:click="nextPage"
                        wire:loading.attr="disabled"
                        class="px-3 py-1 rounded border hover:bg-gray-100"
                        type="button"
                    >»</button>
                </li>
            @else
                <li class="px-3 py-1 rounded border text-gray-400 select-none">»</li>
            @endif
        </ul>
    </nav>
@endif
