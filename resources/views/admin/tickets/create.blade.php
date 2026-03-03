<x-admin-layout
    title="Nuevo Ticket | MediMatch"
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
            'name' => 'Nuevo Ticket',
        ],
    ]"
>
    <div class="mt-6 bg-white rounded-lg shadow p-6 max-w-2xl">
        <h2 class="text-xl font-semibold text-gray-800 mb-1">Reportar un problema</h2>
        <p class="text-sm text-gray-500 mb-6">
            Describe tu problema o duda y nuestro equipo de soporte se pondrá en contacto contigo.
        </p>

        {{-- Formulario para crear el ticket --}}
        <form action="{{ route('admin.tickets.store') }}" method="POST">
            @csrf

            {{-- Campo: Título del problema --}}
            <div class="mb-5">
                <label for="title" class="block mb-2 text-sm font-medium text-gray-700">
                    Título del problema
                </label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                    placeholder="Ej. No puedo acceder a mi cuenta"
                    required
                />
                {{-- Mostrar error de validación si existe --}}
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Campo: Descripción detallada del problema --}}
            <div class="mb-6">
                <label for="description" class="block mb-2 text-sm font-medium text-gray-700">
                    Descripción detallada
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                    placeholder="Explica con detalle el problema que experimentas..."
                    required
                >{{ old('description') }}</textarea>
                {{-- Mostrar error de validación si existe --}}
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Botones: Cancelar y Enviar --}}
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.tickets.index') }}"
                   class="py-2.5 px-5 text-sm font-medium text-gray-900 bg-white rounded-lg border border-gray-200 hover:bg-gray-100">
                    Cancelar
                </a>
                <button type="submit"
                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5">
                    Enviar Ticket
                </button>
            </div>
        </form>
    </div>

</x-admin-layout>
