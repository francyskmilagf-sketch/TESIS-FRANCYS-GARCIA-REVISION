@php
    $hasProposito = !empty($ova->proposito);
    $hasGlosario = isset($ova->glosarioTerminos) && $ova->glosarioTerminos && $ova->glosarioTerminos->count() > 0;
    $hasEnlaces = isset($ova->enlacesWeb) && $ova->enlacesWeb && $ova->enlacesWeb->count() > 0;
    $hasReferencias = isset($ova->referencias) && $ova->referencias && $ova->referencias->count() > 0;
    $hasMateriales = isset($archivosRepositorio) && $archivosRepositorio->count() > 0;
@endphp

{{-- Mobile section navigation (horizontal scrollable pills, visible only below lg) --}}
<div class="lg:hidden overflow-x-auto -mx-4 px-4 mb-8 flex gap-2 whitespace-nowrap scrollbar-hide" id="mobile-section-nav">
    <a onclick="scrollToSection('seccion-inicio')" data-section="seccion-inicio"
       class="flex-shrink-0 px-3 py-1.5 bg-primary-100 text-primary-700 rounded-full text-xs font-medium hover:bg-primary-200 transition-colors cursor-pointer">Inicio</a>
    @if($hasProposito)
    <a onclick="scrollToSection('seccion-proposito')" data-section="seccion-proposito"
       class="flex-shrink-0 px-3 py-1.5 bg-gray-100 text-gray-600 rounded-full text-xs font-medium hover:bg-gray-200 transition-colors cursor-pointer">Propósito</a>
    @endif
    <a onclick="scrollToSection('seccion-lecciones')" data-section="seccion-lecciones"
       class="flex-shrink-0 px-3 py-1.5 bg-gray-100 text-gray-600 rounded-full text-xs font-medium hover:bg-gray-200 transition-colors cursor-pointer">Lecciones</a>
    @if($hasGlosario)
    <a onclick="scrollToSection('seccion-glosario')" data-section="seccion-glosario"
       class="flex-shrink-0 px-3 py-1.5 bg-gray-100 text-gray-600 rounded-full text-xs font-medium hover:bg-gray-200 transition-colors cursor-pointer">Glosario</a>
    @endif
    @if($hasEnlaces)
    <a onclick="scrollToSection('seccion-enlaces')" data-section="seccion-enlaces"
       class="flex-shrink-0 px-3 py-1.5 bg-gray-100 text-gray-600 rounded-full text-xs font-medium hover:bg-gray-200 transition-colors cursor-pointer">Enlaces</a>
    @endif
    @if($hasMateriales)
    <a onclick="scrollToSection('seccion-materiales')" data-section="seccion-materiales"
       class="flex-shrink-0 px-3 py-1.5 bg-gray-100 text-gray-600 rounded-full text-xs font-medium hover:bg-gray-200 transition-colors cursor-pointer">Materiales</a>
    @endif
    @if($hasReferencias)
    <a onclick="scrollToSection('seccion-referencias')" data-section="seccion-referencias"
       class="flex-shrink-0 px-3 py-1.5 bg-gray-100 text-gray-600 rounded-full text-xs font-medium hover:bg-gray-200 transition-colors cursor-pointer">Referencias</a>
    @endif
</div>

{{-- Desktop layout: sidebar + content --}}
<div class="lg:flex lg:gap-8">
    {{-- Desktop sidebar (sticky) --}}
    <aside id="global-sidebar" class="hidden lg:block w-56 flex-shrink-0">
        <div class="sticky top-24 bg-white rounded-xl shadow-lg p-4">
            <h4 class="font-semibold text-gray-900 text-sm mb-3 uppercase tracking-wider">Secciones</h4>
            <nav class="space-y-1">
                <a onclick="scrollToSection('seccion-inicio')" data-section="seccion-inicio"
                   class="sidebar-link block px-3 py-2 rounded-lg text-sm border border-transparent hover:bg-primary-50 hover:text-primary-700 hover:border-primary-200 transition-all cursor-pointer">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Inicio
                    </span>
                </a>
                @if($hasProposito)
                <a onclick="scrollToSection('seccion-proposito')" data-section="seccion-proposito"
                   class="sidebar-link block px-3 py-2 rounded-lg text-sm border border-transparent hover:bg-primary-50 hover:text-primary-700 hover:border-primary-200 transition-all cursor-pointer">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        Propósito
                    </span>
                </a>
                @endif
                <a onclick="scrollToSection('seccion-lecciones')" data-section="seccion-lecciones"
                   class="sidebar-link block px-3 py-2 rounded-lg text-sm border border-transparent hover:bg-primary-50 hover:text-primary-700 hover:border-primary-200 transition-all cursor-pointer">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        Lecciones
                    </span>
                </a>
                @if($hasGlosario)
                <a onclick="scrollToSection('seccion-glosario')" data-section="seccion-glosario"
                   class="sidebar-link block px-3 py-2 rounded-lg text-sm border border-transparent hover:bg-primary-50 hover:text-primary-700 hover:border-primary-200 transition-all cursor-pointer">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        Glosario
                    </span>
                </a>
                @endif
                @if($hasEnlaces)
                <a onclick="scrollToSection('seccion-enlaces')" data-section="seccion-enlaces"
                   class="sidebar-link block px-3 py-2 rounded-lg text-sm border border-transparent hover:bg-primary-50 hover:text-primary-700 hover:border-primary-200 transition-all cursor-pointer">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        Enlaces Web
                    </span>
                </a>
                @endif
                @if($hasMateriales)
                <a onclick="scrollToSection('seccion-materiales')" data-section="seccion-materiales"
                   class="sidebar-link block px-3 py-2 rounded-lg text-sm border border-transparent hover:bg-primary-50 hover:text-primary-700 hover:border-primary-200 transition-all cursor-pointer">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zM6 20V4h7v5h5v11H6z"/></svg>
                        Materiales
                    </span>
                </a>
                @endif
                @if($hasReferencias)
                <a onclick="scrollToSection('seccion-referencias')" data-section="seccion-referencias"
                   class="sidebar-link block px-3 py-2 rounded-lg text-sm border border-transparent hover:bg-primary-50 hover:text-primary-700 hover:border-primary-200 transition-all cursor-pointer">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Referencias
                    </span>
                </a>
                @endif
            </nav>
        </div>
    </aside>

    {{-- Main content (slot) --}}
    {{ $slot }}
</div>
