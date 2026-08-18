@php
    $preguntas = $actividad->preguntas->map(function($p) {
        return [
            'question' => $p->pregunta,
            'options' => $p->opciones->map(function($o) {
                return [
                    'text' => $o->texto,
                    'correct' => (bool) $o->correcta,
                    'rationale' => $o->explicacion ?? '',
                ];
            })->toArray(),
        ];
    });
@endphp
<div id="quiz-{{ $actividad->id }}-start" class="text-center">
    <p class="text-gray-700 mb-4">Selecciona la respuesta correcta para cada una de las {{ count($preguntas) }} preguntas.</p>
    <button onclick="startQuiz({{ $actividad->id }})" class="px-6 py-3 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 transition-colors">Comenzar</button>
</div>
<div id="quiz-{{ $actividad->id }}-questions" class="hidden">
    <div class="mb-4">
        <span class="text-sm font-semibold text-primary-600" id="quiz-{{ $actividad->id }}-counter"></span>
        <h4 class="text-lg font-semibold text-gray-900 mt-1" id="quiz-{{ $actividad->id }}-question"></h4>
    </div>
    <div id="quiz-{{ $actividad->id }}-options" class="space-y-3 mb-4"></div>
    <div id="quiz-{{ $actividad->id }}-feedback" class="hidden p-4 rounded-lg text-sm"></div>
    <button id="quiz-{{ $actividad->id }}-next" class="hidden w-full mt-4 px-6 py-3 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 transition-colors" onclick="nextQuestion({{ $actividad->id }})">Siguiente</button>
</div>
<div id="quiz-{{ $actividad->id }}-results" class="hidden text-center">
    <h4 class="text-2xl font-bold text-gray-900 mb-2">¡Completado!</h4>
    <p class="text-gray-600 mb-4">Puntuación:</p>
    <div class="text-5xl font-bold text-primary-600 mb-4" id="quiz-{{ $actividad->id }}-score"></div>
    <button onclick="resetQuiz({{ $actividad->id }})" class="px-6 py-3 bg-primary-600 text-white rounded-lg font-medium hover:bg-primary-700 transition-colors">Reintentar</button>
</div>
<script>
(function(){
    window._quizData = window._quizData || {};
    window._quizData[{{ $actividad->id }}] = @json($preguntas);
    window._quizState = window._quizState || {};
    window._quizRoutes = window._quizRoutes || {};
    window._quizRoutes[{{ $actividad->id }}] = @json(route('estudiante.actividades.completar', ['actividad' => $actividad->id]));
    window._csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
})();
function startQuiz(id) {
    document.getElementById('quiz-'+id+'-start').classList.add('hidden');
    document.getElementById('quiz-'+id+'-results').classList.add('hidden');
    document.getElementById('quiz-'+id+'-questions').classList.remove('hidden');
    window._quizState[id] = { current: 0, score: 0 };
    loadQuestion(id);
}
function loadQuestion(id) {
    var state = window._quizState[id];
    var data = window._quizData[id];
    var q = data[state.current];
    document.getElementById('quiz-'+id+'-feedback').classList.add('hidden');
    document.getElementById('quiz-'+id+'-next').classList.add('hidden');
    document.getElementById('quiz-'+id+'-counter').textContent = 'Pregunta '+(state.current+1)+' de '+data.length;
    document.getElementById('quiz-'+id+'-question').textContent = q.question;
    var container = document.getElementById('quiz-'+id+'-options');
    container.innerHTML = '';
    q.options.forEach(function(opt, i) {
        var btn = document.createElement('button');
        btn.textContent = opt.text;
        btn.className = 'w-full p-4 border-2 border-gray-200 rounded-lg text-left hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-400';
        btn.onclick = function(){ selectAnswer(id, i); };
        container.appendChild(btn);
    });
}
function selectAnswer(id, selected) {
    var state = window._quizState[id];
    var data = window._quizData[id];
    var q = data[state.current];
    var btns = document.getElementById('quiz-'+id+'-options').querySelectorAll('button');
    btns.forEach(function(b){ b.disabled = true; });
    var fb = document.getElementById('quiz-'+id+'-feedback');
    fb.classList.remove('hidden');
    if (q.options[selected].correct) {
        state.score += 15;
        btns[selected].classList.add('bg-green-100', 'border-green-500');
        fb.className = 'p-4 rounded-lg text-sm bg-green-100 text-green-800';
        fb.innerHTML = '<strong>¡Correcto!</strong> '+q.options[selected].rationale;
    } else {
        btns[selected].classList.add('bg-red-100', 'border-red-500');
        fb.className = 'p-4 rounded-lg text-sm bg-red-100 text-red-800';
        var correct = q.options.find(function(o){ return o.correct; });
        fb.innerHTML = '<strong>Incorrecto.</strong> La respuesta correcta es: "'+correct.text+'". '+correct.rationale;
        q.options.forEach(function(o, i){ if (o.correct) btns[i].classList.add('bg-green-100', 'border-green-500'); });
    }
    var nextBtn = document.getElementById('quiz-'+id+'-next');
    nextBtn.classList.remove('hidden');
    nextBtn.textContent = state.current === data.length-1 ? 'Ver Resultados' : 'Siguiente Pregunta';
}
function nextQuestion(id) {
    var state = window._quizState[id];
    var data = window._quizData[id];
    state.current++;
    if (state.current < data.length) { loadQuestion(id); }
    else { showResults(id); }
}
function showResults(id) {
    var state = window._quizState[id];
    var data = window._quizData[id];
    document.getElementById('quiz-'+id+'-questions').classList.add('hidden');
    document.getElementById('quiz-'+id+'-results').classList.remove('hidden');
    document.getElementById('quiz-'+id+'-score').textContent = state.score+'/'+(data.length*15);
    if (window.SCORM_API) { SCORM_API.setScore(state.score, data.length * 15); SCORM_API.commit(); }
    var totalPts = data.length * 15;
    var pct = totalPts > 0 ? Math.round((state.score / totalPts) * 100) : 0;
    var url = window._quizRoutes[id];
    if (url) fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window._csrfToken }, body: JSON.stringify({ puntaje: pct }) });
}
function resetQuiz(id) {
    document.getElementById('quiz-'+id+'-results').classList.add('hidden');
    document.getElementById('quiz-'+id+'-start').classList.remove('hidden');
}
</script>
