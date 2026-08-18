@php
    $cartas = [];
    if ($actividad->memoria && $actividad->memoria->cartas) {
        foreach ($actividad->memoria->cartas as $carta) {
            if ($carta->contenido && $carta->contenido_2) {
                $cartas[] = ['id' => $carta->id, 'content' => $carta->contenido, 'pairId' => $carta->pair_id];
                $cartas[] = ['id' => $carta->id.'_2', 'content' => $carta->contenido_2, 'pairId' => $carta->pair_id];
            } elseif ($carta->contenido) {
                $cartas[] = ['id' => $carta->id, 'content' => $carta->contenido, 'pairId' => $carta->pair_id];
                $cartas[] = ['id' => $carta->id.'_2', 'content' => $carta->contenido, 'pairId' => $carta->pair_id];
            } elseif ($carta->contenido_2) {
                $cartas[] = ['id' => $carta->id, 'content' => $carta->contenido_2, 'pairId' => $carta->pair_id];
                $cartas[] = ['id' => $carta->id.'_2', 'content' => $carta->contenido_2, 'pairId' => $carta->pair_id];
            }
        }
    }
    $filas = $actividad->memoria->filas ?? 2;
    $columnas = $actividad->memoria->columnas ?? 2;
@endphp
<div class="flex flex-col items-center">
    <div id="memoria-{{ $actividad->id }}-board" class="grid gap-3" style="grid-template-columns: repeat({{ $columnas }}, 100px); perspective: 1000px;"></div>
    <div class="flex justify-center gap-4 mt-4">
        <button onclick="resetMemoria({{ $actividad->id }})" class="btn-secondary text-sm">Reiniciar</button>
        <button onclick="checkMemoria({{ $actividad->id }})" class="btn-success text-sm">Comprobar</button>
    </div>
    <p class="text-sm text-gray-600 mt-2">Intentos: <span id="memoria-{{ $actividad->id }}-attempts">0</span> | Pares: <span id="memoria-{{ $actividad->id }}-pairs">0</span></p>
</div>
<script>
(function(){
    window._memoriaData = window._memoriaData || {};
    window._memoriaData[{{ $actividad->id }}] = @json($cartas);
    window._memoriaState = window._memoriaState || {};
    window._memoriaRoutes = window._memoriaRoutes || {};
    window._memoriaRoutes[{{ $actividad->id }}] = @json(route('estudiante.actividades.completar', ['actividad' => $actividad->id]));
    window._csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
})();
function initMemoria(id) {
    var cards = window._memoriaData[id].slice();
    shuffle(cards);
    var board = document.getElementById('memoria-'+id+'-board');
    board.innerHTML = '';
    var state = window._memoriaState[id] = { flipped: [], matched: 0, attempts: 0, locked: false };
    cards.forEach(function(cardData) {
        var el = document.createElement('div');
        el.className = 'relative w-24 h-24 cursor-pointer rounded-lg';
        el.style.transformStyle = 'preserve-3d';
        el.style.transition = 'transform 0.6s';
        el.dataset.pairId = cardData.pairId;
        var front = document.createElement('div');
        front.className = 'absolute inset-0 rounded-lg bg-primary-500 flex items-center justify-center text-white font-bold text-2xl';
        front.textContent = '?';
        var back = document.createElement('div');
        back.className = 'absolute inset-0 rounded-lg bg-green-500 flex items-center justify-center text-white font-bold text-sm p-1 text-center';
        back.style.transform = 'rotateY(180deg)';
        back.style.backfaceVisibility = 'hidden';
        if (typeof cardData.content === 'string' && cardData.content.match(/\.(jpeg|jpg|gif|png)$/i)) {
            var img = document.createElement('img');
            img.src = '/storage/' + cardData.content;
            img.className = 'w-full h-full object-cover rounded-lg';
            back.appendChild(img);
        } else {
            back.textContent = cardData.content;
        }
        front.style.backfaceVisibility = 'hidden';
        el.appendChild(front);
        el.appendChild(back);
        el.addEventListener('click', function(){ flipMemoria(id, el); });
        board.appendChild(el);
    });
    updateMemoriaStats(id);
}
function shuffle(arr) { for (var i = arr.length - 1; i > 0; i--) { var j = Math.floor(Math.random() * (i + 1)); var t = arr[i]; arr[i] = arr[j]; arr[j] = t; } }
function flipMemoria(id, el) {
    var state = window._memoriaState[id];
    if (state.locked || el.classList.contains('flipped') || el.classList.contains('matched') || state.flipped.length >= 2) return;
    el.classList.add('flipped'); el.style.transform = 'rotateY(180deg)';
    state.flipped.push(el);
    if (state.flipped.length === 2) {
        state.attempts++; state.locked = true; updateMemoriaStats(id);
        if (state.flipped[0].dataset.pairId === state.flipped[1].dataset.pairId) {
            state.matched++; state.flipped.forEach(function(f){ f.classList.add('matched'); f.style.pointerEvents = 'none'; var b = f.querySelector('div:last-child'); if (b) b.style.backgroundColor = '#9e9e9e'; });
            state.flipped = []; state.locked = false; updateMemoriaStats(id);
        } else { setTimeout(function(){ state.flipped.forEach(function(f){ f.classList.remove('flipped'); f.style.transform = ''; }); state.flipped = []; state.locked = false; }, 1000); }
    }
}
function updateMemoriaStats(id) {
    var state = window._memoriaState[id]; if (!state) return;
    document.getElementById('memoria-'+id+'-attempts').textContent = state.attempts;
    document.getElementById('memoria-'+id+'-pairs').textContent = state.matched;
}
function resetMemoria(id) { initMemoria(id); }
function checkMemoria(id) {
    var state = window._memoriaState[id];
    var total = window._memoriaData[id].length / 2;
    alert('Pares encontrados: '+state.matched+' / '+total+'\nIntentos: '+state.attempts+'\nPuntaje: '+(state.matched*10)+' / '+(total*10));
    if (window.SCORM_API) { SCORM_API.setScore(state.matched * 10, total * 10); SCORM_API.commit(); }
    var totalPts = total * 10;
    var pct = totalPts > 0 ? Math.round((state.matched * 10 / totalPts) * 100) : 0;
    var url = window._memoriaRoutes[id];
    if (url) fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window._csrfToken }, body: JSON.stringify({ puntaje: pct }) });
}
document.addEventListener('DOMContentLoaded', function(){ initMemoria({{ $actividad->id }}); });
</script>
