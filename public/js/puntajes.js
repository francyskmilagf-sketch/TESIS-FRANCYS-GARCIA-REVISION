//AUTOEVALUACION




// DRAG ANDY DROP FUNCTIONALITY

// public/js/puntajes.js

// public/js/puntajes.js
console.log('puntajes.js cargado');

function initDragDrop() {
    console.log('initDragDrop ejecutado');

    const draggables = document.querySelectorAll('.draggable');
    const dropZones = document.querySelectorAll('.drop-zone');
    const finishBtn = document.getElementById('btn-finish');

    if (!draggables.length || !dropZones.length || !finishBtn) return;

    // Funciones de drag
    draggables.forEach(item => {
        item.addEventListener('dragstart', dragStart);
        item.addEventListener('dragend', dragEnd);
    });

    function dragStart(e) {
        e.dataTransfer.setData('type', this.dataset.type);
        e.dataTransfer.setData('id', this.id);
        setTimeout(() => this.style.opacity = '0.3', 0);
    }

    function dragEnd() {
        this.style.opacity = '1';
    }

    dropZones.forEach(zone => {
        zone.addEventListener('dragover', e => {
            e.preventDefault();
            zone.classList.add('dragover');
        });

        zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));

        zone.addEventListener('drop', e => {
            e.preventDefault();
            zone.classList.remove('dragover');

            const type = e.dataTransfer.getData('type');
            const draggableId = e.dataTransfer.getData('id');
            const dragged = document.getElementById(draggableId);
            if (!dragged) return;

            const correctZone = zone.dataset.zone;
            zone.appendChild(dragged);
            dragged.style.opacity = '1';
            dragged.classList.remove('correct','incorrect');

            if(type === correctZone) dragged.classList.add('correct');
            else dragged.classList.add('incorrect');

            dragged.setAttribute('draggable','false');
            dragged.style.cursor = 'default';
        });
    });

    // Botón finalizar con modal
    finishBtn.addEventListener('click', () => {
        const pointsPerCard = 10;
        const total = draggables.length * pointsPerCard;
        const corrects = document.querySelectorAll('.draggable.correct').length * pointsPerCard;

        showModal(`✅ ¡Actividad finalizada!<br>Puntaje: ${corrects} / ${total}`);
    });

    // Función para crear y mostrar el modal
    function showModal(htmlContent) {
        // Crear overlay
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

        // Crear modal
        const modal = document.createElement('div');
        modal.id = 'custom-modal';
        modal.style.background = '#fff';
        modal.style.padding = '2rem';
        modal.style.borderRadius = '10px';
        modal.style.boxShadow = '0 5px 15px rgba(0,0,0,0.3)';
        modal.style.maxWidth = '400px';
        modal.style.textAlign = 'center';
        modal.innerHTML = htmlContent;

        // Botón cerrar
        const btnClose = document.createElement('button');
        btnClose.textContent = 'Cerrar';
        btnClose.style.marginTop = '1rem';
        btnClose.style.padding = '0.5rem 1rem';
        btnClose.style.background = '#10b981';
        btnClose.style.color = '#fff';
        btnClose.style.border = 'none';
        btnClose.style.borderRadius = '5px';
        btnClose.style.cursor = 'pointer';
        btnClose.addEventListener('click', () => {
            overlay.remove();
        });

        modal.appendChild(btnClose);
        overlay.appendChild(modal);
        document.body.appendChild(overlay);
    }
}

// Hacerlo global
window.initDragDrop = initDragDrop;

// Ejecutar automáticamente
document.addEventListener('DOMContentLoaded', () => {
    initDragDrop();
});


// --- PUNTAJE CRUCIGRAMA ---
function initCrosswordScore() {
    const checkBtn = document.getElementById('check-puzzle');
    if (!checkBtn) return;

    checkBtn.addEventListener('click', () => {
        const crosswordData = window.crosswordData;
        if (!crosswordData) return;

        const words = crosswordData.words;
        const pointsPerWord = 10;
        let allFilled = true;
        let allCorrect = true;

        words.forEach(word => {
            for (let i = 0; i < word.word.length; i++) {
                const r = word.r + (word.direction === 'V' ? i : 0);
                const c = word.c + (word.direction === 'H' ? i : 0);
                const cell = document.querySelector(`.cell[data-r="${r}"][data-c="${c}"] input`);

                if (!cell || cell.value.trim() === '') {
                    allFilled = false;
                    allCorrect = false; // No se puede considerar correcta si hay vacías
                    break;
                }

                if (cell.value.toUpperCase() !== word.word[i].toUpperCase()) {
                    allCorrect = false;
                }
            }
        });

        if (!allFilled) {
            showCrosswordModal("⚠️ Falta por completar el crucigrama.");
            return;
        }

        const totalPoints = words.length * pointsPerWord;
        const earnedPoints = allCorrect ? totalPoints : 0;

        if (earnedPoints === 0) {
            showCrosswordModal(`❌ Hay errores en el crucigrama.<br>Puntaje: 0 / ${totalPoints}`);
        } else {
            showCrosswordModal(`✅ ¡Crucigrama completado!<br>Puntaje: ${earnedPoints} / ${totalPoints}`);
        }
    });

    function showCrosswordModal(htmlContent) {
        // Reutilizamos la función de modal del drag-and-drop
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
}


    function showCrosswordModal(htmlContent) {
        // Reutilizamos la función de modal del drag-and-drop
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


// Hacerlo global
window.initCrosswordScore = initCrosswordScore;


// --- PUNTAJE SOPA DE LETRAS ---
function initWordSearchScore() {
    const checkBtn = document.getElementById('check-button');
    if (!checkBtn) return;

    checkBtn.addEventListener('click', () => {
        const wordsList = document.querySelectorAll('#words-list li');
        if (!wordsList.length) return;

        let totalWords = wordsList.length;
        let foundWords = 0;

        wordsList.forEach(li => {
            if (li.classList.contains('found')) {
                foundWords++;
            }
        });

        const pointsPerWord = 10; // puedes ajustar el puntaje por palabra
        const totalPoints = totalWords * pointsPerWord;
        const earnedPoints = foundWords * pointsPerWord;

        showWordSearchModal(`✅ Palabras encontradas: ${foundWords} / ${totalWords}<br>Puntaje: ${earnedPoints} / ${totalPoints}`);
    });

    function showWordSearchModal(htmlContent) {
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
}

// Hacerlo global
window.initWordSearchScore = initWordSearchScore;



// --- MEMORIA ---
function initMemoryScore() {
    const checkBtn = document.getElementById('check-memory');
    if (!checkBtn) return;

    checkBtn.addEventListener('click', () => {
        // Tomamos los datos del juego de memoria
        const totalPairs = window.cardValues ? window.cardValues.length / 2 : 0;
        const matchedPairs = window.matchedPairs || 0;
        const pointsPerPair = 10;
        const earnedPoints = matchedPairs * pointsPerPair;

        showMemoryModal(`✅ Pares encontrados: ${matchedPairs} / ${totalPairs}<br>
                        Intentos: ${window.attempts || 0}<br>
                        Puntaje: ${earnedPoints} / ${totalPairs * pointsPerPair}`);
    });

    function showMemoryModal(htmlContent) {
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
}

// Hacerlo global
window.initMemoryScore = initMemoryScore;


// --- INICIALIZAR TODAS LAS ACTIVIDADES ---
document.addEventListener('DOMContentLoaded', () => {
    initDragDrop();
    initCrosswordScore();
    initWordSearchScore();
    initMemoryScore();
});



