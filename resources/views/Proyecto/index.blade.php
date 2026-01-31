<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Proyectos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-8xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Botón para crear una nueva orden de compra --}}
                    <div class="mb-4">
                        <a href="{{ route('proyectos.create') }}" class="btn btn-primary">
                            Crear nuevo proyecto
                        </a>
                    </div>
                    {{-- Listado de ordenes de compra --}}
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Folio</th>
                                <th>Descripción</th>
                                <th>Tipo</th>
                                <th>Fecha inicio</th>
                                <th>Fecha fin</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($proyectos->isEmpty())
                                <tr>
                                    <td colspan="7" class="text-center">No hay proyectos disponibles.</td>
                                </tr>
                            @else
                                @foreach ($proyectos as $proyecto)
                                    <tr>
                                        <td>{{ $proyecto->id }}</td>
                                        <td>{{ $proyecto->nombre }}</td>
                                        <td>{{ $proyecto->descripcion }}</td>
                                        <td>{{ $proyecto->tipo }}</td>
                                        <td>{{ $proyecto->fecha_inicio }}</td>
                                        <td>{{ $proyecto->fecha_fin }}</td>
                                        <td>
                                            <a href="{{ route('proyectos.show', $proyecto->id) }}"
                                                class="btn btn-info btn-sm">Ver</a>
                                            <a href="{{ route('proyectos.edit', $proyecto->id) }}"
                                                class="btn btn-warning btn-sm">Editar</a>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
