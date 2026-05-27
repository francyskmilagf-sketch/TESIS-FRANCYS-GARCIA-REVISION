@props(['href', 'active' => false])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'flex items-center gap-3 px-4 py-3 rounded-lg transition-colors duration-200 ' . ($active ? 'bg-primary-600 text-white' : 'text-primary-100 hover:bg-primary-700 hover:text-white')]) }}>
    {{ $slot }}
</a>
