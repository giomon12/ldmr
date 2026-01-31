<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Orden de Compra</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .border {
            border: 1px solid #000;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .blue {
            color: #0a3d78;
        }

        .p-5 {
            padding: 5px;
        }
    </style>
</head>

<body>

    <table class="border">
        <tr>
            <td width="20%" class="p-5">
                <img src="{{ public_path('img/logo.jpg') }}" width="120">
            </td>
            <td width="80%" class="text-center bold blue" style="font-size:16px;">
                CONSTRUCCIÓN INTELIGENTE
            </td>
        </tr>
    </table>
    <table class="border">
        <tr>
            <td width="65%" class="border p-5">
                <strong class="blue">CENTRO DE COSTO:</strong> COSOLEACAQUE, VER.<br>
                <strong class="blue">Fecha:</strong> {{ date('d/m/Y', strtotime($orden->fecha)) }}</br>
                <strong class="blue">COMPRADOR:</strong> LDMR SERVICIOS INTEGRALES DE TECNOLOGÍA Y CONSTRUCCIÓN SAS DE
                CV</br>
                <strong class="blue">DIRECCIÓN:</strong> CALLE EMILIANO ZAPATA N. 10, COL. BUENOS AIRES, C.P. 96345,
                COSOLEACAQUE, VER.
        </tr>
        </td>

        <td width="35%" class="border p-5">
            <strong>ORDEN DE COMPRA:</strong> {{ $orden->folio }}<br><br>
            <strong>TEL:</strong> 9221962108<br>
            <strong>OFIC:</strong> 922 24 110 76<br>
            <strong>PROY:</strong> {{ $orden->proyecto->nombre }}<br>
        </td>
        </tr>
    </table>
    <table class="border">
        <tr>
            <td class="border p-5 blue bold" width="15%">PROVEEDOR:</td>
            <td class="border p-5 bold text-center" width="85%" colspan="3">
                {{ $orden->proveedor->nombre }}
            </td>
        </tr>

        <tr>
            <td class="border p-5 blue">RFC:</td>
            <td class="border p-5">{{ $orden->proveedor->rfc }}</td>
            <td class="border p-5 blue">CORREO:</td>
            <td class="border p-5">{{ $orden->proveedor->correo }}</td>
        </tr>

        <tr>
            <td class="border p-5 blue">DIRECCIÓN:</td>
            <td class="border p-5">{{ $orden->proveedor->direccion }}</td>
            <td class="border p-5 blue">BANCO:</td>
            <td class="border p-5">{{ $orden->proveedor->banco->nombre }}</td>
        </tr>
        <tr>
            <td class="border p-5 blue">TELEFONO:</td>
            <td class="border p-5">{{ $orden->proveedor->telefono }}</td>
            <td class="border p-5 blue">CTA/CLABE:</td>
            <td class="border p-5">{{ $orden->proveedor->clabe_interbancaria }}</td>
        </tr>
        <tr>
            <td class="border p-5 blue">CONTACTO VENTAS:</td>
            <td class="border p-5">{{ $orden->proveedor->contacto_ventas }}</td>
            <td class="border p-5 blue">MOVIL:</td>
            <td class="border p-5">{{ $orden->proveedor->contacto_ventas_telefono }}</td>
        </tr>
    </table>
    <table class="border">
        <thead>
            <tr class="blue bold text-center">
                <td class="border p-5" width="5%">PART.</td>
                <td class="border p-5" width="35%">CONCEPTO</td>
                <td class="border p-5" width="10%">UNIDAD</td>
                <td class="border p-5" width="10%">CANTIDAD</td>
                <td class="border p-5" width="15%">PRECIO UNITARIO</td>
                <td class="border p-5" width="15%">VALOR TOTAL</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($orden->detalles as $i => $concepto)
                <tr>
                    <td class="border p-5 text-center">{{ $i + 1 }}</td>
                    <td class="border p-5">{{ $concepto->descripcion }}</td>
                    <td class="border p-5 text-center">{{ $concepto->unidadMedida->abreviacion }}</td>
                    <td class="border p-5 text-center">{{ $concepto->cantidad }}</td>
                    <td class="border p-5 text-right">$ {{ number_format($concepto->precio_unitario, 2) }}</td>
                    <td class="border p-5 text-right">$ {{ number_format($concepto->importe / 1.16, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <table>
        <tr>
            <td width="60%"></td>
            <td width="40%">
                <table class="border">
                    <tr>
                        <td class="border p-5 bold">SUBTOTAL</td>
                        <td class="border p-5 text-right">$ {{ number_format($orden->subtotal, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="border p-5 bold">IVA</td>
                        <td class="border p-5 text-right">$ {{ number_format($orden->iva, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="border p-5 bold blue">VALOR TOTAL + IVA</td>
                        <td class="border p-5 text-right bold">$ {{ number_format($orden->total, 2) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <table class="border">
    <tr>
        <td class="border p-5 blue bold" width="25%">
            IMPORTE CON LETRA
        </td>
        <td class="border p-5 bold text-center" width="75%">
            {{ $importeLetra }}
        </td>
    </tr>
</table>
<table class="border">
    <tr>
        <td class="border p-5 blue bold" width="100%">
            POLÍTICAS:
        </td>
    </tr>
    <tr>
        <td class="border p-5">
            1.- SE REQUIERE DE GARANTIA POR PARTE DEL PROVEEDOR
        </td>
    </tr>
    <tr>
        <td class="border p-5">
            <strong>NOTAS</strong>&nbsp;&nbsp;
            <strong>SE REQUIERE FACTURA PARA PROGRAMACION DE PAGO</strong>
        </td>
    </tr>
</table>
<table class="border">
    <tr>
        <td class="border p-5 blue" width="30%">1.- PLAZO DE ENTREGA</td>
        <td class="border p-5" width="70%"></td>
    </tr>
    <tr>
        <td class="border p-5 blue">2.- ATENCION A.</td>
        <td class="border p-5">ING. LUIS DAVID MORALES REYES</td>
    </tr>
    <tr>
        <td class="border p-5 blue">3.- CONDICIONES DE PAGO</td>
        <td class="border p-5">TRANSFERENCIA ELECTRONICA</td>
    </tr>
    <tr>
        <td class="border p-5 blue">4.- MONEDA DE PAGO</td>
        <td class="border p-5">M.N.</td>
    </tr>
    <tr>
        <td class="border p-5 blue">5.- LUGAR DE ENTREGA</td>
        <td class="border p-5">MINATITLAN, VER.</td>
    </tr>
</table>
<table class="border">
    <tr>
        <td class="border p-5 bold text-center" colspan="2">
            DATOS FISCALES PARA FACTURACION.
        </td>
    </tr>

    <tr>
        <td class="border p-5 blue" width="25%">RAZON SOCIAL</td>
        <td class="border p-5" width="75%">
            LDMR SERVICIOS INTEGRALES DE TECNOLOGÍA Y CONSTRUCCIÓN
        </td>
    </tr>

    <tr>
        <td class="border p-5 blue">R.F.C</td>
        <td class="border p-5">LSI250611GC1</td>
    </tr>

    <tr>
        <td class="border p-5 blue">REGIMEN</td>
        <td class="border p-5">General de Ley Personas Morales</td>
    </tr>

    <tr>
        <td class="border p-5 blue">DIRECCION</td>
        <td class="border p-5">
            CALLE EMILIANO ZAPATA N. 10, COL. BUENOS AIRES, C.P. 96345,
            COSOLEACAQUE, VER.
        </td>
    </tr>

    <tr>
        <td class="border p-5 blue">USO CFDI</td>
        <td class="border p-5">G03 - GASTOS EN GENERAL</td>
    </tr>

    <tr>
        <td class="border p-5 blue">CORREO</td>
        <td class="border p-5">
            ldavid.ldmr@hotmail.com
        </td>
    </tr>
</table>
<table>
    <tr>
        <td width="50%" class="text-center" style="padding-top:40px;">
            _________________________________<br>
            ING. MARIA ANTONIA NARA MARTINEZ<br>
            <strong>ELABORÓ</strong>
        </td>

        <td width="50%" class="text-center" style="padding-top:40px;">
            _________________________________<br>
            SONIA RAQUEL REYES PALOMEC<br>
            <strong>AUTORIZA</strong>
        </td>
    </tr>

    <tr>
        <td colspan="2" class="text-center" style="padding-top:60px;">
            _________________________________<br>
            ING. LUIS DAVID MORALES REYES<br>
            <strong>REPRESENTANTE LEGAL</strong>
        </td>
    </tr>
</table>


</body>

</html>
