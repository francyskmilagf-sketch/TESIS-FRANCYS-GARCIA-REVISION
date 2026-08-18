<div class="game-container">
    <h1>Juego de Memoria: {{ $actividad->titulo }}</h1>
    <p>{{ $actividad->instrucciones }}</p>

    <div id="game-board" class="game-board"
         style="grid-template-columns: repeat({{ $actividad->memoria->columnas ?? 2 }}, 100px);
                grid-template-rows: repeat({{ $actividad->memoria->filas ?? 2 }}, 100px);">
    </div>

    <div style="margin-top:15px; display:flex; gap:10px; justify-content:center;">
        <button id="reset-button">Reiniciar Juego</button>
        <button id="check-memory">Comprobar</button>
    </div>

    <p>Intentos: <span id="attempts">0</span></p>
    <p>Pares Encontrados: <span id="matched-pairs">0</span></p>
</div>

<style>
.game-container {
    display: flex;
    flex-direction: column;
    align-items: center; /* centra horizontalmente */
    justify-content: flex-start;
    background-color: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    text-align: center;
}

h1 { margin-bottom: 10px; color: #111827; }
p { margin-bottom: 15px; color: #374151; }

#game-board {
    display: grid;
    gap: 10px;
    perspective: 1000px;
    justify-content: center; /* centra las cartas dentro del grid */
}

.card {
    width: 100px; height: 100px;
    background-color: #ccc;
    border-radius: 8px;
    cursor: pointer;
    position: relative;
    transform-style: preserve-3d;
    transition: transform 0.6s;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card.flipped { transform: rotateY(180deg); }

.card-inner { width: 100%; height: 100%; position: absolute; transform-style: preserve-3d; }

.card-front, .card-back {
    width: 100%; height: 100%;
    position: absolute; backface-visibility: hidden;
    display: flex; justify-content: center; align-items: center;
    font-size: 2em; border-radius: 8px;
}

.card-front { background-color: #6600FF; color: #fff; }
.card-back { background-color: #10b981; color: #fff; transform: rotateY(180deg); }
.card.matched .card-front, .card.matched .card-back { background-color: #6b7280; }

#reset-button {
    background-color: #6600FF;
    color: white;
    padding: 10px 20px;
    border: none; border-radius: 5px;
    cursor: pointer; font-size: 1em; margin-top: 15px;
    transition: background-color 0.3s ease;
}
#reset-button:hover { background-color: #4a00cc; }

#check-memory {
    background-color: #6600FF;
    color: white;
    padding: 10px 20px;
    border: none; border-radius: 5px;
    cursor: pointer; font-size: 1em; margin-top: 15px;
    transition: background-color 0.3s ease;
}
#check-memory:hover { background-color: #4a00cc; }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const gameBoard = document.getElementById('game-board');
    const resetButton = document.getElementById('reset-button');
    const checkButton = document.getElementById('check-memory');
    const attemptsSpan = document.getElementById('attempts');
    const matchedPairsSpan = document.getElementById('matched-pairs');

    let cardValues = [
        @foreach($actividad->memoria->cartas as $carta)
            @php
                $cards = [];
                if ($carta->contenido && $carta->contenido_2) {
                    $cards[] = ['id' => $carta->id, 'content' => $carta->contenido, 'pairId' => $carta->pair_id];
                    $cards[] = ['id' => $carta->id.'_2', 'content' => $carta->contenido_2, 'pairId' => $carta->pair_id];
                } elseif ($carta->contenido) {
                    $cards[] = ['id' => $carta->id, 'content' => $carta->contenido, 'pairId' => $carta->pair_id];
                    $cards[] = ['id' => $carta->id.'_2', 'content' => $carta->contenido, 'pairId' => $carta->pair_id];
                } elseif ($carta->contenido_2) {
                    $cards[] = ['id' => $carta->id, 'content' => $carta->contenido_2, 'pairId' => $carta->pair_id];
                    $cards[] = ['id' => $carta->id.'_2', 'content' => $carta->contenido_2, 'pairId' => $carta->pair_id];
                }
            @endphp
            @foreach($cards as $c)
                {id: '{{ $c['id'] }}', content: @json($c['content']), pairId: {{ $c['pairId'] }}},
            @endforeach
        @endforeach
    ];

    let cards = [];
    let flippedCards = [];
    let matchedPairs = 0;
    let attempts = 0;
    let lockBoard = false;

    function initializeGame() {
        cards = [...cardValues];
        shuffleCards(cards);
        gameBoard.innerHTML = '';
        flippedCards = [];
        matchedPairs = 0;
        attempts = 0;
        updateStats();
        lockBoard = false;

        cards.forEach((cardData, index) => {
            const cardElement = document.createElement('div');
            cardElement.classList.add('card');
            cardElement.dataset.pairId = cardData.pairId;
            cardElement.dataset.index = index;

            const cardInner = document.createElement('div');
            cardInner.classList.add('card-inner');

            const cardFront = document.createElement('div');
            cardFront.classList.add('card-front');

            const cardBack = document.createElement('div');
            cardBack.classList.add('card-back');

            // Mostrar imagen si es ruta de imagen
            if (typeof cardData.content === 'string' && cardData.content.match(/\.(jpeg|jpg|gif|png)$/i)) {
                const img = document.createElement('img');
                img.src = `/storage/${cardData.content}`;
                img.alt = "Carta";
                img.style.width = "100%";
                img.style.height = "100%";
                img.style.objectFit = "cover";
                cardBack.appendChild(img);
            } else {
    const text = document.createElement('div');
    text.textContent = cardData.content;
    text.style.wordWrap = 'break-word';
    text.style.textAlign = 'center';
    text.style.padding = '5px';
    text.style.lineHeight = '1.1em';
    text.style.display = 'flex';
    text.style.justifyContent = 'center';
    text.style.alignItems = 'center';
    text.style.height = '100%';
    text.style.width = '100%';
    text.style.overflow = 'hidden';
    text.style.fontSize = '20px'; // punto de partida

    cardBack.appendChild(text);

    // 🔥 Autoajustar tamaño si se desborda
    requestAnimationFrame(() => {
        let fontSize = 20;
        while (text.scrollHeight > text.clientHeight || text.scrollWidth > text.clientWidth) {
            fontSize -= 1;
            text.style.fontSize = fontSize + 'px';
            if (fontSize <= 8) break; // límite mínimo para legibilidad
        }
    });
}

            cardInner.appendChild(cardFront);
            cardInner.appendChild(cardBack);
            cardElement.appendChild(cardInner);

            cardElement.addEventListener('click', flipCard);
            gameBoard.appendChild(cardElement);
        });
    }

    function shuffleCards(array) {
        for (let i = array.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [array[i], array[j]] = [array[j], array[i]];
        }
    }

    function flipCard() {
        if (lockBoard) return;
        if (this === flippedCards[0]) return;

        this.classList.add('flipped');
        flippedCards.push(this);

        if (flippedCards.length === 2) {
            attempts++;
            updateStats();
            lockBoard = true;
            checkForMatch();
        }
    }

    function checkForMatch() {
        const [card1, card2] = flippedCards;
        const isMatch = card1.dataset.pairId === card2.dataset.pairId;

        if (isMatch) {
            disableCards();
            matchedPairs++;
            updateStats();
        } else {
            unflipCards();
        }
    }

    function disableCards() {
        flippedCards[0].removeEventListener('click', flipCard);
        flippedCards[1].removeEventListener('click', flipCard);
        flippedCards[0].classList.add('matched');
        flippedCards[1].classList.add('matched');
        resetFlippedCards();
    }

    function unflipCards() {
        setTimeout(() => {
            flippedCards[0].classList.remove('flipped');
            flippedCards[1].classList.remove('flipped');
            resetFlippedCards();
        }, 1000);
    }

    function resetFlippedCards() {
        flippedCards = [];
        lockBoard = false;
    }

    function updateStats() {
        attemptsSpan.textContent = attempts;
        matchedPairsSpan.textContent = matchedPairs;
    }

    resetButton.addEventListener('click', initializeGame);

    initializeGame();

    checkButton.addEventListener('click', () => {
        const totalPairs = cardValues.length / 2;
        const pointsPerPair = 10;
        const earnedPoints = matchedPairs * pointsPerPair;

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
        modal.innerHTML = `✅ Pares encontrados: ${matchedPairs} / ${totalPairs}<br>Intentos: ${attempts}<br>Puntaje: ${earnedPoints} / ${totalPairs * pointsPerPair}`;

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
    });
});
</script>
