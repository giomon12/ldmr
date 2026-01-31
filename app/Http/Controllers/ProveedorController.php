<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proveedor;
use App\Models\Banco;
use Illuminate\Support\Facades\Log;

class ProveedorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $proveedores = Proveedor::orderBy('nombre')->get();
        return view('Proveedor.index', compact('proveedores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $bancos = Banco::orderBy('nombre')->get();
        return view('Proveedor.create', compact('bancos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        try {
            $request->validate([
                'nombre' => 'required|string|max:255',
                'rfc' => 'required|string|max:13',
                'telefono' => 'required|string|max:20',
                'correo' => 'required|email|max:255',
                'direccion' => 'nullable|string|max:500',
                'contacto_ventas' => 'required|string|max:255',
                'contacto_ventas_telefono' => 'required|string|max:20',
                'banco_id' => 'nullable|exists:bancos,id',
                'clabe_interbancaria' => 'nullable|string|max:18',
            ]);

            $proveedor = new Proveedor();
            $proveedor->nombre = $request->input('nombre');
            $proveedor->rfc = $request->input('rfc');
            $proveedor->telefono = $request->input('telefono');
            $proveedor->correo = $request->input('correo');
            $proveedor->direccion = $request->input('direccion');
            $proveedor->contacto_ventas = $request->input('contacto_ventas');
            $proveedor->contacto_ventas_telefono = $request->input('contacto_ventas_telefono');
            $proveedor->banco_id = $request->input('banco_id');
            $proveedor->clabe_interbancaria = $request->input('clabe_interbancaria');
            $proveedor->save();
            return response()->json([
                'message' => 'Proveedor guardado exitosamente'
            ], 201);
        } 
        catch (\Illuminate\Validation\ValidationException $e) {
            //log validation errors
            Log::error('Error de validación en el formulario de proveedores: ', $e->errors());
            return response()->json([
                'error' => 'Error de validación',
                'messages' => $e->errors()
            ], 422);
        }
        catch (\Exception $e) {
            Log::error('Error al guardar el proveedor: ', ['message' => $e->getMessage()]);
            return response()->json([
                'error' => 'Error al guardar el proveedor: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $proveedor = Proveedor::with('banco')
            ->findOrFail($id);

        return response()->json($proveedor);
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

    private function tiposUnidad()
    {
        return [
            'PZA' => 'Pieza',
            'MTR' => 'Metro',
            'MT2' => 'Metro cuadrado',
            'MT3' => 'Metro cúbico',
            'KG'  => 'Kilogramo',
            'LT'  => 'Litro',
            'LTS' => 'Litros',
            'SERV' => 'Servicio',
        ];
    }
}
