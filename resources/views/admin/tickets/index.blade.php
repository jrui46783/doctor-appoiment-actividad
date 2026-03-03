<x-admin-layout
    title="Soporte | MediMatch"
    :breadcrumbs="[
        [
            'name' => 'Dashboard',
            'href' => route('admin.dashboard'),
        ],
        [
            'name' => 'Soporte',
        ],
    ]"
>
    {{-- Botón para crear un nuevo ticket (alineado a la derecha mediante el slot action) --}}
    <x-slot name="action">
        <a href="{{ route('admin.tickets.create') }}"
           class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700">
            Nuevo Ticket
        </a>
    </x-slot>

    {{-- Tabla de tickets de soporte --}}
    {{-- Repair this section --}}
    <div class="mt-6 bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Usuario</th>
                    <th class="px-6 py-3">Título</th>
                    <th class="px-6 py-3">Estado</th>
                    <th class="px-6 py-3">Fecha</th>
                    <th class="px-6 py-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tickets as $ticket)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        {{-- ID del ticket --}}
                        <td class="px-6 py-4 font-medium text-gray-900">#{{ $ticket->id }}</td>

                        {{-- Nombre del usuario que creó el ticket --}}
                        <td class="px-6 py-4">{{ $ticket->user->name ?? 'Sin usuario' }}</td>

                        {{-- Título del problema reportado --}}
                        <td class="px-6 py-4">{{ $ticket->title }}</td>

                        {{-- Estado con badge de color según el valor --}}
                        <td class="px-6 py-4">
                            @if ($ticket->status === 'abierto')
                                <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded">Abierto</span>
                            @elseif ($ticket->status === 'en_progreso')
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">En Progreso</span>
                            @else
                                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Cerrado</span>
                            @endif
                        </td>

                        {{-- Fecha de creación formateada --}}
                        <td class="px-6 py-4">{{ $ticket->created_at->format('d/m/Y H:i') }}</td>

                        {{-- Acciones: ver y eliminar --}}
                        <td class="px-6 py-4 flex items-center gap-2">
                            {{-- Ver detalle del ticket --}}
                            <a href="{{ route('admin.tickets.show', $ticket) }}"
                               class="text-blue-600 hover:underline text-xs font-medium">
                                Ver
                            </a>

                            {{-- Eliminar ticket con confirmación --}}
                            <form action="{{ route('admin.tickets.destroy', $ticket) }}"
                                  method="POST" class="delete-form inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-600 hover:underline text-xs font-medium">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    {{-- Mensaje cuando no hay tickets registrados --}}
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                            No hay tickets de soporte registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-admin-layout>
