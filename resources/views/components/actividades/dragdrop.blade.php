    <div class="p-6 bg-gray-100 min-h-screen dragdrop-container">

        <div class="max-w-5xl mx-auto bg-white shadow rounded p-6">
            <h1 class="text-2xl font-bold mb-2 text-gray-800">Actividad de Refuerzo: "{{ $actividad->titulo }}"</h1>
            <h2 class="text-gray-700 mb-6">{{ $actividad->instrucciones }}</h2>

            @php
                $tarjetas = $contenido ?? [];
            @endphp

            {{-- Contenedor de tarjetas --}}
        <div class="draggable-items flex flex-wrap justify-center gap-4 mb-6" id="draggable-container">
            @if(count($tarjetas) > 0)
                @foreach($tarjetas as $index => $t)
                    <div class="draggable w-36 h-44 border-3 rounded-lg overflow-hidden cursor-grab bg-white shadow flex flex-col items-center"
                        draggable="true"
                        data-type="{{ $t['zona'] ?? '' }}"
                        id="item{{ $index + 1 }}">
                        
                        @if(!empty($t['imagen']))
                            <img src="{{ asset('storage/' . $t['imagen']) }}" alt="{{ $t['texto'] ?? '' }}" class="w-full h-28 object-cover border-b">
                        @endif
                        
                        <p class="text-sm text-gray-700 mt-1">{{ $t['texto'] ?? '' }}</p>
                    </div>
                @endforeach
            @else
                <p class="text-red-500">⚠️ No hay tarjetas configuradas para esta actividad.</p>
            @endif
        </div>

            {{-- Zonas de drop --}}
            @php
                // Agrupar las zonas según los items disponibles
                $zonas = collect($tarjetas)->pluck('zona')->unique()->filter()->values();

            @endphp

            <div class="zones flex flex-wrap justify-around gap-6">
                @foreach($zonas as $zona)
                    <div class="drop-zone w-2/5 min-h-[200px] bg-white border-3 border-dashed border-gray-500 rounded-lg p-4 transition-all"
                        id="zone-{{ Str::slug($zona) }}" data-zone="{{ $zona }}">
                        <h2 class="text-gray-800 mb-4">{{ strtoupper($zona) }}</h2>
                    </div>
                @endforeach
            </div>


            <button id="btn-finish" class="mt-6 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition-colors">
                Finalizar
            </button>
        </div>
    </div>

    {{-- Estilos --}}
    <style>
    .dragdrop-container {
      font-family: 'Montserrat', sans-serif;
      background-color: #f3f4f6;
      padding: 2rem;
    }

    .dragdrop-container h1 { margin-bottom: 1rem; color: #1f2937; }
    .dragdrop-container h2 { margin-bottom: 2rem; color: #374151; }

    .draggable-items {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 1rem;
      margin-bottom: 2rem;
    }

.draggable {
    width: 150px;
    min-height: 170px; /* Mantiene tamaño mínimo */
    height: auto;       /* Se ajusta al contenido */
}

    .draggable img {
      width: 100%;
      height: 120px;
      object-fit: cover;
      border-bottom: 1px solid #ccc;
    }

    .draggable p {
        font-size: 0.8rem;
        color: #374151;
        margin: 0.5rem 0 0 0;
        text-align: center;
        word-wrap: break-word; /* Permite que la palabra larga se divida */
        overflow-wrap: break-word; /* Alternativa moderna */
        white-space: normal; /* Asegura que se pueda hacer wrap */
    }

    .draggable.correct { border: 3px solid #10b981; }
    .draggable.incorrect { border: 3px solid #ef4444; }

    .draggable:hover { transform: scale(1.05); }

    .drop-zone {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      justify-content: flex-start;
      width: 45%;
      min-height: 200px;
      background: #fff;
      border: 3px dashed #4b5563;
      border-radius: 10px;
      padding: 1rem;
      transition: 0.3s;
      margin-bottom: 2rem;
    }

    .drop-zone.dragover { background-color: #d1fae5; transform: scale(1.03); }

    .drop-zone h2 { color: #111827; margin-bottom: 1rem; }

    .zones {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
    }

    #btn-finish {
      margin-top: 2rem;
      background-color: #10b981;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      cursor: pointer;
      transition: 0.2s;
    }

    #btn-finish:hover { background-color: #059669; }
    </style>

    {{-- JS Drag & Drop --}}
    <script>
        const draggables = document.querySelectorAll('.draggable');
        const dropZones = document.querySelectorAll('.drop-zone');
        const finishBtn = document.getElementById('btn-finish');

        if (draggables.length && dropZones.length && finishBtn) {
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
                    dragged.classList.remove('correct', 'incorrect');

                    if (type === correctZone) dragged.classList.add('correct');
                    else dragged.classList.add('incorrect');

                    const clone = dragged.cloneNode(true);
                    dragged.replaceWith(clone);
                });
            });

            finishBtn.addEventListener('click', () => {
                const pointsPerCard = 10;
                const total = draggables.length * pointsPerCard;
                const corrects = document.querySelectorAll('.draggable.correct').length * pointsPerCard;
                showModal('✅ ¡Actividad finalizada!<br>Puntaje: ' + corrects + ' / ' + total);
            });
        }

        function showModal(htmlContent) {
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
    </script>
