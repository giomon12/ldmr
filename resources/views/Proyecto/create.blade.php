<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Proyecto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-8xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form id="form-proyecto" method="POST" action="{{ route('proyectos.store') }}">
                        @csrf
                        {{-- ================= DATOS DEL PROYECTO ================= --}}
                        <div class="card mb-4">
                            <div class="card-header fw-bold">
                                Datos del proyecto
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nombre del proyecto</label>
                                        <input type="text" name="descripcion" class="form-control"
                                            placeholder="Nombre del proyecto" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Tipo de proyecto</label>
                                        <select name="tipo" class="form-select" required>
                                            <option value="" disabled selected>Seleccione un tipo</option>
                                            {{-- tipo [ interior => Interior] --}}
                                            @foreach ($tipos as $value => $text)
                                                <option value="{{ $value }}">{{ $text }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Presupuesto</label>
                                        <input type="number" name="presupuesto" class="form-control"
                                            placeholder="Presupuesto" step="0.01" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- ================= FECHAS DEL PROYECTO ================= --}}
                        <div class="card mb-4">
                            <div class="card-header fw-bold">
                                Fechas del proyecto
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Fecha de inicio</label>
                                        <input type="date" name="fecha_inicio" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Fecha de fin</label>
                                        <input type="date" name="fecha_fin" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center gap-3">
                            <a href="{{ route('proyectos.index') }}" class="btn btn-secondary btn-sm">
                                Cancelar</a>
                            <button type="submit" class="btn btn-success btn-sm">
                                Guardar proyecto
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('form-proyecto');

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

                // Mostrar éxito y redirigir al listado de proyectos
                Swal.fire({
                    icon: 'success',
                    title: 'Éxito',
                    text: data.message || 'Proyecto creado exitosamente',
                }).then(() => {
                    window.location.href = "{{ route('proyectos.index') }}";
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
