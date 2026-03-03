<x-admin-layout
    title="Detalle de Ticket | MediMatch"
    :breadcrumbs="[
        [
            'name' => 'Dashboard',
            'href' => route('admin.dashboard'),
        ],
        [
            'name' => 'Soporte',
            'href' => route('admin.tickets.index'),
        ],
        [
            'name' => 'Ticket #' . $ticket->id,
        ],
    ]"
>
    <div class="mt-6 max-w-2xl space-y-6">

        {{-- Información del ticket --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Detalle del Ticket</h2>

            <div class="grid grid-cols-2 gap-4 text-sm text-gray-700">
                {{-- ID del ticket --}}
                <div>
                    <span class="font-medium text-gray-500">ID:</span>
                    <p class="mt-1">#{{ $ticket->id }}</p>
                </div>

                {{-- Usuario que lo creó --}}
                <div>
                    <span class="font-medium text-gray-500">Reportado por:</span>
                    <p class="mt-1">{{ $ticket->user->name ?? 'Sin usuario' }}</p>
                </div>

                {{-- Fecha de creación --}}
                <div>
                    <span class="font-medium text-gray-500">Fecha:</span>
                    <p class="mt-1">{{ $ticket->created_at->format('d/m/Y H:i') }}</p>
                </div>

                {{-- Estado actual del ticket con badge de color --}}
                <div>
                    <span class="font-medium text-gray-500">Estado:</span>
                    <p class="mt-1">
                        @if ($ticket->status === 'abierto')
                            <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded">Abierto</span>
                        @elseif ($ticket->status === 'en_progreso')
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">En Progreso</span>
                        @else
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Cerrado</span>
                        @endif
                    </p>
                </div>
            </div>

            {{-- Título del problema --}}
            <div class="mt-4">
                <span class="text-sm font-medium text-gray-500">Título</span>
                <p class="mt-1 text-gray-800 font-semibold">{{ $ticket->title }}</p>
            </div>

            {{-- Descripción detallada del problema --}}
            <div class="mt-4">
                <span class="text-sm font-medium text-gray-500">Descripción</span>
                <p class="mt-1 text-gray-700 whitespace-pre-line">{{ $ticket->description }}</p>
            </div>
        </div>

        {{-- Formulario para cambiar el estado del ticket --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-base font-semibold text-gray-800 mb-4">Actualizar estado del ticket</h3>

            <form action="{{ route('admin.tickets.updateStatus', $ticket) }}" method="POST" class="flex items-center gap-3">
                @csrf
                @method('PATCH')

                {{-- Selector de estado --}}
                <select name="status"
                        class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 p-2.5">
                    <option value="abierto"     {{ $ticket->status === 'abierto'     ? 'selected' : '' }}>Abierto</option>
                    <option value="en_progreso" {{ $ticket->status === 'en_progreso' ? 'selected' : '' }}>En Progreso</option>
                    <option value="cerrado"     {{ $ticket->status === 'cerrado'     ? 'selected' : '' }}>Cerrado</option>
                </select>

                <button type="submit"
                        class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-4 py-2.5">
                    Guardar
                </button>
            </form>
        </div>

        {{-- Botón para regresar al listado --}}
        <a href="{{ route('admin.tickets.index') }}"
           class="inline-block text-sm text-gray-600 hover:underline">
            ← Volver al listado de Soporte
        </a>
    </div>

</x-admin-layout>
