@props(['title', 'value', 'change' => null, 'positive' => true])

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 transition-all duration-300 hover:shadow-md hover:border-primary-100">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-500 font-sans">{{ $title }}</p>
            <p class="mt-1 text-3xl font-bold text-gray-900 font-display">{{ $value }}</p>
            @if ($change)
                <p class="mt-2 text-sm {{ $positive ? 'text-green-600' : 'text-red-600' }} font-sans">
                    <span class="inline-flex items-center gap-1">
                        @if ($positive)
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                        @else
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                        @endif
                        {{ $change }}
                    </span>
                </p>
            @endif
        </div>

        {{ $icon ?? '' }}
    </div>
</div>
