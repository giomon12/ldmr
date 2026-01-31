<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Proveedores') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-8xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Botón para crear una nueva orden de compra --}}
                    <div class="mb-4">
                        <a href="{{ route('proveedores.create') }}" class="btn btn-primary">
                            Crear nuevo proveedor
                        </a>
                    </div>
                    {{-- Listado de proveedores --}}
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>RFC</th>
                                <th>Telefono</th>
                                <th>Correo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($proveedores->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-center">No hay proveedores disponibles.</td>
                                </tr>
                            @else
                                @foreach ($proveedores as $proveedor)
                                    <tr>
                                        <td>{{ $proveedor->id }}</td>
                                        <td>{{ $proveedor->nombre }}</td>
                                        <td>{{ $proveedor->rfc }}</td>
                                        <td>{{ $proveedor->telefono }}</td>
                                        <td>{{ $proveedor->correo }}</td>
                                        <td>
                                            <a href="{{ route('proveedores.show', $proveedor->id) }}"
                                                class="btn btn-info btn-sm">Ver</a>
                                            <a href="{{ route('proveedores.edit', $proveedor->id) }}"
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
