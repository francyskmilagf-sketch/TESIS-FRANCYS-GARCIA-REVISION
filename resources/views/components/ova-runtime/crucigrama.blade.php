@php
    $crucigrama = $actividad->crucigrama;
    $cruciPalabrasDataP = $crucigrama && $crucigrama->palabras ? $crucigrama->palabras->map(function($p) {
        return ['palabra' => $p->palabra, 'fila' => $p->fila_inicio, 'col' => $p->col_inicio, 'dir' => $p->direccion, 'pista' => $p->pista];
    })->values() : [];
    $numero = 1;
    $celdasNumeradas = [];
    foreach (($crucigrama->palabras ?? []) as $pw) {
        $key = $pw->fila_inicio . '-' . $pw->col_inicio;
        if (!isset($celdasNumeradas[$key])) {
            $celdasNumeradas[$key] = $numero++;
        }
    }
@endphp
@if($crucigrama)
<style>
.cruci-highlight { background-color: #fff3cd !important; }
.cruci-cell.bg-green-100 input { background-color: #d4edda; }
.cruci-cell.bg-red-100 input { background-color: #f8d7da; }
.cruci-cell.bg-blue-100 input { background-color: #cce5ff; }
.cruci-cell input { font-family: Arial, Helvetica, sans-serif !important; }
</style>
<div class="flex flex-col items-center">
    <div id="cruci-{{ $actividad->id }}-grid" class="inline-grid gap-px bg-gray-300 rounded-lg overflow-hidden" style="grid-template-columns: repeat({{ $crucigrama->columnas }}, 50px);"></div>
    <div class="flex flex-wrap gap-2 mt-4 justify-center">
        <button id="cruci-{{ $actividad->id }}-check" class="btn-success text-sm">Verificar</button>
        <button id="cruci-{{ $actividad->id }}-reveal" class="btn-primary text-sm">Revelar Todo</button>
        <button id="cruci-{{ $actividad->id }}-clear" class="btn-secondary text-sm">Limpiar</button>
    </div>
    <div class="mt-4 w-full">
        <h5 class="font-semibold text-gray-800 mb-2">Pistas:</h5>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="font-medium text-gray-600 mb-1">Horizontales:</p>
                <ul class="space-y-1">
                    @foreach($crucigrama->palabras->where('direccion', 'horizontal') as $pw)
                    <li><strong>{{ $celdasNumeradas[$pw->fila_inicio . '-' . $pw->col_inicio] }}</strong>. {{ $pw->pista }}</li>
                    @endforeach
                </ul>
            </div>
            <div>
                <p class="font-medium text-gray-600 mb-1">Verticales:</p>
                <ul class="space-y-1">
                    @foreach($crucigrama->palabras->where('direccion', 'vertical') as $pw)
                    <li><strong>{{ $celdasNumeradas[$pw->fila_inicio . '-' . $pw->col_inicio] }}</strong>. {{ $pw->pista }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
<script>
(function(){
    var cid = {{ $actividad->id }};
    var palabras = @json($cruciPalabrasDataP);
    var cols = {{ $crucigrama->columnas }};
    var rows = {{ $crucigrama->filas }};
    var cruciRoute = @json(route('estudiante.actividades.completar', ['actividad' => $actividad->id]));
    var csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    var dirs = { horizontal: [0,1], vertical: [1,0] };
    var grid = [];
    for (var r = 0; r < rows; r++) { grid[r] = []; for (var c = 0; c < cols; c++) grid[r][c] = { blocked: true, char: '', num: '' }; }
    palabras.forEach(function(pw) {
        var d = dirs[pw.dir] || [0,1];
        for (var k = 0; k < pw.palabra.length; k++) {
            var nr = pw.fila + k*d[0], nc = pw.col + k*d[1];
            if (nr >= 0 && nr < rows && nc >= 0 && nc < cols) {
                grid[nr][nc].blocked = false;
                grid[nr][nc].char = pw.palabra[k].toUpperCase();
            }
        }
    });
    window._cruciGrid = window._cruciGrid || {};
    window._cruciGrid[cid] = grid;
    var num = 1;
    var used = {};
    palabras.forEach(function(pw) {
        var key = pw.fila+'-'+pw.col;
        if (!used[key]) { used[key] = true; grid[pw.fila][pw.col].num = num++; }
    });
    function getWordByCell(r, c) {
        for (var i = 0; i < palabras.length; i++) {
            var pw = palabras[i];
            var d = dirs[pw.dir] || [0,1];
            var endR = pw.fila + (pw.palabra.length - 1) * d[0];
            var endC = pw.col + (pw.palabra.length - 1) * d[1];
            if (d[0] === 0) {
                if (r === pw.fila && c >= pw.col && c <= endC) return pw;
            } else {
                if (c === pw.col && r >= pw.fila && r <= endR) return pw;
            }
        }
        return null;
    }
    function getNextCell(r, c, word) {
        var d = dirs[word.dir] || [0,1];
        var nr = r + d[0], nc = c + d[1];
        if (nr >= 0 && nr < rows && nc >= 0 && nc < cols) {
            var inp = container.querySelector('input[data-row="'+nr+'"][data-col="'+nc+'"]');
            if (inp) return inp;
        }
        return null;
    }
    function getPrevCell(r, c, word) {
        var d = dirs[word.dir] || [0,1];
        var nr = r - d[0], nc = c - d[1];
        if (nr >= 0 && nr < rows && nc >= 0 && nc < cols) {
            var inp = container.querySelector('input[data-row="'+nr+'"][data-col="'+nc+'"]');
            if (inp) return inp;
        }
        return null;
    }
    function highlightWord(word) {
        var d = dirs[word.dir] || [0,1];
        container.querySelectorAll('.cruci-cell').forEach(function(cel) { cel.classList.remove('cruci-highlight'); });
        for (var k = 0; k < word.palabra.length; k++) {
            var nr = word.fila + k*d[0], nc = word.col + k*d[1];
            var cel = container.querySelector('.cruci-cell[data-row="'+nr+'"][data-col="'+nc+'"]');
            if (cel) cel.classList.add('cruci-highlight');
        }
    }
    var container = document.getElementById('cruci-'+cid+'-grid');
    if (!container) return;
    container.innerHTML = '';
    for (var r = 0; r < rows; r++) {
        for (var c = 0; c < cols; c++) {
            var cel = grid[r][c];
            if (cel.blocked) {
                var el = document.createElement('div');
                el.className = 'w-[50px] h-[50px] bg-gray-900';
                container.appendChild(el);
            } else {
                var wrap = document.createElement('div');
                wrap.className = 'relative w-[50px] h-[50px] cruci-cell overflow-visible';
                wrap.dataset.row = r;
                wrap.dataset.col = c;
                var input = document.createElement('input');
                input.type = 'text';
                input.maxLength = 1;
                input.className = 'w-full h-full text-center font-bold uppercase outline-none focus:ring-2 focus:ring-primary-400 bg-white';
                input.style.fontSize = '20px';
                input.style.padding = '0';
                input.style.border = 'none';
                input.style.lineHeight = '1';
                input.style.fontFamily = 'Arial, Helvetica, sans-serif';
                input.inputMode = 'text';
                input.autocomplete = 'off';
                input.dataset.row = r;
                input.dataset.col = c;
                if (cel.num) {
                    var numLabel = document.createElement('span');
                    numLabel.className = 'absolute text-[10px] font-semibold text-gray-500 leading-none pointer-events-none';
                    numLabel.style.top = '1px';
                    numLabel.style.left = '3px';
                    numLabel.textContent = cel.num;
                    wrap.appendChild(numLabel);
                }
                wrap.appendChild(input);
                container.appendChild(wrap);
            }
        }
    }
    container.addEventListener('input', function(e) {
        if (e.target.tagName !== 'INPUT') return;
        var inp = e.target;
        inp.value = inp.value.toUpperCase().replace(/[^A-ZÑ]/g, '');
        if (inp.value === '') return;
        var r = parseInt(inp.dataset.row), c = parseInt(inp.dataset.col);
        var word = getWordByCell(r, c);
        if (!word) return;
        var next = getNextCell(r, c, word);
        if (next) next.focus();
    });
    container.addEventListener('keydown', function(e) {
        if (e.target.tagName !== 'INPUT') return;
        var inp = e.target;
        var r = parseInt(inp.dataset.row), c = parseInt(inp.dataset.col);
        if (e.key === 'Backspace') {
            if (inp.value === '') {
                var word = getWordByCell(r, c);
                if (word) {
                    var prev = getPrevCell(r, c, word);
                    if (prev) { prev.value = ''; prev.focus(); }
                }
            }
            return;
        }
        if (e.key.startsWith('Arrow')) {
            e.preventDefault();
            var nr = r, nc = c;
            if (e.key === 'ArrowUp') nr = Math.max(0, nr - 1);
            else if (e.key === 'ArrowDown') nr = Math.min(rows - 1, nr + 1);
            else if (e.key === 'ArrowLeft') nc = Math.max(0, nc - 1);
            else if (e.key === 'ArrowRight') nc = Math.min(cols - 1, nc + 1);
            var target = container.querySelector('input[data-row="'+nr+'"][data-col="'+nc+'"]');
            if (target) target.focus();
            return;
        }
    });
    container.addEventListener('focusin', function(e) {
        if (e.target.tagName !== 'INPUT') return;
        var r = parseInt(e.target.dataset.row), c = parseInt(e.target.dataset.col);
        var word = getWordByCell(r, c);
        if (word) highlightWord(word);
    });
    document.getElementById('cruci-'+cid+'-check').addEventListener('click', function() {
        var correctWords = 0;
        var totalWords = 0;
        palabras.forEach(function(pw) {
            totalWords++;
            var d = dirs[pw.dir] || [0,1];
            var allOk = true;
            for (var k = 0; k < pw.palabra.length; k++) {
                var nr = pw.fila + k*d[0], nc = pw.col + k*d[1];
                var inp = container.querySelector('input[data-row="'+nr+'"][data-col="'+nc+'"]');
                if (!inp) { allOk = false; continue; }
                var val = inp.value.toUpperCase();
                if (val === pw.palabra[k].toUpperCase()) {
                    inp.parentElement.classList.add('bg-green-100');
                    inp.parentElement.classList.remove('bg-red-100');
                } else if (val) {
                    inp.parentElement.classList.add('bg-red-100');
                    inp.parentElement.classList.remove('bg-green-100');
                    allOk = false;
                } else {
                    inp.parentElement.classList.remove('bg-green-100', 'bg-red-100');
                    allOk = false;
                }
            }
            if (allOk) correctWords++;
        });
        var pts = correctWords * 10;
        var max = totalWords * 10;
        alert('Palabras correctas: '+correctWords+' / '+totalWords+'\nPuntaje: '+pts+' / '+max);
        if (window.SCORM_API) { SCORM_API.setScore(pts, max); SCORM_API.commit(); }
        var pct = max > 0 ? Math.round((pts / max) * 100) : 0;
        if (cruciRoute) fetch(cruciRoute, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }, body: JSON.stringify({ puntaje: pct }) });
    });
    document.getElementById('cruci-'+cid+'-reveal').addEventListener('click', function() {
        palabras.forEach(function(pw) {
            var d = dirs[pw.dir] || [0,1];
            for (var k = 0; k < pw.palabra.length; k++) {
                var nr = pw.fila + k*d[0], nc = pw.col + k*d[1];
                var inp = container.querySelector('input[data-row="'+nr+'"][data-col="'+nc+'"]');
                if (inp) {
                    inp.value = pw.palabra[k].toUpperCase();
                    inp.parentElement.classList.add('bg-blue-100');
                    inp.parentElement.classList.remove('bg-green-100', 'bg-red-100');
                }
            }
        });
    });
    document.getElementById('cruci-'+cid+'-clear').addEventListener('click', function() {
        container.querySelectorAll('input').forEach(function(inp) {
            inp.value = '';
            inp.parentElement.className = 'relative w-[50px] h-[50px] cruci-cell';
            inp.parentElement.classList.remove('bg-green-100', 'bg-red-100', 'bg-blue-100');
        });
        container.querySelectorAll('.cruci-cell').forEach(function(cel) {
            cel.classList.remove('cruci-highlight');
        });
    });
})();
</script>
@endif
