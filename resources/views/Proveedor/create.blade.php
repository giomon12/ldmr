<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Proveedor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-8xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form id="form-proveedor" method="POST" action="{{ route('proveedores.store') }}">
                        @csrf
                        {{-- ================= DATOS DEL PROVEEDOR ================= --}}
                        <div class="card mb-4">
                            <div class="card-header fw-bold">
                                Datos del proveedor
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nombre o razón social</label>
                                        <input type="text" name="nombre" class="form-control"
                                            placeholder="Nombre complet o o razón social" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">RFC</label>
                                        <input type="text" name="rfc" class="form-control" placeholder="RFC"
                                            required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Teléfono</label>
                                        <input type="text" name="telefono" class="form-control"
                                            placeholder="Teléfono" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Correo electrónico</label>
                                        <input type="email" name="correo" class="form-control"
                                            placeholder="Correo electrónico" required>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Dirección</label>
                                        <textarea name="direccion" class="form-control" rows="3" placeholder="Dirección"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ================= CONTACTO DEL PROVEEDOR ================= --}}
                        <div class="card mb-4">
                            <div class="card-header fw-bold">
                                Contacto del proveedor
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nombre de contacto de ventas</label>
                                        <input type="text" name="contacto_ventas" class="form-control"
                                            placeholder="Nombre completo" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Teléfono del contacto de ventas</label>
                                        <input type="text" name="contacto_ventas_telefono" class="form-control"
                                            placeholder="Teléfono" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ================= DATOS BANCARIOS ================= --}}
                        <div class="card mb-4">
                            <div class="card-header fw-bold">
                                Datos bancarios
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Banco</label>
                                        <select name="banco_id" class="form-select" required>
                                            <option value="" disabled selected>Seleccione un banco</option>
                                            @foreach ($bancos as $banco)
                                                <option value="{{ $banco->id }}">{{ $banco->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">CLABE interbancaria o No. de cuenta</label>
                                        <input type="text" name="clabe_interbancaria" class="form-control"
                                            placeholder="CLABE interbancaria o No. de cuenta" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ================= BOTONES ================= --}}
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Guardar proveedor
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('form-proveedor');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;

            const formData = new FormData(form);

            try {
                const response = await fetch(form.action, {
                    method: form.method || 'POST',
                    body: formData,
                });

                // 🔶 Caso 400 → warning
                if (response.status === 400) {
                    const data = await response.json();

                    Swal.fire({
                        icon: 'warning',
                        title: 'Atención',
                        text: data.message || 'Datos inválidos',
                    });

                    submitBtn.disabled = false;

                    return;
                }

                // ❌ No OK (pero no 400)
                if (!response.ok) {
                    const data = await response.json();

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Ocurrió un error',
                    });

                    submitBtn.disabled = false;

                    return;
                }

                // ✅ OK (status 200)
                const data = await response.json();

                Swal.fire({
                    icon: 'success',
                    title: 'Éxito',
                    text: data.message || 'Operación realizada correctamente',
                }).then(() => {
                    window.location.href = "{{ route('proveedores.index') }}";
                });

            } catch (error) {
                // 🚨 Error de red / excepción
                Swal.fire({
                    icon: 'error',
                    title: 'Error inesperado',
                    text: error.message || 'No se pudo completar la solicitud',
                });

                submitBtn.disabled = false;
            }
        });
    </script>
</x-app-layout>
