@props(['actividad'])

@php
    // Obtener la sopa de letras y sus palabras desde la actividad
    $sopa = $actividad->sopaDeLetras;

    // Si existe la sopa, mapear las palabras
    $palabras = $sopa ? $sopa->palabras->map(fn($p) => strtoupper($p->palabra))->toArray() : [];

    // Definir tamaño del tablero
    $filas = $sopa ? $sopa->filas : 10;
    $columnas = $sopa ? $sopa->columnas : 10;

    // Pasar los datos a JS
    $sopaData = [
        'rows' => $filas,
        'cols' => $columnas,
        'words' => $palabras,
    ];
@endphp

<div class="game-container-wrapper">
  <div class="game-container">
    <h1>Sopa de Letras</h1>
    <div id="word-search-grid" class="word-search-grid"></div>
    <div class="words-to-find">
        <h2>Palabras a Encontrar:</h2>
        <ul id="words-list"></ul>
    </div>
        <div style="display:flex; gap:10px; justify-content:center;">
            <button id="reset-button" class="btn-game">Reiniciar Juego</button>
            <button id="check-button" class="btn-game">Comprobar</button>
        </div>
  </div>
</div>


<style>
/* --- mismo estilo de tu componente anterior --- */


/* --- Estilos locales, no tocan el body global --- */
.game-container-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: calc(100vh - 100px); /* deja espacio para el header */
    background-color: #f0f0f0;
    padding: 30px;
    width: 100%;
}

.game-container {
    background-color: #fff;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
    max-width: 1200px; /* 📏 límite elegante */
    min-height: 80vh; /* ✅ hace que se vea grande */
    overflow: visible;
    transform: scale(1.05); /* pequeño zoom visual */
    transition: transform 0.2s ease-in-out;
}

.game-container:hover {
    transform: scale(1.07); /* efecto sutil al pasar el mouse */
}

h1 {
    color: #333;
    margin-bottom: 20px;
}

.word-search-grid {
    display: grid;
    border: 1px solid #ccc;
    margin-bottom: 20px;
}

.grid-cell {
    width: 35px;
    height: 35px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 1.2em;
    font-weight: bold;
    border: 1px solid #eee;
    cursor: pointer;
    user-select: none;
    background-color: #f9f9f9;
    transition: background-color 0.2s ease;
}

.grid-cell.selected {
    background-color: #a7d9f7;
}

.grid-cell.found {
    background-color: #a8df8c;
    color: #333;
}

.words-to-find {
    margin-bottom: 20px;
}

.words-to-find h2 {
    color: #555;
    margin-bottom: 10px;
}

#words-list {
    list-style: none;
    padding: 0;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
}

#words-list li {
    background-color: #e0e0e0;
    padding: 8px 15px;
    border-radius: 5px;
    color: #333;
    font-weight: bold;
    transition: background-color 0.3s ease, text-decoration 0.3s ease;
}

#words-list li.found {
    background-color: #4CAF50;
    color: white;
    text-decoration: line-through;
}

.btn-game {
    background-color: #2196f3;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1em;
    margin-top: 15px;
    margin-left: 10px; /* separación entre botones */
    transition: background-color 0.3s ease;
}

.btn-game:hover {
    background-color: #1976d2;
}
</style>


<script>
window.sopaData = @json($sopaData);
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const sopa = window.sopaData;
    const gridSize = sopa.rows;
    const words = sopa.words;
    const availableLetters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

    const wordSearchGrid = document.getElementById('word-search-grid');
    const wordsListElement = document.getElementById('words-list');
    const resetButton = document.getElementById('reset-button');

    let grid = [];
    let foundWords = new Set();
    let selectedCells = [];
    let isSelecting = false;

    initializeGame();

    const checkButton = document.getElementById('check-button');

    checkButton.addEventListener('click', () => {
        let foundCount = 0;

        sopa.words.forEach(word => {
            const li = document.getElementById(`word-${word}`);
            if (li && li.classList.contains('found')) foundCount++;
        });

        const total = sopa.words.length;
        const pointsPerWord = 10;
        const earnedPoints = foundCount * pointsPerWord;

        showScoreModal(`✅ Palabras encontradas: ${foundCount} / ${total}<br>Puntaje: ${earnedPoints} / ${total * pointsPerWord}`);
    });

    function showScoreModal(htmlContent) {
        const overlay = document.createElement('div');
        overlay.id = 'custom-modal-overlay';
        overlay.style.position = 'fixed';
        overlay.style.top = 0;
        overlay.style.left = 0;
        overlay.style.width = '100%';
        overlay.style.height = '100%';
        overlay.style.background = 'rgba(0,0,0,0.5)';
        overlay.style.display = 'flex';
        overlay.style.alignItems = 'center';
        overlay.style.justifyContent = 'center';
        overlay.style.zIndex = 9999;

        const modal = document.createElement('div');
        modal.id = 'custom-modal';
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


    function initializeGame() {
        grid = Array(gridSize).fill(null).map(() => Array(gridSize).fill(''));
        foundWords.clear();
        selectedCells = [];
        isSelecting = false;
        wordSearchGrid.innerHTML = '';
        wordsListElement.innerHTML = '';

        generateGrid();
        placeWords();
        fillRemainingCells();
        renderGrid();
        renderWordsList();
    }

    function generateGrid() {
        wordSearchGrid.style.gridTemplateColumns = `repeat(${gridSize}, 1fr)`;
        wordSearchGrid.style.gridTemplateRows = `repeat(${gridSize}, 1fr)`;
    }

    function placeWords() {
        words.forEach(word => {
            let placed = false;
            let attempts = 0;
            const maxAttempts = 100;

            while (!placed && attempts < maxAttempts) {
                const direction = Math.floor(Math.random() * 3);
                const row = Math.floor(Math.random() * gridSize);
                const col = Math.floor(Math.random() * gridSize);

                if (tryPlaceWord(word, row, col, direction)) {
                    placed = true;
                }
                attempts++;
            }

            if (!placed) console.warn(`No se pudo colocar la palabra: ${word}`);
        });
    }

    function tryPlaceWord(word, startRow, startCol, direction) {
        const len = word.length;
        let cellsToFill = [];

        for (let i = 0; i < len; i++) {
            let r = startRow;
            let c = startCol;

            switch (direction) {
                case 0: c += i; break; // Horizontal
                case 1: r += i; break; // Vertical
                case 2: r += i; c += i; break; // diagonal (abajo a la derecha)
            }

            if (r < 0 || r >= gridSize || c < 0 || c >= gridSize) return false;
            if (grid[r][c] !== '' && grid[r][c] !== word[i]) return false;
            cellsToFill.push({ r, c, letter: word[i] });
        }

        cellsToFill.forEach(cell => grid[cell.r][cell.c] = cell.letter);
        return true;
    }

    function fillRemainingCells() {
        for (let r = 0; r < gridSize; r++) {
            for (let c = 0; c < gridSize; c++) {
                if (grid[r][c] === '') {
                    grid[r][c] = availableLetters.charAt(Math.floor(Math.random() * availableLetters.length));
                }
            }
        }
    }

    function renderGrid() {
        for (let r = 0; r < gridSize; r++) {
            for (let c = 0; c < gridSize; c++) {
                const cell = document.createElement('div');
                cell.classList.add('grid-cell');
                cell.dataset.row = r;
                cell.dataset.col = c;
                cell.textContent = grid[r][c];
                wordSearchGrid.appendChild(cell);

                cell.addEventListener('mousedown', startSelection);
                cell.addEventListener('mouseover', duringSelection);
                cell.addEventListener('mouseup', endSelection);
            }
        }
    }

    function renderWordsList() {
        words.forEach(word => {
            const listItem = document.createElement('li');
            listItem.id = `word-${word}`;
            listItem.textContent = word;
            wordsListElement.appendChild(listItem);
        });
    }

    // --- Lógica de selección ---
    function startSelection(event) {
        if (event.button !== 0) return;
        isSelecting = true;
        startCell = event.target;
        clearSelectionStyles();

        const cell = event.target;
        cell.classList.add('selected');
        selectedCells.push(cell);
    }

    function duringSelection(event) {
        if (!isSelecting) return;
        const cell = event.target;
        if (!selectedCells.includes(cell)) {
            cell.classList.add('selected');
            selectedCells.push(cell);
        }
    }

function endSelection(event) {
    if (!isSelecting) return;
    isSelecting = false;

    const endCell = event.target;
    const startRow = parseInt(startCell.dataset.row);
    const startCol = parseInt(startCell.dataset.col);
    const endRow = parseInt(endCell.dataset.row);
    const endCol = parseInt(endCell.dataset.col);

    // Calcular las celdas en línea recta entre inicio y fin
    const path = getCellsInLine(startRow, startCol, endRow, endCol);

    // Marcar celdas como seleccionadas
    selectedCells = path;
    selectedCells.forEach(cell => cell.classList.add('selected'));

    // Revisar si la palabra formada es correcta
    checkSelectedWord();
}

function getCellsInLine(startRow, startCol, endRow, endCol) {
    const cells = [];
    const rowStep = endRow === startRow ? 0 : (endRow > startRow ? 1 : -1);
    const colStep = endCol === startCol ? 0 : (endCol > startCol ? 1 : -1);

    let r = startRow;
    let c = startCol;

    while (true) {
        const cell = document.querySelector(`.grid-cell[data-row="${r}"][data-col="${c}"]`);
        if (cell) cells.push(cell);

        if (r === endRow && c === endCol) break;
        r += rowStep;
        c += colStep;
    }

    return cells;
}

function checkSelectedWord() {
    const selectedWord = selectedCells.map(cell => cell.textContent).join('');
    const reversed = selectedWord.split('').reverse().join('');

    if (words.includes(selectedWord)) {
        markWordAsFound(selectedWord);
        selectedCells.forEach(cell => cell.classList.add('found'));
    } else if (words.includes(reversed)) {
        markWordAsFound(reversed);
        selectedCells.forEach(cell => cell.classList.add('found'));
    } else {
        clearSelectionStyles();
    }
    selectedCells = [];
}


    function clearSelectionStyles() {
        document.querySelectorAll('.grid-cell.selected').forEach(cell => cell.classList.remove('selected'));
    }

    function markWordAsFound(word) {
        const li = document.getElementById(`word-${word}`);
        if (li) li.classList.add('found');
    }

    document.addEventListener('mouseup', endSelection);
    resetButton.addEventListener('click', initializeGame);
});
</script>
