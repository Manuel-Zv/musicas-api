<?php

namespace App\Http\Controllers;

use App\Models\Musica;
use Illuminate\Http\Request;

class MusicaController extends Controller
{
    // Listar todos
    public function index()
    {
        return response()->json(Musica::all(), 200);
    }

    // Crear
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'duracion' => 'required|string|max:50',
            'genero' => 'required|string|max:100',
            'artista' => 'required|string|max:255'
        ]);

        $musica = Musica::create($request->all());

        return response()->json([
            'mensaje' => 'Música creada correctamente',
            'data' => $musica
        ], 201);
    }

    // Consultar una música
    public function show($id)
    {
        $musica = Musica::find($id);

        if (!$musica) {
            return response()->json([
                'mensaje' => 'Registro no encontrado'
            ], 404);
        }

        return response()->json($musica, 200);
    }

    // Actualizar
    public function update(Request $request, $id)
    {
        $musica = Musica::find($id);

        if (!$musica) {
            return response()->json([
                'mensaje' => 'Registro no encontrado'
            ], 404);
        }

        $request->validate([
            'nombre' => 'required|string|max:255',
            'duracion' => 'required|string|max:50',
            'genero' => 'required|string|max:100',
            'artista' => 'required|string|max:255'
        ]);

        $musica->update($request->all());

        return response()->json([
            'mensaje' => 'Música actualizada correctamente',
            'data' => $musica
        ], 200);
    }

    // Eliminar
    public function destroy($id)
    {
        $musica = Musica::find($id);

        if (!$musica) {
            return response()->json([
                'mensaje' => 'Registro no encontrado'
            ], 404);
        }

        $musica->delete();

        return response()->json([
            'mensaje' => 'Música eliminada correctamente'
        ], 200);
    }
}
