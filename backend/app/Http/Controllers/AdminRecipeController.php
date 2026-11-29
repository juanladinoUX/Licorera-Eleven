<?php

namespace App\Http\Controllers;

use App\Models\Receta;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** CRUD del recetario en la misma tabla recetas que usa la vista pública. */
class AdminRecipeController extends Controller
{
    public function create()
    {
        return view('admin.recipes.form', ['recipe' => new Receta()]);
    }

    public function edit(Receta $recipe)
    {
        return view('admin.recipes.form', compact('recipe'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $this->saveImage($request, $data);
        Receta::create($data);
        return redirect()->route('admin.dashboard', ['panel' => 'recetario'])
            ->with('success', 'Receta creada correctamente.');
    }

    public function update(Request $request, Receta $recipe)
    {
        $data = $this->validated($request);
        $this->saveImage($request, $data);
        $recipe->update($data);
        return redirect()->route('admin.dashboard', ['panel' => 'recetario'])
            ->with('success', 'Receta actualizada correctamente.');
    }

    public function toggle(Receta $recipe)
    {
        $recipe->update(['Estado_Receta' => !$recipe->Estado_Receta]);
        return redirect()->route('admin.dashboard', ['panel' => 'recetario'])
            ->with('success', $recipe->Estado_Receta ? 'Receta visible en el recetario.' : 'Receta ocultada.');
    }

    public function destroy(Receta $recipe)
    {
        // No eliminar los archivos: otra receta podría reutilizar su fotografía.
        $recipe->delete();
        return redirect()->route('admin.dashboard', ['panel' => 'recetario'])
            ->with('success', 'Receta eliminada correctamente.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'Nombre_Receta' => ['required', 'string', 'max:100'],
            'Descripcion_Receta' => ['nullable', 'string', 'max:500'],
            'Ingredientes' => ['required', 'string', 'max:4000'],
            'Preparacion' => ['required', 'string', 'max:5000'],
            'Categoria_Receta' => ['required', Rule::in(['Sin alcohol', 'Con alcohol', 'Jugo', 'Batido', 'Infusión', 'Otros'])],
            'Tiempo_Minutos' => ['required', 'integer', 'min:1', 'max:600'],
            'Estado_Receta' => ['sometimes', 'boolean'],
            'Foto_Receta' => ['nullable', 'string', 'max:150', function ($attribute, $value, $fail) {
                // Nunca permitir rutas o enlaces al utilizar fotografías ya existentes.
                if ($value !== null && ($value === '.' || $value === '..' || strpbrk($value, '/\\:<>|?*') !== false || str_contains($value, "\0"))) {
                    $fail('Selecciona un nombre de archivo sin carpetas ni rutas.');
                }
            }],
            'foto_archivo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:4096'],
        ]);
        unset($data['foto_archivo']);
        $data['Estado_Receta'] = $request->boolean('Estado_Receta');
        return $data;
    }

    private function saveImage(Request $request, array &$data): void
    {
        if (!$request->hasFile('foto_archivo')) return;
        $file = $request->file('foto_archivo');
        $filename = 'receta_'.Str::random(25).'.'.strtolower($file->extension());
        $file->move(public_path('imgs/cocteles'), $filename);
        $data['Foto_Receta'] = $filename;
    }
}
