@php $autoeval = $leccion->autoevaluacionRelacion; @endphp
@if($autoeval && $autoeval->preguntas && $autoeval->preguntas->count() > 0)
@php
    $autoPreguntas = $autoeval->preguntas->map(function($p) {
        return [
            'pregunta' => $p->pregunta,
            'options' => $p->opciones->map(function($o) {
                return ['text' => $o->texto, 'correct' => (bool) $o->correcta];
            })->toArray(),
        ];
    });
@endphp
<div class="bg-gradient-to-r from-yellow-50 to-amber-50 rounded-2xl shadow-lg p-8">
    <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-3 tracking-wider">
        <svg class="w-7 h-7 text-[var(--sc-clr)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Autoevaluación
    </h3>
    <div class="bg-white rounded-xl border-2 border-yellow-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <h4 class="font-semibold text-gray-900 text-lg">{{ $autoeval->titulo ?? 'Evaluación de la Lección' }}</h4>
                <p class="text-gray-500 mt-1">{{ $autoeval->preguntas->count() }} preguntas</p>
            </div>
            <button onclick="startAutoEval({{ $leccion->id }})"
                    class="btn-primary">
                <span>Realizar Evaluación</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                </svg>
            </button>
        </div>
    </div>
    <div id="autoeval-{{ $leccion->id }}-container" class="hidden mt-4"></div>
</div>
<script>
(function(){
    window._autoEvalData = window._autoEvalData || {};
    window._autoEvalData[{{ $leccion->id }}] = @json($autoPreguntas);
})();
function startAutoEval(id) {
    var data = window._autoEvalData[id];
    var container = document.getElementById('autoeval-'+id+'-container');
    container.classList.remove('hidden');
    container.innerHTML = '<div class="space-y-6" id="autoeval-'+id+'-content"></div>';
    window['_autoState_'+id] = { current: 0, score: 0 };
    renderAutoEvalQ(id);
}
function renderAutoEvalQ(id) {
    var state = window['_autoState_'+id];
    var data = window._autoEvalData[id];
    if (!state || !data || state.current >= data.length) return;
    var q = data[state.current];
    var html = '<div class="bg-white rounded-xl border-2 border-yellow-200 p-6">';
    html += '<p class="text-sm font-semibold text-yellow-600 mb-2">Pregunta '+(state.current+1)+' de '+data.length+'</p>';
    html += '<h4 class="text-lg font-semibold text-gray-900 mb-4">'+q.pregunta+'</h4>';
    html += '<div class="space-y-3" id="autoeval-'+id+'-opts">';
    q.options.forEach(function(opt, i) {
        html += '<button class="w-full p-4 border-2 border-gray-200 rounded-lg text-left hover:bg-gray-50 transition-colors" onclick="selectAutoEval('+id+','+i+')">'+opt.text+'</button>';
    });
    html += '</div></div>';
    document.getElementById('autoeval-'+id+'-content').innerHTML = html;
}
function selectAutoEval(id, idx) {
    var state = window['_autoState_'+id];
    var data = window._autoEvalData[id];
    var q = data[state.current];
    var btns = document.querySelectorAll('#autoeval-'+id+'-opts button');
    btns.forEach(function(b){ b.disabled = true; });
    if (q.options[idx].correct) {
        btns[idx].classList.add('bg-green-100','border-green-500');
        state.score++;
    } else {
        btns[idx].classList.add('bg-red-100','border-red-500');
        q.options.forEach(function(o,j){ if(o.correct) btns[j].classList.add('bg-green-100','border-green-500'); });
    }
    var next = document.createElement('div');
    next.className = 'mt-4 text-center';
    var label = state.current < data.length-1 ? 'Siguiente' : 'Ver Resultados';
    next.innerHTML = '<button onclick="nextAutoEval('+id+')" class="btn-primary">'+label+'</button>';
    document.getElementById('autoeval-'+id+'-content').appendChild(next);
}
function nextAutoEval(id) {
    var state = window['_autoState_'+id];
    var data = window._autoEvalData[id];
    state.current++;
    if (state.current < data.length) { renderAutoEvalQ(id); return; }
    var container = document.getElementById('autoeval-'+id+'-container');
    container.innerHTML = '<div class="bg-white rounded-xl border-2 border-yellow-200 p-6 text-center"><h4 class="text-2xl font-bold text-gray-900 mb-2">Evaluaci\u00f3n Completada</h4><p class="text-gray-600">Puntaje: <strong>'+state.score+'</strong> / '+data.length+' correctas</p><button onclick="document.getElementById(\'autoeval-'+id+'-container\').classList.add(\'hidden\')" class="mt-4 btn-primary">Cerrar</button></div>';
    if (window.SCORM_API) { SCORM_API.setScore(state.score, data.length); SCORM_API.commit(); }
}
</script>
@endif
