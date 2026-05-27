@props(['title', 'icon' => null, 'open' => false, 'alwaysShow' => false])

@php
    $shouldHide = false;
    if (!$alwaysShow) {
        if ($title == 'Administrador' && !auth()->user()->isAdmin()) $shouldHide = true;
        if ($title == 'Profesor' && !auth()->user()->isProfesor() && !auth()->user()->isAdmin()) $shouldHide = true;
        if ($title == 'Estudiante' && !auth()->user()->isEstudiante() && !auth()->user()->isAdmin()) $shouldHide = true;
    }

    $sectionClass = '';
    if ($title == 'Administrador' && auth()->user()->isAdmin()) $sectionClass = 'bg-primary-700 bg-opacity-10';
    if ($title == 'Profesor' && (auth()->user()->isProfesor() || auth()->user()->isAdmin())) $sectionClass = 'bg-primary-700 bg-opacity-10';
    if ($title == 'Estudiante' && (auth()->user()->isEstudiante() || auth()->user()->isAdmin())) $sectionClass = 'bg-primary-700 bg-opacity-10';
@endphp

<div x-data="{{ json_encode(['open' => $open]) }}"
     class="{{ $sectionClass }}"
     @if($shouldHide) hidden @endif
>
    <button @click="open = !open"
            class="flex items-center justify-between w-full px-4 py-2 rounded hover:bg-primary-700 hover:text-white transition-colors text-primary-200">
        <div class="flex items-center gap-3">
            @if($icon) {{ $icon }} @endif
            <span class="font-medium">{{ $title }}</span>
        </div>
        <svg class="w-4 h-4 transition-transform duration-200"
             :class="{ 'rotate-90': open }"
             fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
    </button>
    <div x-show="open" x-collapse class="pl-4 mt-1 space-y-1">
        {{ $slot }}
    </div>
</div>
