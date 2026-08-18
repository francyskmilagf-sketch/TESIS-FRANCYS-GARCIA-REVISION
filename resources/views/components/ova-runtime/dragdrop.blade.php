@php
    $items = $actividad->dragdropItems->map(function($item) {
        return ['texto' => $item->texto, 'zona' => $item->zona, 'imagen' => $item->imagen, 'orden' => $item->orden];
    })->toArray();
    $zonas = collect($items)->pluck('zona')->unique()->filter()->values();
    $totalItems = count($items);
@endphp
<div class="dd-container" data-activity-id="{{ $actividad->id }}" data-total-items="{{ $totalItems }}">
    <div class="flex flex-wrap justify-center gap-4 mb-6 dd-items" id="dd-items-{{ $actividad->id }}">
        @foreach($items as $i => $item)
        <div draggable="true" data-zone="{{ $item['zona'] }}" data-idx="{{ $i }}"
             class="w-36 border-2 border-gray-300 rounded-lg p-2 bg-white shadow cursor-grab hover:shadow-md transition-shadow text-center text-sm"
             ondragstart="ddDragStart(event)" ondragend="ddDragEnd(event)">
            @if(!empty($item['imagen']))
            <img src="/storage/{{ $item['imagen'] }}" class="w-full h-20 object-cover rounded mb-1">
            @endif
            <p class="text-gray-700">{{ $item['texto'] }}</p>
        </div>
        @endforeach
    </div>
    <div class="flex flex-wrap justify-around gap-6 dd-zones">
        @foreach($zonas as $zona)
        <div class="w-2/5 min-h-[200px] border-3 border-dashed border-gray-400 rounded-lg p-4 dd-zone"
             data-zone-label="{{ $zona }}"
             ondragover="ddDragOver(event)" ondragleave="ddDragLeave(event)" ondrop="ddDrop(event)">
            <h5 class="font-semibold text-gray-800 mb-2 text-center">{{ strtoupper($zona) }}</h5>
        </div>
        @endforeach
    </div>
    <button onclick="ddFinish({{ $actividad->id }})" class="mt-6 btn-success">Finalizar</button>
</div>
<script>
(function(){
    var ddId = {{ $actividad->id }};
    var ddTotal = {{ $totalItems }};
    var ddRoute = @json(route('estudiante.actividades.completar', ['actividad' => $actividad->id]));
    var csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    window.ddDragStart = window.ddDragStart || function(e) {
        var el = e.target.closest('[draggable]') || e.target;
        e.dataTransfer.setData('type', el.dataset.zone);
        e.dataTransfer.setData('id', el.dataset.idx);
        el.style.opacity = '0.3';
    };
    window.ddDragEnd = window.ddDragEnd || function(e) {
        var el = e.target.closest('[draggable]') || e.target;
        el.style.opacity = '1';
    };
    window.ddDragOver = window.ddDragOver || function(e) {
        e.preventDefault(); e.currentTarget.classList.add('bg-green-50');
    };
    window.ddDragLeave = window.ddDragLeave || function(e) {
        e.currentTarget.classList.remove('bg-green-50');
    };
    window.ddDrop = window.ddDrop || function(e) {
        e.preventDefault(); e.currentTarget.classList.remove('bg-green-50');
        var type = e.dataTransfer.getData('type');
        var idx = e.dataTransfer.getData('id');
        var container = e.currentTarget.closest('.dd-container');
        if (!container) return;
        var itemsContainer = container.querySelector('.dd-items');
        if (!itemsContainer) return;
        var dragged = itemsContainer.querySelector('[data-idx="'+idx+'"]');
        if (!dragged) return;
        var clone = dragged.cloneNode(true);
        clone.draggable = false;
        clone.style.cursor = 'default';
        clone.classList.remove('border-green-500', 'bg-green-50', 'border-red-500', 'bg-red-50');
        if (type === e.currentTarget.dataset.zoneLabel) clone.classList.add('border-green-500', 'bg-green-50');
        else clone.classList.add('border-red-500', 'bg-red-50');
        e.currentTarget.appendChild(clone);
        dragged.remove();
    };
    window.ddFinish = window.ddFinish || function(id) {
        var ctr = document.querySelector('.dd-container[data-activity-id="'+id+'"]');
        if (!ctr) return;
        var total = parseInt(ctr.dataset.totalItems, 10);
        var correct = 0;
        ctr.querySelectorAll('.dd-zone').forEach(function(z){
            correct += z.querySelectorAll('.border-green-500').length;
        });
        alert('Actividad finalizada\nPuntaje: '+(correct*10)+' / '+(total*10));
        if (window.SCORM_API) { SCORM_API.setScore(correct * 10, total * 10); SCORM_API.commit(); }
        var totalPts = total * 10;
        var pct = totalPts > 0 ? Math.round((correct * 10 / totalPts) * 100) : 0;
        if (ddRoute) fetch(ddRoute, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }, body: JSON.stringify({ puntaje: pct }) });
    };
})();
</script>
