<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** CRUD de observaciones internas del equipo. */
class ObservationApiController extends Controller
{
    private function query()
    {
        return DB::table('eleven_observaciones')->select('id', 'titulo', 'descripcion', 'estado', 'creado_por', 'created_at', 'updated_at');
    }

    public function index()
    {
        return response()->json(['data' => $this->query()->orderByDesc('id')->get()], 200, ['Cache-Control' => 'no-store']);
    }

    public function show(int $observation)
    {
        $row = $this->query()->where('id', $observation)->first();
        return $row ? response()->json(['data' => $row], 200, ['Cache-Control' => 'no-store'])
            : response()->json(['message' => 'Observación no encontrada.'], 404);
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'titulo' => ['required', 'string', 'min:3', 'max:100'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'estado' => ['required', Rule::in(['pendiente', 'en_revision', 'resuelta'])],
        ]);
        $id = DB::table('eleven_observaciones')->insertGetId([
            'titulo' => $v['titulo'], 'descripcion' => $v['descripcion'] ?? null,
            'estado' => $v['estado'], 'creado_por' => $request->user()->ID_user,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return response()->json(['message' => 'Observación registrada.', 'data' => $this->query()->where('id', $id)->first()], 201);
    }

    public function update(Request $request, int $observation)
    {
        if (!DB::table('eleven_observaciones')->where('id', $observation)->exists()) {
            return response()->json(['message' => 'Observación no encontrada.'], 404);
        }
        $v = $request->validate([
            'titulo' => ['sometimes', 'required', 'string', 'min:3', 'max:100'],
            'descripcion' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'estado' => ['sometimes', 'required', Rule::in(['pendiente', 'en_revision', 'resuelta'])],
        ]);
        if (empty($v)) return response()->json(['message' => 'No se enviaron cambios.'], 422);
        $v['updated_at'] = now();
        DB::table('eleven_observaciones')->where('id', $observation)->update($v);
        return response()->json(['message' => 'Observación actualizada.', 'data' => $this->query()->where('id', $observation)->first()]);
    }

    public function destroy(int $observation)
    {
        $affected = DB::table('eleven_observaciones')->where('id', $observation)->delete();
        return $affected ? response()->noContent() : response()->json(['message' => 'Observación no encontrada.'], 404);
    }
}
