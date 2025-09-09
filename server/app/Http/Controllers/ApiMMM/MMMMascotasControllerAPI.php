<?php

namespace App\Http\Controllers\ApiMMM;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MascotaMMM;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;

class MMMMascotasControllerAPI extends Controller
{
    public function listarMascotasMMM()
    {
        $usuario = Auth::user();

        $mascotas = MascotaMMM::where('user_id', $usuario->id)->select('id', 'nombre', 'descripcion', 'tipo', 'publica', 'megusta')->get();

        return response()->json($mascotas);
    }

    public function crearMascotaMMM(Request $request) {

        $validacion = Validator::make($request->all(), [
            'nombre' => 'required|string|max:50',
            'descripcion' => 'required|string|max:250',
            'tipo' => 'required|in:Perro,Gato,Pájaro,Dragón,Conejo,Hamster,Tortuga,Pez,Serpiente',
            'publica' => 'required|in:Si,No',
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede tener más de 50 caracteres.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.max' => 'La descripción no puede tener más de 250 caracteres.',
            'tipo.required' => 'El tipo de mascota es obligatorio.',
            'tipo.in' => 'El tipo de mascota no es válido.',
            'publica.required' => 'La privacidad es obligatoria.',
            'publica.in' => 'La privacidad no es válida (debe ser Si o No).',
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'mensaje' => 'Datos incorrectos.',
                'errores' => $validacion->errors()
            ], 400);
        }

        $mascota = MascotaMMM::create([
            'user_id' => auth()->id(),
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'tipo' => $request->tipo,
            'publica' => $request->publica,
            'megusta' => 0
        ]);

        return response()->json([
            'id_mascota' => $mascota->id,
            'autor' => 'María Morillo Maqueda'
        ], 200);
    }

    public function cambiarMascotaMMM(MascotaMMM $mascota, Request $request): JsonResponse {

        if ($mascota->user_id !== auth()->id()) {
            return response()->json([
                'mensaje' => 'Usted no es dueño de esta mascota, no está autorizado para modificarla.'
            ], 403);
        }

        if (!$request->isJson()) {
            return response()->json([
                'mensaje' => 'Los datos deben enviarse en formato JSON.'
            ], 403);
        }

        $datos = $request->json()->all();

        $validacion = Validator::make($datos, [
            'descripcion' => 'required|string|max:250',
            'publica' => 'required|in:Si,No',
        ], [
            'descripcion.required' => 'La descripción es obligatoria y de 250 caracteres como máximo.',
            'publica.in' => 'La privacidad no es válida (debe ser Si o No).',
        ]);

        if ($validacion->fails()) {
            return response()->json([
                'mensaje' => 'Datos incorrectos',
                'errores' => $validacion->errors()
            ], 400);
        }

        $mascota->descripcion = $request->input('descripcion');
        $mascota->publica = $request->input('publica');
        $mascota->save();

        return response()->json([
            'mensaje' => 'Mascota actualizada correctamente'
        ], 200);
    }

    public function borrarMascotaMMM($mascota) {

        if (!is_numeric($mascota)) {
            return response()->json([
                'error' => 'El identificador de la mascota no es válido (debe ser numérico).'
            ], 400);
        }

        $mascotaEncontrada = MascotaMMM::find($mascota);

        if (!$mascotaEncontrada || $mascotaEncontrada->user_id !== auth()->id()) {
            return response()->json([
                'mensaje' => 'La mascota no existe o no es propiedad del usuario autenticado.'
            ], 200);
        }

        $mascotaEncontrada->delete();

        return response()->json([
            'mensaje' => 'Mascota borrada correctamente.'
        ], 200);
    }
}
