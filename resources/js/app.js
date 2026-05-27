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
});

