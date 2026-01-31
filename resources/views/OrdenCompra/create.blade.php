<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crear orden de Compra') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-8xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form class="p-6 text-gray-900" method="POST" action="{{ route('ordenes.store') }}" id="form-orden-compra">
                    @csrf
                    {{-- ENCABEZADO --}}
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <strong>Proyecto:</strong>
                                    <select name="proyecto_id" class="form-select form-select-sm" required>
                                        <option value="" selected disabled>Seleccione proyecto</option>
                                        @foreach ($proyectos as $proyecto)
                                            <option value="{{ $proyecto->id }}">
                                                {{ $proyecto->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <strong>Fecha:</strong>
                                    <input type="date" name="fecha" class="form-control form-control-sm" disabled
                                        value="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PROVEEDOR --}}
                    <div class="card mb-4">
                        <div class="card-header">
                            Proveedor
                        </div>
                        <div class="card-body">

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Proveedor</label>
                                    <select name="proveedor_id" class="form-select form-select-sm">
                                        <option value="" selected disabled>Seleccione proveedor</option>
                                        @foreach ($proveedores as $proveedor)
                                            <option value="{{ $proveedor->id }}">
                                                {{ $proveedor->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">RFC</label>
                                    <input type="text" id="rfc" class="form-control form-control-sm" disabled>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Banco</label>
                                    <input type="text" id="banco" class="form-control form-control-sm" disabled>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Dirección</label>
                                    <input type="text" id="direccion" class="form-control form-control-sm" disabled>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Teléfono</label>
                                    <input type="text" id="telefono" class="form-control form-control-sm" disabled>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Correo</label>
                                    <input type="email" id="correo" class="form-control form-control-sm" disabled>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- CONCEPTOS --}}
                    <div class="card mb-4">
                        <div class="card-header">
                            Conceptos
                        </div>
                        <div class="card-body p-0">
                            {{-- CAMPOS para añadir fila --}}
                            <div class="row p-3 border-bottom">
                                <div class="col-md-3">
                                    <label class="form-label">Agregar concepto</label>
                                    <input type="text" class="form-control form-control-sm" id="concepto"
                                        placeholder="Agregar concepto">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Unidad</label>
                                    <select id="unidad" class="form-select form-select-sm">
                                        <option value="" selected disabled>Seleccione unidad</option>
                                        @foreach ($unidadesMedida as $unidad)
                                            <option value="{{ $unidad->id }}">
                                                {{ $unidad->nombre_unidad }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label">Cantidad</label>
                                    <input type="text" class="form-control form-control-sm" id="cantidad"
                                        placeholder="Cantidad">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Precio con IVA</label>
                                    <input type="text" class="form-control form-control-sm" id="precio"
                                        placeholder="Precio">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Precio sin IVA</label>
                                    <input type="text" class="form-control form-control-sm" id="precio_sin_iva"
                                        placeholder="Precio sin IVA" disabled>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="button" class="btn btn-primary btn-sm"
                                        id="agregarConcepto">Agregar</button>
                                </div>

                            </div>
                            <table class="table table-bordered table-sm mb-0">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th>Part.</th>
                                        <th>Concepto</th>
                                        <th>Unidad</th>
                                        <th>Cantidad</th>
                                        <th>Precio</th>
                                        <th>Importe s/IVA</th>
                                        <th>Importe c/IVA</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="detalleBody">

                                </tbody>
                            </table>

                        </div>
                    </div>

                    {{-- TOTALES --}}
                    <div class="row mb-4 justify-content-end">
                        <div class="col-md-4">
                            <table class="table table-sm">
                                <tr>
                                    <th>Subtotal</th>
                                    <td class="text-end">$ <span id="subtotal">0.00</span></td>
                                </tr>
                                <tr>
                                    <th>IVA</th>
                                    <td class="text-end">$ <span id="iva">0.00</span></td>
                                </tr>
                                <tr>
                                    <th>Total</th>
                                    <td class="text-end fw-bold">$ <span id="total">0.00</span></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    {{-- BOTONES --}}
                    <div class="text-end">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">
                            Cancelar
                        </a>
                        <button class="btn btn-primary" type="submit">Guardar orden</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        let conceptos = [];
        let subtotal = 0;
        let iva = 0;
        let total = 0;

        document.getElementById('agregarConcepto').addEventListener('click', function() {
            const id = conceptos.length + 1;
            const concepto = document.getElementById('concepto').value;
            const unidadSelect = document.getElementById('unidad');
            const unidadText = unidadSelect.options[unidadSelect.selectedIndex].text;
            const cantidad = parseFloat(document.getElementById('cantidad').value) || 0;
            const precioConIVA = parseFloat(document.getElementById('precio').value) || 0;
            const precio = precioConIVA / 1.16;
            const importe = cantidad * precioConIVA;
            const ivaImporte = importe / 1.16;


            if (concepto && unidadSelect.value && cantidad > 0 && precioConIVA > 0) {
                //Añadir a array conceptos
                conceptos.push({
                    id: id,
                    concepto: concepto,
                    unidad: unidadSelect.value,
                    cantidad: cantidad,
                    precio: precioConIVA,
                    importe: importe
                });

                const detalleBody = document.getElementById('detalleBody');
                const fila = document.createElement('tr');
                //add id to row
                fila.setAttribute('data-id', id);
                fila.classList.add('detalle');
                fila.innerHTML = `
                    <td class="text-center">${conceptos.length}</td>
                    <td>${conceptos[conceptos.length - 1].concepto}</td>
                    <td class="text-center">${unidadText}</td>
                    <td class="text-end">${conceptos[conceptos.length - 1].cantidad}</td>
                    <td class="text-end">${precio.toFixed(2)}</td>
                    <td class="text-end">${ivaImporte.toFixed(2)}</td>
                    <td class="text-end">${conceptos[conceptos.length - 1].importe.toFixed(2)}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm btn-eliminar" onclick="deleteRow(${id})">
                            Eliminar
                        </button>
                    </td>
                `;
                detalleBody.appendChild(fila);

                // Limpiar campos
                document.getElementById('concepto').value = '';
                unidadSelect.value = '';
                document.getElementById('cantidad').value = '';
                document.getElementById('precio').value = '';
                document.getElementById('precio_sin_iva').value = '';

                calcular();
            } else {
                alert('Por favor, complete todos los campos correctamente.');
            }
        });

        function deleteRow(id) {
            conceptos = conceptos.filter(item => item.id != id);
            const row = document.querySelector(`tr[data-id="${id}"]`);
            if (row) {
                row.remove();
            }
            calcular();
        }

        document.getElementById('precio').addEventListener('input', function() {
            const precioConIVA = parseFloat(this.value) || 0;
            const precioSinIVA = precioConIVA / 1.16;
            document.getElementById('precio_sin_iva').value = precioSinIVA.toFixed(2);
        });

        function calcular() {
            subtotal = conceptos.reduce((sum, item) => sum + (item.precio * item.cantidad) / 1.16, 0);
            iva = conceptos.reduce((sum, item) => sum + (item.precio * item.cantidad) - ((item.precio * item.cantidad) /
                1.16), 0);
            total = conceptos.reduce((sum, item) => sum + (item.precio * item.cantidad), 0);

            document.getElementById('subtotal').textContent = subtotal.toFixed(2);
            document.getElementById('iva').textContent = iva.toFixed(2);
            document.getElementById('total').textContent = total.toFixed(2);
        }


        //Al seleccionar proveedor, llenar los campos relacionados
        document.querySelector('select[name="proveedor_id"]').addEventListener('change', function() {
            let proveedorId = this.value;
            if (proveedorId) {
                fetch(`/proveedores/${proveedorId}`)
                    .then(response => response.json())
                    .then(data => {
                        document.querySelector('input[id="rfc"]').value = data.rfc || '';
                        document.querySelector('input[id="direccion"]').value = data.direccion || '';
                        document.querySelector('input[id="telefono"]').value = data.telefono || '';
                        document.querySelector('input[id="correo"]').value = data.correo || '';
                        document.querySelector('input[id="banco"]').value = data.banco ? data.banco.nombre +
                            ' - ' + data.clabe_interbancaria : '';

                    });
            } else {
                document.querySelector('input[id="rfc"]').value = '';
                document.querySelector('input[id="direccion"]').value = '';
                document.querySelector('input[id="telefono"]').value = '';
                document.querySelector('input[id="correo"]').value = '';
            }
        });
    </script>

    <script>
        let sent = false;
        const form = document.getElementById('form-orden-compra');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;

            const formData = new FormData(form);

            //Añadir datos de conceptos al formData
            conceptos.forEach((concepto, index) => {
                Object.keys(concepto).forEach(key => {
                    formData.append(`conceptos[${index}][${key}]`, concepto[key]);
                });
            });

            formData.append('subtotal', subtotal);
            formData.append('iva', iva);
            formData.append('total', total);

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
                sent = true;
                Swal.fire({
                    icon: 'success',
                    title: 'Éxito',
                    text: data.message || 'Operación realizada correctamente',
                }).then(() => {
                    window.location.href = "{{ route('ordenes.index') }}";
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

        //Pregunar antes de salir si hay datos sin guardar
        window.addEventListener('beforeunload', function(e) {
            if (conceptos.length > 0 && !sent) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
    </script>

</x-app-layout>
