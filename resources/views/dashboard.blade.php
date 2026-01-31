<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="container py-4">
                    <h4 class="mb-4">Menú principal</h4>

                    <div class="row g-4">

                        {{-- Órdenes de compra --}}
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title">Órdenes de compra</h5>

                                    <div class="d-grid gap-2 mt-3">
                                        <a href="{{ route('ordenes.index') }}" class="btn btn-primary">
                                            Listado de órdenes
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Proveedores --}}
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title">Proveedores</h5>

                                    <div class="d-grid mt-3">
                                        <a href="{{ route('proveedores.index') }}" class="btn btn-primary">
                                            Listado de proveedores
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Proyectos --}}
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title">Proyectos</h5>

                                    <div class="d-grid mt-3">
                                        <a href="{{ route('proyectos.index') }}" class="btn btn-primary">
                                            Listado de proyectos
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
