<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;
use Illuminate\Support\Facades\Log;

class ProyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $proyectos = Proyecto::orderBy('created_at', 'desc')->get();
        return view('Proyecto.index', compact('proyectos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $tipos = ['interno' => 'Interno', 'externo' => 'Externo'];
        return view('Proyecto.create', compact('tipos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        try{
            $request->validate([
                'descripcion' => 'required|string|max:500',
                'tipo' => 'required|in:interno,externo',
                'fecha_inicio' => 'required|date',
                'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
                'presupuesto' => 'required|numeric|min:0',
            ]);

            $proyecto = new Proyecto();
            $proyecto->descripcion = $request->input('descripcion');
            $proyecto->fecha_inicio = $request->input('fecha_inicio');
            $proyecto->fecha_fin = $request->input('fecha_fin');
            $proyecto->presupuesto = $request->input('presupuesto');
            $proyecto->tipo = $request->input('tipo');
            $proyecto->created_at = now();
            
            $nombreProy = "CSTK-";
            $anio = date('y');
            if($proyecto->tipo == 'interno'){
                $nombreProy .= 'OF-'.$anio.'-';
                //Obtener el último ID de proyecto interno creado en el año actual
                $ultimoProyecto = Proyecto::where('tipo', 'interno')
                    ->whereYear('created_at', $anio)
                    ->orderBy('id', 'desc')
                    ->first();
                $nuevoId = $ultimoProyecto ? intval(substr($ultimoProyecto->nombre, strrpos($ultimoProyecto->nombre, '-') + 1)) + 1 : 1;
                $proyecto->nombre = $nombreProy . str_pad($nuevoId, 3, '0', STR_PAD_LEFT);
            } else {
                $nombreProy .= 'PRY-'.$anio.'-';
                //Obtener el último ID de proyecto externo creado en el año actual
                $ultimoProyecto = Proyecto::where('tipo', 'externo')
                    ->whereYear('created_at', $anio)
                    ->orderBy('id', 'desc')
                    ->first();
                $nuevoId = $ultimoProyecto ? intval(substr($ultimoProyecto->nombre, strrpos($ultimoProyecto->nombre, '-') + 1)) + 1 : 1;
                $proyecto->nombre = $nombreProy . str_pad($nuevoId, 3, '0', STR_PAD_LEFT);
            }

            $proyecto->save();
            return response()->json([
                'message' => 'Proyecto creado exitosamente.',
            ], 201);
        }
        catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error storing proyecto: ' . $e->getMessage());
            return response()->json([
                'message' => 'Ocurrió un error de validación de datos al crear el proyecto.',
            ], 422);
        }
        catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Error storing proyecto: ' . $e->getMessage());
            return response()->json([
                'message' => 'Ocurrió un error al crear el proyecto.',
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
}
