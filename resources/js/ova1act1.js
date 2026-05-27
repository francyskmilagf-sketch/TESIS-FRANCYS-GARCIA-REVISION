document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.escenario-card').forEach(card => {
        card.addEventListener('dragstart', e => {
            e.dataTransfer.setData('tipo', card.dataset.tipo);
            e.dataTransfer.setData('card-id', card.dataset.id);
            setTimeout(() => card.classList.add('hidden'), 0);
        });
        card.addEventListener('dragend', e => {
            card.classList.remove('hidden');
        });
    });

    document.querySelectorAll('.dropzone').forEach(zone => {
        zone.addEventListener('dragover', e => e.preventDefault());
        zone.addEventListener('drop', e => {
            e.preventDefault();
            const tipo = e.dataTransfer.getData('tipo');
            const cardId = e.dataTransfer.getData('card-id');
            const card = document.querySelector(`.escenario-card[data-id='${cardId}']`);

            const columna = zone.parentElement.id; // lan o man
            if (columna === tipo.toLowerCase()) {
                zone.appendChild(card);
                card.classList.remove('hidden');
            } else {
                alert('¡Colócalo en la columna correcta!');
                card.classList.remove('hidden');
            }
        });
    });
});
