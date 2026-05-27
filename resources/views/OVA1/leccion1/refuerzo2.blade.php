<div class="game-container">
 valeria
  <h1>Sopa de Letras</h1>
    <div id="word-search-grid" class="word-search-grid"></div>
    <div class="words-to-find">
        <h2>Palabras a Encontrar:</h2>
        <ul id="words-list"></ul>
    </div>
    <button id="reset-button">Reiniciar Juego</button>
</div> 

<style>
body {
    font-family: 'Arial', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background-color: #f0f0f0;
    margin: 0;
    overflow: hidden;
}

.game-container {
    background-color: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
}

h1 {
    color: #333;
    margin-bottom: 20px;
}

.word-search-grid {
    display: grid;
    /* Las columnas y filas se definirán con JavaScript */
    border: 1px solid #ccc;
    margin-bottom: 20px;
}

.grid-cell {
    width: 35px; /* Tamaño de cada celda */
    height: 35px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 1.2em;
    font-weight: bold;
    border: 1px solid #eee;
    cursor: pointer;
    user-select: none; /* Evitar que el texto se seleccione al arrastrar */
    background-color: #f9f9f9;
    transition: background-color 0.2s ease;
}

.grid-cell.selected {
    background-color: #a7d9f7; /* Color cuando la celda está seleccionada */
}

.grid-cell.found {
    background-color: #a8df8c; /* Color cuando la celda forma parte de una palabra encontrada */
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

#reset-button {
    background-color: #2196f3;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1em;
    margin-top: 15px;
    transition: background-color 0.3s ease;
}

#reset-button:hover {
    background-color: #1976d2;
}

</style>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const wordSearchGrid = document.getElementById('word-search-grid');
    const wordsListElement = document.getElementById('words-list');
    const resetButton = document.getElementById('reset-button');

    const gridSize = 10; // Tamaño del tablero (10x10)
    const availableLetters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    let grid = [];
    let words = ['HTML', 'CSS', 'JAVASCRIPT', 'CODIGO', 'WEB', 'PROGRAMAR', 'DESARROLLO', 'FRONTEND']; // Palabras a buscar
    let foundWords = new Set(); // Para llevar el registro de las palabras encontradas
    let selectedCells = []; // Para almacenar las celdas seleccionadas por el usuario
    let isSelecting = false; // Bandera para controlar el arrastre del mouse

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
            const maxAttempts = 100; // Evitar bucles infinitos

            while (!placed && attempts < maxAttempts) {
                const direction = Math.floor(Math.random() * 4); // 0: horizontal, 1: vertical, 2: diagonal (abajo-derecha), 3: diagonal (abajo-izquierda)
                const row = Math.floor(Math.random() * gridSize);
                const col = Math.floor(Math.random() * gridSize);

                if (tryPlaceWord(word, row, col, direction)) {
                    placed = true;
                }
                attempts++;
            }
            if (!placed) {
                console.warn(`No se pudo colocar la palabra: ${word}`);
            }
        });
    }

    function tryPlaceWord(word, startRow, startCol, direction) {
        const len = word.length;
        let cellsToFill = [];

        for (let i = 0; i < len; i++) {
            let r = startRow;
            let c = startCol;

            switch (direction) {
                case 0: // Horizontal
                    c += i;
                    break;
                case 1: // Vertical
                    r += i;
                    break;
                case 2: // Diagonal (abajo-derecha)
                    r += i;
                    c += i;
                    break;
                case 3: // Diagonal (abajo-izquierda)
                    r += i;
                    c -= i;
                    break;
            }

            if (r < 0 || r >= gridSize || c < 0 || c >= gridSize) {
                return false; // Fuera de los límites
            }

            // Comprobar si la celda está vacía o contiene la misma letra
            if (grid[r][c] !== '' && grid[r][c] !== word[i]) {
                return false; // Conflicto
            }
            cellsToFill.push({ r, c, letter: word[i] });
        }

        // Si no hay conflictos, colocar la palabra
        cellsToFill.forEach(cell => {
            grid[cell.r][cell.c] = cell.letter;
        });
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
            listItem.id = `word-${word}`; // Añadir un ID para fácil acceso
            listItem.textContent = word;
            wordsListElement.appendChild(listItem);
        });
    }

    function startSelection(event) {
        if (event.button !== 0) return; // Solo clic izquierdo
        isSelecting = true;
        selectedCells = [];
        clearSelectionStyles(); // Limpiar selecciones anteriores

        const cell = event.target;
        cell.classList.add('selected');
        selectedCells.push({
            row: parseInt(cell.dataset.row),
            col: parseInt(cell.dataset.col),
            element: cell
        });
    }

    function duringSelection(event) {
        if (!isSelecting) return;
        const cell = event.target;
        const currentRow = parseInt(cell.dataset.row);
        const currentCol = parseInt(cell.dataset.col);

        // Prevenir añadir la misma celda múltiples veces si el mouse se detiene
        if (selectedCells.length > 0) {
            const lastCell = selectedCells[selectedCells.length - 1];
            if (lastCell.row === currentRow && lastCell.col === currentCol) {
                return;
            }
        }

        // Validar si la nueva celda es adyacente a la última celda seleccionada (horizontal, vertical o diagonal)
        if (selectedCells.length > 0) {
            const lastCell = selectedCells[selectedCells.length - 1];
            const dr = Math.abs(currentRow - lastCell.row);
            const dc = Math.abs(currentCol - lastCell.col);

            if ((dr <= 1 && dc <= 1) && !(dr === 0 && dc === 0)) { // Adyacente (incluyendo diagonales), pero no la misma celda
                cell.classList.add('selected');
                selectedCells.push({
                    row: currentRow,
                    col: currentCol,
                    element: cell
                });
            } else {
                // Si la nueva celda no es adyacente, puedes optar por:
                // 1. Terminar la selección (como se hace en algunos juegos).
                // 2. Ignorar esta celda y solo añadir las adyacentes.
                // Para este ejemplo, simplemente no la añadimos.
            }
        }
    }

    function endSelection() {
        if (!isSelecting) return;
        isSelecting = false;

        const selectedWord = selectedCells.map(cell => cell.element.textContent).join('');

        if (words.includes(selectedWord) && !foundWords.has(selectedWord)) {
            markWordAsFound(selectedWord);
            selectedCells.forEach(cell => cell.element.classList.add('found'));
            foundWords.add(selectedWord);
        } else if (words.includes(selectedWord.split('').reverse().join('')) && !foundWords.has(selectedWord.split('').reverse().join(''))) {
            // Verificar si la palabra está al revés
            const reversedWord = selectedWord.split('').reverse().join('');
            markWordAsFound(reversedWord);
            selectedCells.forEach(cell => cell.element.classList.add('found'));
            foundWords.add(reversedWord);
        } else {
            clearSelectionStyles();
        }

        selectedCells = []; // Limpiar las celdas seleccionadas para la próxima jugada
    }

    function clearSelectionStyles() {
        document.querySelectorAll('.grid-cell.selected').forEach(cell => {
            cell.classList.remove('selected');
        });
    }

    function markWordAsFound(word) {
        const listItem = document.getElementById(`word-${word}`);
        if (listItem) {
            listItem.classList.add('found');
        }
    }

    // Event listeners para el fin de la selección si el mouse se suelta fuera de una celda
    document.addEventListener('mouseup', endSelection);

    resetButton.addEventListener('click', initializeGame);

    // Iniciar el juego al cargar la página
    initializeGame();
});
</script>
