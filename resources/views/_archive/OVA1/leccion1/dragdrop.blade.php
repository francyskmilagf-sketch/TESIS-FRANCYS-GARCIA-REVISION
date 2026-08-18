<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Actividad de Refuerzo - Drag & Drop LAN/WAN</title>
  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      background-color: #f3f4f6;
      margin: 0;
      padding: 2rem;
      text-align: center;
    }

    h1 { margin-bottom: 1rem; color: #1f2937; }
    h2 { margin-bottom: 2rem; color: #374151; }

    .draggable-items {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 1rem;
      margin-bottom: 2rem;
    }

    .draggable {
      width: 150px;
      height: 170px;
      border-radius: 10px;
      overflow: hidden;
      border: 3px solid #ccc;
      cursor: grab;
      transition: transform 0.2s, border 0.2s;
      background-color: #fff;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding-bottom: 0.5rem;
      flex-shrink: 0;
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
</head>
<body>
  <h1>Actividad de Refuerzo: "Conecta la Red"</h1>
  <h2>Arrastra cada escenario a la columna correcta (LAN o MAN).</h2>

  @php
      // Obtener tarjetas de la actividad correctamente
      $tarjetas = [];
      if (!empty($actividad->contenido)) {
          $contenido = is_string($actividad->contenido) ? json_decode($actividad->contenido, true) : $actividad->contenido;
          if (isset($contenido['tarjetas']) && is_array($contenido['tarjetas'])) {
              $tarjetas = $contenido['tarjetas'];
          }
}
  @endphp

  <div class="draggable-items" id="draggable-container">
      @if(count($tarjetas) > 0)
          @foreach($tarjetas as $index => $t)
              <div class="draggable" draggable="true" data-type="{{ $t['zona'] ?? '' }}" id="item{{ $index + 1 }}">
                  @if(!empty($t['imagen']))
                      <img src="{{ $t['imagen'] }}" alt="{{ $t['texto'] ?? '' }}">
                  @endif
                  <p>{{ $t['texto'] ?? '' }}</p>
              </div>
          @endforeach
      @else
          <x-empty-state icon="inbox" title="No hay tarjetas configuradas para esta actividad" />
      @endif
  </div>

  <div class="zones">
    <div class="drop-zone" id="lan-zone" data-zone="LAN">
      <h2>LAN 🖧</h2>
    </div>

    <div class="drop-zone" id="wan-zone" data-zone="MAN">
      <h2>MAN 🌐</h2>
    </div>
  </div>

  <button id="btn-finish">Finalizar</button>

  <script>
    const draggables = document.querySelectorAll('.draggable');
    const dropZones = document.querySelectorAll('.drop-zone');
    const finishBtn = document.getElementById('btn-finish');

    draggables.forEach(item => item.addEventListener('dragstart', dragStart));
    draggables.forEach(item => item.addEventListener('dragend', dragEnd));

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
        const correctZone = zone.dataset.zone;

        if (!dragged) return;

        zone.appendChild(dragged);
        dragged.style.opacity = '1';
        dragged.classList.remove('correct','incorrect');

        if(type === correctZone) dragged.classList.add('correct');
        else dragged.classList.add('incorrect');

        dragged.setAttribute('draggable','false');
        dragged.style.cursor = 'default';
        const clone = dragged.cloneNode(true);
        dragged.replaceWith(clone);
      });
    });

    finishBtn.addEventListener('click', () => {
      const remaining = document.querySelectorAll('.draggable-items .draggable').length;
      if (remaining === 0) {
        alert('✅ ¡Actividad finalizada! Todas las tarjetas han sido colocadas.');
      } else {
        alert('⚠️ Aún faltan tarjetas por colocar.');
      }
    });
  </script>
</body>
</html>
