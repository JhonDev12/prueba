<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $task = Task::all();

        if ($task->empty())
            return response()->json([
                'message' => "no tareas programadas"
            ]); {
            return response()->json([
                'message' => 'se econtraron tareas de forma correcta',
                'contenido de las tareas' => $task
            ]);
        }
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        try {

            $validaciones =   $request->validate([
                'title' => 'required|string|max:35',
                'descripcion' => 'required|string|max:125',
                'estado' => 'required|string|max:12'
            ]);


            $tarea = Task::create([
                'title' => $validaciones['title'],
                'descripcion' => $validaciones['descripcion'],
                'estado' => $validaciones['estado']
            ]);

            return response()->json([
                'message' => 'tarea creada de forma exitosa',
                'tarea' => $tarea
            ]);
        } catch (\Exception $E) {
            return response()->json([
                'error' => 'ocurrio un error al crear la tarea',
                'detalles' => $E->getMessage()

            ], 400);
        }
    }




    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, Task $tarea)
{
    try {
        $validaciones = $request->validate([
            'title'       => 'required|string|max:35',
            'descripcion' => 'required|string|max:125',
            'estado'      => 'required|string|max:12'
        ]);

        $tarea->update($validaciones);

        return response()->json([
            'message' => 'Tarea actualizada de forma exitosa',
            'tarea'   => $tarea->fresh() // datos realmente guardados
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Ocurrió un error al intentar actualizar',
            'detalles' => $e->getMessage()
        ], 400);
    }
}



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $tarea)
    {

        try {

            $tarea->delete();
            return response()->json([
                'message'=> 'se elimino la tarea de forma exitosa',
                'data'=> $tarea
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => "ocurrio un error al eliminar el registro",
                'detalles' => $e->getMessage()
            ], 500);
        }
    }
}
