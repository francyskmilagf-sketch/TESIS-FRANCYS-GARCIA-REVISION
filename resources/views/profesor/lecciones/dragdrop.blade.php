<x-layouts.blank>
    <x-actividades.dragdrop 
        :actividad="$actividad" 
        :leccion="$leccion"
        :titulo="$actividad->titulo ?? 'Nueva Actividad'"
        :instrucciones="$actividad->instrucciones ?? ''"
        :contenido="$actividad ? $actividad->dragdropItems->toArray() : []"
        :subtipo="$actividad->subtipo ?? 'dragdrop'" 
    />
</x-layouts.blank>
