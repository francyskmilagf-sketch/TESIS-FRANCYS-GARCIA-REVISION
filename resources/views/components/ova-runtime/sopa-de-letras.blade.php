@php
    $sopa = $actividad->sopaDeLetras;
    $sopaPalabrasList = $sopa ? $sopa->palabras->map(fn($p) => strtoupper($p->palabra))->values()->toArray() : [];
@endphp
@if($sopa)
<div class="flex flex-col items-center">
    <div id="sopa-{{ $actividad->id }}-grid" class="inline-grid gap-0 border-2 border-gray-300 rounded-lg overflow-hidden mb-4 select-none" style="grid-template-columns: repeat({{ $sopa->columnas }}, 36px);"></div>
    <div class="flex gap-2 mb-4 justify-center">
        <button id="sopa-{{ $actividad->id }}-check" class="btn-success text-sm">Comprobar</button>
        <button id="sopa-{{ $actividad->id }}-reset" class="btn-secondary text-sm">Reiniciar</button>
    </div>
    <div class="text-center">
        <h5 class="font-semibold text-gray-800 mb-2">Palabras a encontrar:</h5>
        <ul class="flex flex-wrap justify-center gap-2" id="sopa-{{ $actividad->id }}-words-list"></ul>
    </div>
</div>
<script>
(function(){
    var sid = {{ $actividad->id }};
    var words = @json($sopaPalabrasList);
    var cols = {{ $sopa->columnas }};
    var rows = {{ $sopa->filas }};
    var totalWords = words.length;
    var sopaRoute = @json(route('estudiante.actividades.completar', ['actividad' => $actividad->id]));
    var csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    var letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    var grid = [];
    var foundWords = [];
    var selectedCells = [];
    var isSelecting = false;
    var startCell = null;
    function init() {
        foundWords = [];
        selectedCells = [];
        isSelecting = false;
        startCell = null;
        grid = Array(rows).fill(null).map(function(){ return Array(cols).fill(''); });
        placeWords();
        fillRest();
        renderGrid();
        renderWordsList();
    }
    function placeWords() {
        words.forEach(function(w) {
            var placed = false;
            var attempts = 0;
            while (!placed && attempts < 100) {
                var dir = Math.floor(Math.random() * 3);
                var r = Math.floor(Math.random() * rows);
                var c = Math.floor(Math.random() * cols);
                if (tryPlace(w, r, c, dir)) placed = true;
                attempts++;
            }
        });
    }
    function tryPlace(word, sr, sc, dir) {
        var dr = [0, 1, 1][dir];
        var dc = [1, 0, 1][dir];
        var cells = [];
        for (var k = 0; k < word.length; k++) {
            var nr = sr + k * dr, nc = sc + k * dc;
            if (nr < 0 || nr >= rows || nc < 0 || nc >= cols) return false;
            if (grid[nr][nc] !== '' && grid[nr][nc] !== word[k]) return false;
            cells.push({ r: nr, c: nc });
        }
        for (var k = 0; k < word.length; k++) {
            grid[sr + k * dr][sc + k * dc] = word[k];
        }
        return true;
    }
    function fillRest() {
        for (var r = 0; r < rows; r++) {
            for (var c = 0; c < cols; c++) {
                if (grid[r][c] === '') grid[r][c] = letters[Math.floor(Math.random() * letters.length)];
            }
        }
    }
    function renderGrid() {
        var container = document.getElementById('sopa-'+sid+'-grid');
        if (!container) return;
        container.innerHTML = '';
        container.style.gridTemplateColumns = 'repeat('+cols+', 36px)';
        for (var r = 0; r < rows; r++) {
            for (var c = 0; c < cols; c++) {
                var cell = document.createElement('div');
                cell.className = 'sopa-cell w-9 h-9 flex items-center justify-center text-sm font-bold border border-gray-300 bg-white';
                cell.style.cursor = 'pointer';
                cell.style.userSelect = 'none';
                cell.textContent = grid[r][c];
                cell.dataset.row = r;
                cell.dataset.col = c;
                cell.addEventListener('mousedown', function(e) { if (e.button !== 0) return; e.preventDefault(); startSel(this); });
                cell.addEventListener('mouseover', function() { duringSel(this); });
                container.appendChild(cell);
            }
        }
        document.removeEventListener('mouseup', endSel);
        document.addEventListener('mouseup', endSel);
        document.getElementById('sopa-'+sid+'-check').addEventListener('click', showScore);
        document.getElementById('sopa-'+sid+'-reset').addEventListener('click', init);
    }
    function renderWordsList() {
        var list = document.getElementById('sopa-'+sid+'-words-list');
        if (!list) return;
        list.innerHTML = '';
        words.forEach(function(w) {
            var li = document.createElement('li');
            li.id = 'swl-'+sid+'-'+w;
            li.className = 'px-3 py-1 bg-gray-100 rounded-full text-sm text-gray-700 font-medium';
            li.textContent = w;
            list.appendChild(li);
        });
    }
    function startSel(cell) {
        isSelecting = true;
        startCell = cell;
        clearSel();
        cell.classList.add('selected');
        cell.classList.add('bg-yellow-300');
        selectedCells = [cell];
    }
    function duringSel(cell) {
        if (!isSelecting) return;
        if (!selectedCells.includes(cell)) {
            cell.classList.add('selected');
            cell.classList.add('bg-yellow-300');
            selectedCells.push(cell);
        }
    }
    function endSel() {
        if (!isSelecting) return;
        isSelecting = false;
        if (!startCell) return;
        var lastCell = selectedCells[selectedCells.length - 1];
        if (!lastCell) { clearSel(); return; }
        var sr = parseInt(startCell.dataset.row);
        var sc = parseInt(startCell.dataset.col);
        var er = parseInt(lastCell.dataset.row);
        var ec = parseInt(lastCell.dataset.col);
        var path = getLine(sr, sc, er, ec);
        clearSel();
        selectedCells = [];
        path.forEach(function(cell) {
            cell.classList.add('bg-yellow-300');
            selectedCells.push(cell);
        });
        checkWord();
    }
    function getLine(sr, sc, er, ec) {
        var cells = [];
        var rs = er === sr ? 0 : (er > sr ? 1 : -1);
        var cs = ec === sc ? 0 : (ec > sc ? 1 : -1);
        if (rs !== 0 && cs !== 0 && Math.abs(er - sr) !== Math.abs(ec - sc)) {
            clearSel(); selectedCells = []; return [];
        }
        var r = sr, c = sc;
        while (true) {
            var cell = document.querySelector('#sopa-'+sid+'-grid .sopa-cell[data-row="'+r+'"][data-col="'+c+'"]');
            if (cell) cells.push(cell);
            if (r === er && c === ec) break;
            r += rs; c += cs;
        }
        return cells;
    }
    function checkWord() {
        var word = selectedCells.map(function(cell) { return cell.textContent; }).join('');
        var rev = word.split('').reverse().join('');
        var found = null;
        if (words.indexOf(word) !== -1) found = word;
        else if (words.indexOf(rev) !== -1) found = rev;
        if (found) {
            selectedCells.forEach(function(cell) {
                cell.classList.remove('bg-yellow-300', 'bg-white');
                cell.classList.add('bg-green-300', 'text-green-800');
            });
            if (foundWords.indexOf(found) === -1) foundWords.push(found);
            var li = document.getElementById('swl-'+sid+'-'+found);
            if (li) li.className = 'px-3 py-1 bg-green-500 text-white rounded-full text-sm font-medium line-through';
        } else {
            selectedCells.forEach(function(cell) {
                cell.classList.remove('bg-yellow-300');
            });
        }
        selectedCells = [];
    }
    function clearSel() {
        document.querySelectorAll('#sopa-'+sid+'-grid .sopa-cell.bg-yellow-300').forEach(function(c) {
            c.classList.remove('bg-yellow-300');
        });
    }
    function showScore() {
        var pts = foundWords.length * 10;
        var total = totalWords * 10;
        alert('Palabras encontradas: '+foundWords.length+' / '+totalWords+'\nPuntaje: '+pts+' / '+total);
        if (window.SCORM_API) { SCORM_API.setScore(pts, total); SCORM_API.commit(); }
        var pct = total > 0 ? Math.round((pts / total) * 100) : 0;
        if (sopaRoute) fetch(sopaRoute, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }, body: JSON.stringify({ puntaje: pct }) });
    }
    init();
})();
</script>
@endif
