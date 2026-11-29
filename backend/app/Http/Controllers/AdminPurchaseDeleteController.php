<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/** Borrado excepcional, irreversible y exclusivamente administrativo. */
class AdminPurchaseDeleteController extends Controller
{
    public function destroy(Request $request, int $purchase)
    {
        abort_unless($request->user()?->isAdmin(), 403);
        $data = $request->validate([
            'Motivo' => ['required', 'string', 'min:15', 'max:255'],
            'texto_confirmacion' => ['required', 'string'],
            'password' => ['required', 'string'],
            'confirmar_eliminacion' => ['accepted'],
        ], [
            'Motivo.min' => 'Explica en al menos 15 caracteres por qué es imprescindible eliminar esta compra.',
            'confirmar_eliminacion.accepted' => 'Debes confirmar el carácter irreversible del borrado.',
        ]);

        if (!hash_equals('ELIMINAR #'.$purchase, trim($data['texto_confirmacion']))) {
            throw ValidationException::withMessages(['venta' => 'Escribe exactamente ELIMINAR #'.$purchase.' para autorizar el borrado.']);
        }
        $stored = (string) $request->user()->getAuthPassword();
        if (!Hash::check($data['password'], $stored)) {
            throw ValidationException::withMessages(['venta' => 'La contraseña del administrador es incorrecta.']);
        }

        DB::transaction(function () use ($purchase) {
            $order = DB::table('compra')->where('ID_Compra', $purchase)->lockForUpdate()->first();
            if (!$order) abort(404);
            $lines = DB::table('product_compra')->where('ID_Compra', $purchase)
                ->orderBy('ID_Product')->lockForUpdate()->get();
            if ($lines->isEmpty()) {
                throw ValidationException::withMessages(['venta' => 'No se puede borrar: la compra no tiene detalles verificables.']);
            }
            // El SQL legado tiene inconsistencias. Rechazar compras dudosas en vez
            // de devolver existencias arbitrarias o perderlas silenciosamente.
            if ($lines->pluck('ID_Product')->unique()->count() !== $lines->count()) {
                throw ValidationException::withMessages(['venta' => 'Esta compra contiene líneas repetidas: requiere revisión manual antes del borrado.']);
            }
            $sum = 0;
            foreach ($lines as $line) {
                if (!is_numeric($line->Cantidad_Por_Product) || (int) $line->Cantidad_Por_Product <= 0 ||
                    !is_numeric($line->Subtotal) || (float) $line->Subtotal <= 0) {
                    throw ValidationException::withMessages(['venta' => 'Hay datos inválidos en los detalles. No se borró nada.']);
                }
                $sum += (float) $line->Subtotal;
            }
            if (abs($sum - (float) $order->Total_Compra) > .01) {
                throw ValidationException::withMessages(['venta' => 'El detalle no coincide con compra.Total_Compra; se requiere revisión manual.']);
            }
            foreach ($lines as $line) {
                $product = DB::table('productos')->where('ID_Product', $line->ID_Product)
                    ->lockForUpdate()->first();
                if (!$product) {
                    throw ValidationException::withMessages(['venta' => 'Un producto no existe. Se requiere revisión manual.']);
                }
                $stock = (int) $product->Stock_Product + (int) $line->Cantidad_Por_Product;
                if ($stock > 2147483647) {
                    throw ValidationException::withMessages(['venta' => 'El inventario no permite restituir tantas unidades.']);
                }
                // Restaurar stock sin reactivar productos deshabilitados manualmente.
                DB::table('productos')->where('ID_Product', $product->ID_Product)->update(['Stock_Product' => $stock]);
            }
            // El trigger legado solo se ejecuta en INSERT. Aquí los detalles se
            // borran explícitamente antes del encabezado en una única transacción.
            DB::table('product_compra')->where('ID_Compra', $purchase)->delete();
            DB::table('compra')->where('ID_Compra', $purchase)->delete();
        }, 3);

        // Registro de auditoría en storage/logs (sin crear tabla adicional).
        Log::notice('Eliminacion excepcional de compra', [
            'compra_id' => $purchase,
            'admin_id' => (int) $request->user()->ID_user,
            'motivo' => trim($data['Motivo']),
        ]);

        return redirect()->route('admin.dashboard', ['panel' => 'ventas'])
            ->with('success', 'Compra #'.$purchase.' y sus detalles eliminados de forma excepcional. Inventario restituido. Acción irreversible.');
    }
}
