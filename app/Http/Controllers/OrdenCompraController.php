<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proveedor;
use App\Models\Banco;
use App\Models\Proyecto;
use App\Models\OrdenCompra;
use App\Models\OrdenCompraDetalles;
use App\Models\UnidadMedida;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Luecano\NumeroALetras\NumeroALetras;

class OrdenCompraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $ordenes = OrdenCompra::with('proveedor', 'proyecto')->orderBy('fecha', 'desc')->get();
        return view('OrdenCompra.index', compact('ordenes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $proveedores = Proveedor::OrderBy('nombre')->get();
        $unidadesMedida = UnidadMedida::orderBy('nombre_unidad')->get();
        $proyectos = Proyecto::orderBy('nombre')->get();
        return view('OrdenCompra.create', compact('proveedores', 'unidadesMedida', 'proyectos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            //Validar datos
            $request->validate([
                'proveedor_id' => 'required|exists:proveedores,id',
                'proyecto_id' => 'required|exists:proyectos,id',
                'subtotal' => 'required|numeric|min:0',
                'iva' => 'required|numeric|min:0',
                'total' => 'required|numeric|min:0',
                'conceptos' => 'required|array|min:1',
                'conceptos.*.concepto' => 'required|string|max:500',
                'conceptos.*.unidad' => 'required|string|max:50',
                'conceptos.*.cantidad' => 'required|numeric|min:0.01',
                'conceptos.*.precio' => 'required|numeric|min:0.01',
            ]);

            //Transacción de base de datos (orden de compra y detalles)
            DB::beginTransaction();
            $orden = new OrdenCompra();
            $orden->proveedor_id = $request->input('proveedor_id');
            $orden->proyecto_id = $request->input('proyecto_id');

            /** @var \App\Models\User $user */
            $user = Auth::user();

            $orden->user_id = $user->id;

            $orden->subtotal = $request->input('subtotal');
            $orden->iva = $request->input('iva');
            $orden->total = $request->input('total');
            $orden->fecha = now();
            //Generar folio único
            $folio = 'CSTK-OC-' . date('y') . '-';
            $ultimoFolio = OrdenCompra::where('folio', 'like', $folio . '%')
                ->orderBy('id', 'desc')
                ->first();
            $nuevoId = $ultimoFolio ? intval(substr($ultimoFolio->folio, strrpos($ultimoFolio->folio, '-') + 1)) + 1 : 1;
            $orden->folio = $folio . str_pad($nuevoId, 3, '0', STR_PAD_LEFT);

            $orden->save();

            //Guardar detalles
            $conceptos = $request->input('conceptos');
            foreach ($conceptos as $item) {
                $detalle = new  OrdenCompraDetalles();
                $detalle->orden_compra_id = $orden->id;
                $detalle->descripcion = $item['concepto'];
                $detalle->id_unidad_medida = $item['unidad'];
                $detalle->cantidad = $item['cantidad'];
                $detalle->precio_unitario = $item['precio'] / 1.16; //Precio sin IVA
                $detalle->importe = $item['cantidad'] * ($item['precio'] / 1.16); //Importe sin IVA
                $detalle->save();
            }

            DB::commit();

            return response()->json([
                'message' => 'Orden de compra creada exitosamente.'
            ], 201);
        } catch (\Exception $e) {
            //Log error
            Log::error('Error al crear la orden de compra: ' . $e->getMessage());
            return response()->json([
                'message' => 'Ocurrió un error al crear la orden de compra.'
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function pdf($id)
    {
        $orden = OrdenCompra::findOrFail($id);
        $formatter = new NumeroALetras();

        $importeLetra = strtoupper(
            $formatter->toInvoice($orden->total, 2, 'PESOS')
        );
        $pdf = Pdf::loadView('OrdenCompra.pdf', compact('orden', 'importeLetra'));

        return $pdf->stream("orden-{$orden->id}.pdf");
    }
}
