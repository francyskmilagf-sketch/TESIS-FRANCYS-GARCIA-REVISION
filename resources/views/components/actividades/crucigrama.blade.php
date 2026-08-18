@props(['actividad'])

@php
$crucigrama = $actividad->crucigrama;

// Palabras con numeración automática
$palabras = $crucigrama ? $crucigrama->palabras->map(function($p, $index) {
    return [
        'word' => $p->palabra,
        'clue' => $p->pista,
        'r' => $p->fila_inicio,
        'c' => $p->col_inicio,
        'direction' => $p->direccion === 'horizontal' ? 'H' : 'V',
        'number' => $index + 1,
    ];
}) : [];

// Dimensiones reales de la cuadrícula desde la BD
$filas = $crucigrama ? $crucigrama->filas : 10;
$columnas = $crucigrama ? $crucigrama->columnas : 10;

// Inicializar gridState dinámicamente
$gridState = array_fill(0, $filas, array_fill(0, $columnas, '#'));

// Marcar las posiciones de las palabras en el gridState (esto es importante para reflejar las palabras en el crucigrama)
foreach ($palabras as $word) {
    $r = $word['r'];
    $c = $word['c'];
    $direction = $word['direction'];

    // Ubicar las letras de las palabras en el estado de la cuadrícula
    for ($i = 0; $i < strlen($word['word']); $i++) {
        if ($direction === 'H') {
            $gridState[$r][$c + $i] = $word['word'][$i];  // Horizontal
        } else {
            $gridState[$r + $i][$c] = $word['word'][$i];  // Vertical
        }
    }
}


// Preparar datos para JS
$crosswordData = [
    'rows' => $filas,
    'cols' => $columnas,
    'gridState' => $gridState,
    'words' => $palabras,
    'startCellNumbers' => $palabras->map(fn($p) => ['r'=>$p['r'],'c'=>$p['c'],'number'=>$p['number']])->toArray(),
];
@endphp

<div class="crossword-wrapper">
    <h1>Crucigrama Interactivo</h1>

    <div class="crossword-container">
        <div id="crossword-grid" class="grid"></div>
        <div class="clues-container">
            <div class="clues-box">
                <h2>Horizontales</h2>
                <ul id="horizontal-clues"></ul>
            </div>
            <div class="clues-box">
                <h2>Verticales</h2>
                <ul id="vertical-clues"></ul>
            </div>
        </div>
    </div>

    <div class="controls">
        <button id="check-puzzle">Comprobar Crucigrama</button>
        <button id="reveal-word">Revelar Palabra Actual</button>
        <button id="reveal-all">Revelar Todo</button>
        <button id="clear-all">Limpiar Entradas</button>
    </div>
    <p id="feedback"></p>
</div>

<style>
/* --- Copia tu CSS del crucigrama aquí --- */
* { box-sizing: border-box; }
.crossword-wrapper { font-family: sans-serif; display: flex; flex-direction: column; align-items: center; padding: 20px; }
.crossword-container { display: flex; flex-wrap: wrap; gap: 25px; justify-content: center; max-width: 1100px; }
.grid { display: grid; gap: 1px; background-color: #111827; width: clamp(280px, 85vmin, 550px); aspect-ratio: 1/1; border-radius: 4px; overflow: hidden; }
.cell { background-color: white; position: relative; display: flex; justify-content: center; align-items: center; }
.cell.empty { background-color: #424242; }
.cell input { width: 100%; height: 100%; text-align: center; font-size: clamp(0.7em, 4vmin, 1.6em); border: none; background: transparent; outline: none; text-transform: uppercase; }
.cell .clue-number { position: absolute; top: 2px; left: 3px; font-size: clamp(0.45em, 1.8vmin, 0.7em); color: #374151; font-weight: 600; pointer-events: none;  }
.cell.correct input { color: #155724; background-color: #d4edda; font-weight: bold; }
.cell.incorrect input { color: #721c24; background-color: #f8d7da; }
.cell.focused-word { background-color: #fff3cd; }
.cell.current-cell { box-shadow: inset 0 0 0 2.5px #6600FF; }

.clues-container { display: flex; flex-direction: column; gap: 20px; flex-grow: 1; min-width: 280px; }
.clues-box { padding: 18px; background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow-y: auto; }
.clues-box h2 { margin-top: 0; border-bottom: 1px solid #e5e7eb; padding-bottom: 10px; margin-bottom: 12px; color: #6600FF; }
.clues-box ul { list-style-type: none; margin:0; padding:0; }
.clues-box li { margin-bottom: 8px; cursor: pointer; padding: 8px 10px; border-radius: 4px; transition: 0.15s; }
.clues-box li:hover { background-color: #e9ecef; }
.clues-box li.active-clue { font-weight: 600; color: #4a00cc; background-color: #ede5ff; }

.controls { margin-top: 20px; display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; }
.controls button { padding: 10px 18px; font-size: 0.9em; cursor: pointer; border: 1px solid #ced4da; border-radius: 6px; background: #fff; color: #495057; }
.controls button:hover { background: #f8f9fa; }

#feedback { margin-top: 18px; font-weight: 500; min-height: 1.3em; text-align: center; color: #155724; }
#feedback.error { color: #721c24; }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const crosswordData = @json($crosswordData);
    const EMPTY_CELL = "#";

    const gridElement = document.getElementById('crossword-grid');
    const horizontalCluesUl = document.getElementById('horizontal-clues');
    const verticalCluesUl = document.getElementById('vertical-clues');
    const feedbackElement = document.getElementById('feedback');

    let currentFocusedWord = null;
    let currentCellInput = null;

    initializeCrossword();

    function initializeCrossword() {
        setupGrid();
        populateClues();
        addEventListeners();
    }

    function setupGrid() {
        gridElement.innerHTML = '';
        gridElement.style.gridTemplateColumns = `repeat(${crosswordData.cols}, 1fr)`;
        gridElement.style.gridTemplateRows = `repeat(${crosswordData.rows}, 1fr)`;

        for (let r = 0; r < crosswordData.rows; r++) {
            for (let c = 0; c < crosswordData.cols; c++) {
                const cellDiv = document.createElement('div');
                cellDiv.classList.add('cell');
                cellDiv.dataset.r = r;
                cellDiv.dataset.c = c;

                if (crosswordData.gridState[r][c] === EMPTY_CELL) {
                    cellDiv.classList.add('empty');
                } else {
                    const input = document.createElement('input');
                    input.type = 'text';
                    input.maxLength = 1;
                    input.dataset.r = r;
                    input.dataset.c = c;
                    input.setAttribute('aria-label', `Celda ${r + 1},${c + 1}`);
                    cellDiv.appendChild(input);

                    const startNumInfo = crosswordData.startCellNumbers.find(sn => sn.r === r && sn.c === c);
                    if (startNumInfo) {
                        const span = document.createElement('span');
                        span.classList.add('clue-number');
                        span.textContent = startNumInfo.number;
                        cellDiv.appendChild(span);
                    }
                }

                gridElement.appendChild(cellDiv);
            }
        }
    }

    function populateClues() {
        horizontalCluesUl.innerHTML = '';
        verticalCluesUl.innerHTML = '';

        const sortedWords = [...crosswordData.words].sort((a, b) => a.number - b.number);
        sortedWords.forEach(word => {
            const li = document.createElement('li');
            li.textContent = `${word.number}. ${word.clue}`;
            li.dataset.wordNumber = word.number;
            li.dataset.wordDirection = word.direction;
            li.wordData = word;
            li.addEventListener('click', () => focusOnWordByClue(li.wordData));

            if (word.direction === 'H') horizontalCluesUl.appendChild(li);
            else verticalCluesUl.appendChild(li);
        });
    }

    function addEventListeners() {
        gridElement.addEventListener('input', handleInput);
        gridElement.addEventListener('keydown', handleKeyDown);
        gridElement.addEventListener('focusin', handleFocusInCell);

        document.getElementById('check-puzzle').addEventListener('click', checkEntirePuzzle);
        document.getElementById('reveal-all').addEventListener('click', revealEntirePuzzle);
        document.getElementById('clear-all').addEventListener('click', clearAllInputs);
        document.getElementById('reveal-word').addEventListener('click', revealCurrentWord);
    }

        function getWordByCell(r, c) {
        return crosswordData.words.find(word => {
            if (word.direction === 'H') {
                return r === word.r && c >= word.c && c < word.c + word.word.length;
            } else {
                return c === word.c && r >= word.r && r < word.r + word.word.length;
            }
        });
    }

function handleInput(e) {
    if (e.target.tagName !== 'INPUT') return;

    const r = parseInt(e.target.dataset.r);
    const c = parseInt(e.target.dataset.c);

    const word = getWordByCell(r, c);
    if (!word) {
        console.log("No se encontró la palabra para estas coordenadas.");
        return;
    }

    // Convertir letra a mayúscula
    e.target.value = e.target.value.toUpperCase();
    crosswordData.gridState[r][c] = e.target.value;

    // Función para obtener la siguiente celda en la palabra
    function getNextCell(r, c, word) {
        if (word.direction === 'H') {
            for (let i = 1; i < word.word.length; i++) {
                const nextC = word.c + i;
                if (nextC > c) {
                    const nextInput = document.querySelector(`.cell[data-r="${r}"][data-c="${nextC}"] input`);
                    if (nextInput) return nextInput;
                }
            }
        } else { // Vertical
            for (let i = 1; i < word.word.length; i++) {
                const nextR = word.r + i;
                if (nextR > r) {
                    const nextInput = document.querySelector(`.cell[data-r="${nextR}"][data-c="${c}"] input`);
                    if (nextInput) return nextInput;
                }
            }
        }
        return null;
    }

    // Obtener la siguiente celda y mover el foco
    const nextCell = getNextCell(r, c, word);
    if (nextCell) {
        console.log(`Foco movido a la celda siguiente.`);
        nextCell.focus();
    } else {
        console.log("No se encontró celda vacía para mover el foco.");
    }
}




    // Función para obtener la siguiente celda vacía en la palabra

function getNextCell(r, c, word) {
    if (word.direction === 'H') {
        for (let i = 1; i < word.word.length; i++) {
            const nextC = word.c + i;
            if (nextC > c) {
                const nextInput = document.querySelector(`.cell[data-r="${r}"][data-c="${nextC}"] input`);
                if (nextInput) return nextInput;
            }
        }
    } else {
        for (let i = 1; i < word.word.length; i++) {
            const nextR = word.r + i;
            if (nextR > r) {
                const nextInput = document.querySelector(`.cell[data-r="${nextR}"][data-c="${c}"] input`);
                if (nextInput) return nextInput;
            }
        }
    }
    return null;
}


function handleKeyDown(e) {
    if (!currentFocusedWord || e.target.tagName !== 'INPUT') return;

    const r = parseInt(e.target.dataset.r);
    const c = parseInt(e.target.dataset.c);
    const word = currentFocusedWord;
    const cellInput = e.target;

    const key = e.key.toUpperCase();

    // --- BACKSPACE ---
    if (e.key === 'Backspace') {
        e.preventDefault(); // Evitar el borrado automático del navegador

        // Si la celda actual tiene una letra, solo la borramos
        if (cellInput.value !== '') {
            cellInput.value = '';
            crosswordData.gridState[r][c] = '';
            return; // NO mover el foco todavía
        }

        // Si ya estaba vacía, mover a la celda anterior
        const prevCell = getPrevCell(r, c, word);
        if (prevCell) prevCell.focus();
        return;
    }

    // --- LETRAS ---
    if (/^[A-ZÑ]$/.test(key)) {
        e.preventDefault(); // evitar doble escritura

        cellInput.value = key;
        crosswordData.gridState[r][c] = key;

        const nextCell = getNextCell(r, c, word);
        if (nextCell) nextCell.focus();
        return;
    }

    // --- IGNORAR otras teclas ---
    if (['Tab', 'Shift', 'Alt', 'Control', 'Meta'].includes(e.key)) return;
}

// --- Función auxiliar: obtener celda anterior ---
function getPrevCell(r, c, word) {
    if (!word) return null;

    if (word.direction === 'H') {
        if (c > word.c) {
            const prevInput = document.querySelector(`.cell[data-r="${r}"][data-c="${c - 1}"] input`);
            return prevInput || null;
        }
    } else {
        if (r > word.r) {
            const prevInput = document.querySelector(`.cell[data-r="${r - 1}"][data-c="${c}"] input`);
            return prevInput || null;
        }
    }
    return null;
}

function handleFocusInCell(e) {
    if (e.target.tagName === 'INPUT') {
        currentCellInput = e.target;

        // Determinar la palabra correspondiente a la celda
        const r = parseInt(e.target.dataset.r);
        const c = parseInt(e.target.dataset.c);
        const word = getWordByCell(r, c);
        currentFocusedWord = word;

        // Opcional: resaltar la palabra
        highlightWord(word);
    }
}


    function focusOnWordByClue(word) {
        currentFocusedWord = word;
        highlightWord(word);
    }

    function highlightWord(word) {
        document.querySelectorAll('.cell').forEach(c => c.classList.remove('focused-word'));
        for (let i = 0; i < word.word.length; i++) {
            const r = word.r + (word.direction === 'V' ? i : 0);
            const c = word.c + (word.direction === 'H' ? i : 0);
            const cell = document.querySelector(`.cell[data-r="${r}"][data-c="${c}"]`);
            if (cell) cell.classList.add('focused-word');
        }
    }

    function moveToNextCell(r, c, direction) {
        let nextR = r;
        let nextC = c;
        if (direction === 'H') nextC++;
        else nextR++;

        const nextCell = document.querySelector(`.cell[data-r="${nextR}"][data-c="${nextC}"] input`);
        if (nextCell) nextCell.focus();
    }

function checkEntirePuzzle() {
    let allCorrect = true;
    let allFilled = true;
    let totalWords = 0;
    let correctWords = 0;

    crosswordData.words.forEach(word => {
        totalWords++;
        let wordCorrect = true;
        for (let i = 0; i < word.word.length; i++) {
            const r = word.r + (word.direction === 'V' ? i : 0);
            const c = word.c + (word.direction === 'H' ? i : 0);
            const cellInput = document.querySelector(`.cell[data-r="${r}"][data-c="${c}"] input`);
            if (!cellInput) continue;

            if (cellInput.value === '') {
                allFilled = false;
                wordCorrect = false;
                cellInput.parentElement.classList.remove('correct', 'incorrect');
            } else if (cellInput.value.toUpperCase() === word.word[i].toUpperCase()) {
                cellInput.parentElement.classList.add('correct');
                cellInput.parentElement.classList.remove('incorrect');
            } else {
                cellInput.parentElement.classList.add('incorrect');
                cellInput.parentElement.classList.remove('correct');
                allCorrect = false;
                wordCorrect = false;
            }
        }
        if (wordCorrect) correctWords++;
    });

    const pointsPerWord = 10;
    const totalPoints = totalWords * pointsPerWord;
    const earnedPoints = correctWords * pointsPerWord;

    if (!allFilled) {
        feedbackElement.textContent = "Falta por completar el crucigrama.";
        feedbackElement.classList.add('error');
    } else if (allCorrect) {
        feedbackElement.textContent = "¡Todas las palabras son correctas!";
        feedbackElement.classList.remove('error');
    } else {
        feedbackElement.textContent = "Hay errores en el crucigrama.";
        feedbackElement.classList.add('error');
    }

    showCrosswordModal(`✅ Palabras correctas: ${correctWords} / ${totalWords}<br>Puntaje: ${earnedPoints} / ${totalPoints}`);
}


    function revealEntirePuzzle() {
        crosswordData.words.forEach(word => {
            for (let i = 0; i < word.word.length; i++) {
                const r = word.r + (word.direction === 'V' ? i : 0);
                const c = word.c + (word.direction === 'H' ? i : 0);
                const cellInput = document.querySelector(`.cell[data-r="${r}"][data-c="${c}"] input`);
                if (cellInput) cellInput.value = word.word[i].toUpperCase();
                if (cellInput) cellInput.parentElement.classList.add('correct');
            }
        });
        feedbackElement.textContent = "Crucigrama completo revelado.";
        feedbackElement.classList.remove('error');
    }

    function revealCurrentWord() {
        if (!currentFocusedWord) {
            feedbackElement.textContent = "Selecciona primero una palabra haciendo clic en la pista.";
            feedbackElement.classList.add('error');
            return;
        }
        const word = currentFocusedWord;
        for (let i = 0; i < word.word.length; i++) {
            const r = word.r + (word.direction === 'V' ? i : 0);
            const c = word.c + (word.direction === 'H' ? i : 0);
            const cellInput = document.querySelector(`.cell[data-r="${r}"][data-c="${c}"] input`);
            if (cellInput) cellInput.value = word.word[i].toUpperCase();
            if (cellInput) cellInput.parentElement.classList.add('correct');
        }
    }

    function clearAllInputs() {
        document.querySelectorAll('.cell input').forEach(input => input.value = '');
        document.querySelectorAll('.cell').forEach(cell => cell.classList.remove('correct', 'incorrect'));
        feedbackElement.textContent = '';
        feedbackElement.classList.remove('error');
    }

    function showCrosswordModal(htmlContent) {
        const overlay = document.createElement('div');
        overlay.style.position = 'fixed';
        overlay.style.top = '0';
        overlay.style.left = '0';
        overlay.style.width = '100%';
        overlay.style.height = '100%';
        overlay.style.background = 'rgba(0,0,0,0.5)';
        overlay.style.display = 'flex';
        overlay.style.alignItems = 'center';
        overlay.style.justifyContent = 'center';
        overlay.style.zIndex = '9999';

        const modal = document.createElement('div');
        modal.style.background = '#fff';
        modal.style.padding = '2rem';
        modal.style.borderRadius = '10px';
        modal.style.boxShadow = '0 5px 15px rgba(0,0,0,0.3)';
        modal.style.maxWidth = '400px';
        modal.style.textAlign = 'center';
        modal.innerHTML = htmlContent;

        const btnClose = document.createElement('button');
        btnClose.textContent = 'Cerrar';
        btnClose.style.marginTop = '1rem';
        btnClose.style.padding = '0.5rem 1rem';
        btnClose.style.background = '#10b981';
        btnClose.style.color = '#fff';
        btnClose.style.border = 'none';
        btnClose.style.borderRadius = '5px';
        btnClose.style.cursor = 'pointer';
        btnClose.addEventListener('click', () => overlay.remove());

        modal.appendChild(btnClose);
        overlay.appendChild(modal);
        document.body.appendChild(overlay);
    }
});

</script>
