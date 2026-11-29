<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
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
            // El SQL original no tiene columna categoria. Clasificamos solo en la vista,
            // sin inventar ni añadir campos en la tabla.
            if ($category !== '' && $category !== 'Todos') {
                $data = $q->get()->filter(fn (Product $p) => $p->category === $category)->values();
                $page = LengthAwarePaginator::resolveCurrentPage();
                $products = new LengthAwarePaginator(
                    $data->slice(($page - 1) * 12, 12)->values(),
                    $data->count(), 12, $page,
                    ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => $request->query()]
                );
            } else {
                $products = $q->paginate(12)->withQueryString();
            }
        } catch (QueryException $e) {
            report($e);
            $databaseReady = false;
            $products = new LengthAwarePaginator([], 0, 12, 1, ['path' => $request->url()]);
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
            'Nombre_Product' => ['required', 'string', 'max:30'],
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
        ]);
        // El campo de subida no existe en la tabla MySQL productos.
        unset($data['foto_archivo']);
        $data['Estado_Product'] = $request->boolean('Estado_Product');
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
