<?php
namespace App\Http\Controllers;
use App\Models\Receta;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Schema;
class RecipeController extends Controller {
    public function index() {
        $databaseReady = false;
        $recipes = collect();
        try {
            if (Schema::hasTable('recetas')) {
                $recipes = Receta::where('Estado_Receta',1)->orderBy('Nombre_Receta')->get();
                $databaseReady = true;
            }
        } catch (QueryException $e) { report($e); }
        return view('recetario', compact('recipes','databaseReady'));
    }
}
