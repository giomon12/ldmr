<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Órdenes de Compra') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-8xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Botón para crear una nueva orden de compra --}}
                    <div class="mb-4">
                        <a href="{{ route('ordenes.create') }}" class="btn btn-primary">
                            Crear nueva orden de compra
                        </a>
                    </div>
                    {{-- Listado de ordenes de compra --}}
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Folio</th>
                                <th>Proveedor</th>
                                <th>Proyectos</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($ordenes->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-center">No hay órdenes de compra disponibles.</td>
                                </tr>
                            @else
                                @foreach ($ordenes as $orden)
                                    <tr>
                                        <td>{{ $orden->folio }}</td>
                                        <td>{{ $orden->proveedor->nombre }}</td>
                                        <td>{{ $orden->proyecto->nombre }}</td>
                                        <td>{{ $orden->fecha }}</td>
                                        <td>${{ number_format($orden->total, 2) }}</td>
                                        <td>
                                            <a href="{{ route('ordenes.show', $orden->id) }}"
                                                class="btn btn-info btn-sm">Ver</a>
                                            <a href="{{ route('ordenes.edit', $orden->id) }}"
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
