import './bootstrap';
import $ from 'jquery';
window.$ = window.jQuery = $;
import 'datatables.net-dt/css/dataTables.dataTables.min.css';
import dt from 'datatables.net-dt';
import './ova1act1';

// Configuración global para DataTables
$.extend(true, $.fn.dataTable.defaults, {
    language: {
        processing: "Procesando...",
        search: "Buscar:",
        lengthMenu: "Mostrar _MENU_ registros",
        info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
        infoEmpty: "Mostrando 0 a 0 de 0 registros",
        infoFiltered: "(filtrado de _MAX_ registros totales)",
        infoPostFix: "",
        loadingRecords: "Cargando...",
        zeroRecords: "No se encontraron resultados",
        emptyTable: "No hay datos disponibles en la tabla",
        paginate: {
            first: "Primero",
            previous: "Anterior",
            next: "Siguiente",
            last: "Último"
        },
        aria: {
            sortAscending: ": activar para ordenar la columna ascendente",
            sortDescending: ": activar para ordenar la columna descendente"
        }
    },
    pageLength: 10,
    dom: '<"flex items-center justify-between mb-4"lf>rt<"flex items-center justify-between mt-4"ip>',
    drawCallback: function() {
        $('.dataTables_paginate .pagination').addClass('flex gap-1 justify-center');
        $('.dataTables_paginate .paginate_button').addClass('px-3 py-1.5 text-sm rounded-lg transition-colors');
        $('.dataTables_paginate .paginate_button.current').addClass('bg-primary-600 text-white');
        $('.dataTables_paginate .paginate_button:not(.current):not(.disabled)').addClass('bg-gray-100 text-gray-700 hover:bg-gray-200');
        $('.dataTables_paginate .paginate_button.disabled').addClass('opacity-50 cursor-not-allowed');
    }
});

// Inicializar DataTables cuando cargue la página
$(document).ready(function () {
    if ($('#estudiantesTable').length) {
        $('#estudiantesTable').DataTable();
    }
    if ($('#repositorioTable').length) {
        $('#repositorioTable').DataTable();
    }
});

// Animated stat counter on scroll
(function () {
    var spans = document.querySelectorAll('[data-target]');
    if (!spans.length) return;

    var duration = 600;
    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                var el = entry.target;
                var target = parseFloat(el.dataset.target);
                var startTime = performance.now();

                function animate(currentTime) {
                    var elapsed = currentTime - startTime;
                    var progress = Math.min(elapsed / duration, 1);
                    var eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = Math.round(eased * target);
                    if (progress < 1) {
                        requestAnimationFrame(animate);
                    } else {
                        el.textContent = target;
                    }
                }
                requestAnimationFrame(animate);
                observer.unobserve(el);
            }
        });
    }, { threshold: 0.3 });

    spans.forEach(function (el) { observer.observe(el); });
})();

// Animate progress bars on page load
setTimeout(function () {
    document.querySelectorAll('[data-width]').forEach(function (el) {
        el.style.width = el.dataset.width + '%';
    });
}, 100);

// ===== TinyMCE =====
import tinymce from 'tinymce/tinymce';
import 'tinymce/models/dom';
import 'tinymce/themes/silver';
import 'tinymce/icons/default';
import 'tinymce/skins/ui/oxide/skin.min.css';
import 'tinymce/plugins/advlist';
import 'tinymce/plugins/autolink';
import 'tinymce/plugins/lists';
import 'tinymce/plugins/link';
import 'tinymce/plugins/image';
import 'tinymce/plugins/charmap';
import 'tinymce/plugins/visualblocks';
import 'tinymce/plugins/code';

function initTinyMCE(textarea) {
    if (typeof tinymce === 'undefined') return;
    tinymce.init({
        target: textarea,
        base_url: '/tinymce',
        menubar: false,
        plugins: 'advlist autolink lists link image charmap visualblocks code',
        toolbar: 'undo redo | bold italic underline | bullist numlist | link image | removeformat',
        height: 300,
        setup: function (editor) {
            editor.on('change', function () {
                editor.save();
                textarea.dispatchEvent(new Event('input', { bubbles: true }));
            });
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.tinymce').forEach(initTinyMCE);
});

window.initTinyMCE = initTinyMCE;

