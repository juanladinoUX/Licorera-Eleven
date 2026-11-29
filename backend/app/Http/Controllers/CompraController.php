<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Registro de pedidos con verificación del inventario y de los precios.
 * La elección de método de pago NO autoriza ni confirma un cobro.
 * Los datos bancarios no se transmiten ni se almacenan aquí.
 * El trigger legado trg_descuento_stock descuenta el inventario.
 */
class CompraController extends Controller
{
    private function cliente(Request $request): void
    {
        abort_unless($request->user() && $request->user()->Rol_User === 'Cliente' && (bool) $request->user()->estado, 403);
    }

    private function parseItems(string $json): array
    {
        $raw = json_decode($json, true);
        if (!is_array($raw) || !array_is_list($raw) || count($raw) < 1 || count($raw) > 50) {
            throw ValidationException::withMessages(['items' => 'Selecciona de 1 a 50 artículos en el carrito.']);
        }
        $items = [];
        foreach ($raw as $entry) {
            if (!is_array($entry) || !isset($entry['id'], $entry['quantity']) ||
                !filter_var($entry['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ||
                !filter_var($entry['quantity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]])) {
                throw ValidationException::withMessages(['items' => 'Revisa las cantidades. Se permiten entre 1 y 20 unidades por artículo.']);
            }
            $id = (int) $entry['id'];
            if (isset($items[$id])) {
                throw ValidationException::withMessages(['items' => 'La selección contiene artículos duplicados.']);
            }
            $items[$id] = (int) $entry['quantity'];
        }
        return $items;
    }

    /** Revalida todos los artículos y recalcula precios desde MySQL. */
    private function describe(array $items, bool $lock = false): array
    {
        $query = Product::query()->whereIn('ID_Product', array_keys($items))->where('Estado_Product', 1);
        if ($lock) $query->lockForUpdate();
        $products = $query->get()->keyBy('ID_Product');
        $lines = [];
        $totalCents = 0;
        foreach ($items as $id => $quantity) {
            $product = $products->get($id);
            if (!$product) {
                throw ValidationException::withMessages(['items' => 'Un artículo ya no está activo. Actualiza tu selección.']);
            }
            if ((int) $product->Stock_Product < $quantity) {
                throw ValidationException::withMessages(['items' => "Seleccionaste {$quantity} unidades de {$product->Nombre_Product}, pero solo hay " . (int) $product->Stock_Product . " disponibles. Reduce la cantidad para continuar."]);
            }
            $originalPriceCents = (int) round(((float) $product->Valor_Product) * 100);
            // El descuento se calcula SIEMPRE aquí, en el servidor, con las fechas
            // vigentes de hoy (hora de Colombia). El navegador nunca envía precios.
            $discountPercent = $product->discountPercent();
            $priceCents = $product->finalPriceCop() * 100;
            if ($priceCents <= 0 || $originalPriceCents <= 0 || $originalPriceCents % 100 !== 0) {
                throw ValidationException::withMessages(['items' => 'Uno de los precios no es válido.']);
            }
            $subtotalCents = $quantity * $priceCents;
            $totalCents += $subtotalCents;
            $lines[] = compact('product', 'quantity', 'priceCents', 'subtotalCents', 'originalPriceCents', 'discountPercent');
        }
        // La columna Total_Compra es DECIMAL(10,2) y Subtotal es BIGINT.
        if ($totalCents <= 0 || $totalCents > 9999999999) {
            throw ValidationException::withMessages(['items' => 'El importe supera los límites del pedido.']);
        }
        return [$lines, $totalCents];
    }

    public function prepare(Request $request)
    {
        $this->cliente($request);
        $input = $request->validate(['items' => ['required', 'string', 'max:7000']]);
        $items = $this->parseItems($input['items']);
        $this->describe($items);
        $request->session()->put('eleven_order_items', $items);
        $request->session()->put('eleven_order_nonce', (string) Str::uuid());
        return redirect()->route('orders.checkout');
    }

    public function checkout(Request $request)
    {
        $this->cliente($request);
        $items = $request->session()->get('eleven_order_items');
        if (!is_array($items) || !$items) {
            return redirect()->route('products.index')->with('order_error', 'Primero selecciona artículos de tu lista.');
        }
        try {
            [$lines, $totalCents] = $this->describe($items);
        } catch (ValidationException $e) {
            return redirect()->route('products.index')->withErrors($e->errors());
        }
        return view('orders.checkout', compact('lines', 'totalCents'));
    }

    public function confirm(Request $request)
    {
        $this->cliente($request);
        $data = $request->validate([
            'nonce' => ['required', 'uuid'],
            'medio_pago' => ['required', 'in:tarjeta,transferencia,efectivo'],
            'formato_validado' => ['required', 'in:validada'],
            'confirmacion_pedido' => ['accepted'],
        ], [
            'medio_pago.in' => 'Selecciona un método de pago válido.',
            'confirmacion_pedido.accepted' => 'Confirma que has revisado el pedido y que eres mayor de edad.',
        ]);
        $items = $request->session()->get('eleven_order_items');
        $nonce = (string) $request->session()->get('eleven_order_nonce', '');
        if (!is_array($items) || !$items || !hash_equals($nonce, (string) $data['nonce'])) {
            return redirect()->route('products.index')->with('order_error', 'La solicitud ya terminó o expiró. Prepara una nueva selección.');
        }

        // El encabezado y sus detalles forman una sola transacción indivisible.
        // Laravel recalcula los importes y bloquea los artículos antes de insertar.
        $orderId = DB::transaction(function () use ($items, $request, $data) {
            [$lines, $totalCents] = $this->describe($items, true);
            $id = DB::table('compra')->insertGetId([
                'Fecha_Compra' => now()->toDateString(),
                'Total_Compra' => number_format($totalCents / 100, 2, '.', ''),
                'ID_User' => (int) $request->user()->ID_user,
                'Medio_Pago' => $data['medio_pago'],
                'Referencia_Pedido' => 'ELV-'.Str::upper(Str::random(12)),
                'Estado_Pago' => 'Pendiente',
                'Estado_Pedido' => 'Recibido',
                'Estado_Pedido_Actualizado_En' => now('America/Bogota')->format('Y-m-d H:i:s'),
            ]);

            foreach ($lines as $line) {
                $product = $line['product'];
                DB::table('product_compra')->insert([
                    'Cantidad_Por_Product' => $line['quantity'],
                    'Subtotal' => intdiv($line['subtotalCents'], 100),
                    'ID_Product' => (int) $product->ID_Product,
                    'ID_Compra' => (int) $id,
                ]);
                // El trigger original descuenta existencias. Recalcula el estado
                // desde el stock final (el SQL antiguo puede evaluarlo dos veces).
                DB::table('productos')->where('ID_Product', $product->ID_Product)->update([
                    'Estado_Product' => DB::raw('CASE WHEN Stock_Product > 0 THEN 1 ELSE 0 END'),
                ]);
            }
            return $id;
        }, 3);

        $request->session()->forget(['eleven_order_items', 'eleven_order_nonce']);
        return redirect()->route('orders.show', $orderId)
            ->with('order_success', 'Pedido registrado correctamente. El pago está pendiente de confirmación.');
    }

    public function index(Request $request)
    {
        $this->cliente($request);
        $query = Compra::query()->where('ID_User', (int) $request->user()->ID_user)->withCount('items');
        $orders = $query->orderByDesc('ID_Compra')->get();
        return view('orders.index', compact('orders'));
    }

    private function owned(Request $request, Compra $order): Compra
    {
        $this->cliente($request);
        abort_unless((int) $order->ID_User === (int) $request->user()->ID_user, 404);
        // El dump antiguo duplica filas idénticas de product_compra. Evita
        // mostrar esas duplicaciones en recibos de compras históricas.
        $order->load('items.producto');
        $order->setRelation('items', $order->items->unique(fn ($line) =>
            $line->ID_Product.'|'.$line->Cantidad_Por_Product.'|'.$line->Subtotal
        )->values());
        return $order;
    }

    public function show(Request $request, Compra $order)
    {
        $order = $this->owned($request, $order);
        return view('orders.show', compact('order'));
    }

    /** Lectura restringida al dueño para actualizar el seguimiento sin recargar la página. */
    public function status(Request $request, Compra $order)
    {
        $this->cliente($request);
        abort_unless((int) $order->ID_User === (int) $request->user()->ID_user, 404);
        return response()->json([
            'estado' => $order->order_status_label,
            'paso' => $order->order_progress,
            'observacion' => $order->Observacion_Pedido ?: null,
            'actualizado' => $order->Estado_Pedido_Actualizado_En?->format('d/m/Y H:i'),
            'retiro' => 'Retiro en tienda · No hay servicio de domicilio',
        ])->header('Cache-Control', 'private, no-store');
    }

    public function receipt(Request $request, Compra $order)
    {
        $order = $this->owned($request, $order);
        return response()->view('orders.receipt', ['order' => $order, 'user' => $request->user()])
            ->header('Cache-Control', 'private, no-store');
    }
}
