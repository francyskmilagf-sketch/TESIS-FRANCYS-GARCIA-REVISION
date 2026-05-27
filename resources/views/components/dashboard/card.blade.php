<div {{ $attributes->merge(['class' => 'bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md hover:border-primary-100']) }}>
    {{ $header ?? '' }}

    <div class="p-6">
        {{ $slot }}
    </div>

    {{ $footer ?? '' }}
</div>
