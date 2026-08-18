@props(['title', 'value', 'change' => null, 'positive' => true, 'sparklinePoints' => null, 'sparklineArea' => null, 'sparklineColor' => '#6600FF', 'sparklineTotal' => null])

@php
    $numericTarget = preg_replace('/[^0-9.]/', '', $value);
    $suffix = trim(str_replace($numericTarget, '', $value));
    $animId = 'stat-' . \Illuminate\Support\Str::random(8);
@endphp

<div class="bg-gradient-to-br from-primary-50 to-primary-100 rounded-xl shadow-sm border border-primary-100 border-t-4 border-t-primary-500 p-6 transition-all duration-300 hover:shadow-md hover:border-primary-200">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-500 font-sans">{{ $title }}</p>
            <p class="mt-1 text-4xl font-bold text-gray-900 font-sans">
                @if (is_numeric($numericTarget) && $numericTarget > 0)
                    <span id="{{ $animId }}" data-target="{{ $numericTarget }}">0</span>{{ $suffix ? ' ' . $suffix : '' }}
                @else
                    {{ $value }}
                @endif
            </p>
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
            @if ($sparklinePoints)
                <div class="mt-3 pt-3 border-t border-primary-200/50">
                    @if ($sparklineTotal > 0)
                        <div class="flex items-center justify-between mb-0.5">
                            <span class="text-xs text-gray-500 font-sans">últ. 14 días</span>
                            <span class="text-xs font-semibold text-gray-900 font-sans">{{ $sparklineTotal }} total</span>
                        </div>
                        <svg viewBox="0 0 100 20" class="w-full h-5" preserveAspectRatio="none">
                            <defs>
                                <linearGradient id="areaGrad-{{ str_replace('#', '', $sparklineColor) }}" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="{{ $sparklineColor }}" stop-opacity="0.35"/>
                                    <stop offset="100%" stop-color="{{ $sparklineColor }}" stop-opacity="0.02"/>
                                </linearGradient>
                            </defs>
                            @if ($sparklineArea)
                                <path fill="url(#areaGrad-{{ str_replace('#', '', $sparklineColor) }})" d="{{ $sparklineArea }}" />
                            @endif
                            <polyline fill="none" stroke="{{ $sparklineColor }}" stroke-width="1.5" points="{{ $sparklinePoints }}" />
                        </svg>
                        <div class="flex justify-between text-[9px] text-gray-400 mt-0.5">
                            <span>{{ now()->subDays(13)->format('d/m') }}</span>
                            <span>{{ now()->subDays(6)->format('d/m') }}</span>
                            <span>{{ now()->format('d/m') }}</span>
                        </div>
                    @else
                        <p class="text-xs text-gray-400 italic font-sans">Sin actividad reciente</p>
                    @endif
                </div>
            @endif
        </div>

        {{ $icon ?? '' }}
    </div>
</div>
