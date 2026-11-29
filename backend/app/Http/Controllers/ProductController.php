<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->string('categoria')->trim()->toString();
        $databaseReady = true;
        try {
            $q = Product::available()->orderBy('Nombre_Product');
            if ($request->filled('q')) {
                $search = mb_substr($request->string('q')->toString(), 0, 80);
                $q->where('Nombre_Product', 'like', '%'.$search.'%');
            }
            // Mostrar todos los artículos en una sola página, sin paginación.
            // Los filtros y la búsqueda se conservan; categoría es un atributo calculado.
            $products = $q->get();
            if ($category !== '' && $category !== 'Todos') {
                $products = $products->filter(fn (Product $p) => $p->category === $category)->values();
            }
        } catch (QueryException $e) {
            report($e);
            $databaseReady = false;
            $products = collect();
        }
        return view('productos', compact('products', 'databaseReady', 'category'));
    }

    public function create() { return view('admin.products.form', ['product' => new Product()]); }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $this->applyUploadedImage($request, $data);
        Product::create($data);
        return redirect()->route('admin.dashboard')->with('success', 'Producto agregado.');
    }

    public function edit(Product $product) { return view('admin.products.form', compact('product')); }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request);
        $this->applyUploadedImage($request, $data);
        $product->update($data);
        return redirect()->route('admin.dashboard')->with('success', 'Producto actualizado.');
    }

    public function toggle(Product $product)
    {
        $product->update(['Estado_Product' => !$product->Estado_Product]);
        return back()->with('success', 'Estado actualizado.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'Nombre_Product' => ['required', 'string', 'max:50'],
            'Valor_Product' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'Foto_Product' => [
                'nullable', 'string', 'max:256',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    // El campo legacy acepta un archivo simple, no URLs ni rutas locales.
                    // Evitar regex con delimitadores escapados que provocaban el error 500.
                    if (is_string($value) && (
                        in_array(trim($value), ['.', '..'], true)
                        || strpbrk($value, '/\\:<>|?*') !== false
                        || str_contains($value, "\0")
                    )) {
                        $fail('Escribe únicamente el nombre del archivo, sin carpetas ni símbolos de ruta.');
                    }
                },
            ],
            'foto_archivo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'Stock_Product' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'Descripcion_Product' => ['nullable', 'string', 'max:256'],
            'Estado_Product' => ['sometimes', 'boolean'],
            'Es_Sin_Alcohol' => ['sometimes', 'boolean'],
            'Descuento_Porcentaje' => ['nullable', 'integer', 'min:0', 'max:95'],
            'Descuento_Inicio' => ['nullable', 'date_format:Y-m-d'],
            'Descuento_Fin' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:Descuento_Inicio'],
            'Nombre_Promocion' => ['nullable', 'string', 'max:70'],
        ]);
        // El campo de subida no existe en la tabla MySQL productos.
        unset($data['foto_archivo']);
        $data['Estado_Product'] = $request->boolean('Estado_Product');
        $data['Es_Sin_Alcohol'] = $request->boolean('Es_Sin_Alcohol');
        $data['Descuento_Porcentaje'] = (int) ($data['Descuento_Porcentaje'] ?? 0);
        $data['Descuento_Inicio'] = ($data['Descuento_Inicio'] ?? null) ?: null;
        $data['Descuento_Fin'] = ($data['Descuento_Fin'] ?? null) ?: null;
        $data['Nombre_Promocion'] = trim((string) ($data['Nombre_Promocion'] ?? '')) ?: null;
        if (!$data['Es_Sin_Alcohol'] && $data['Descuento_Porcentaje'] > 0) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'Descuento_Porcentaje' => 'Los descuentos solo se permiten en artículos marcados sin alcohol.',
            ]);
        }
        return $data;
    }

    private function applyUploadedImage(Request $request, array &$data): void
    {
        if (!$request->hasFile('foto_archivo')) {
            return;
        }

        // Nombre generado: nunca utilizar el nombre del archivo proporcionado por el navegador.
        $file = $request->file('foto_archivo');
        $extension = strtolower($file->extension());
        $name = 'eleven_'.Str::random(28).'.'.$extension;
        $file->move(public_path('imgs'), $name);
        $data['Foto_Product'] = $name;
    }
}
