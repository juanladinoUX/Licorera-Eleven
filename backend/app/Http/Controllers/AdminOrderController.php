<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Seguimiento interno de pedidos, sin domicilios ni aprobación de pagos. */
class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'desde' => ['nullable', 'date_format:Y-m-d'],
            'hasta' => array_filter(['nullable', 'date_format:Y-m-d', $request->filled('desde') ? 'after_or_equal:desde' : null]),
            'estado' => ['nullable', Rule::in(array_merge(Compra::ORDER_STATES, ['Sin seguimiento']))],
            'cliente' => ['nullable', 'string', 'max:100'],
        ]);
        $orders = Compra::query()->with('usuario')->withCount('items')
            ->when($filters['desde'] ?? null, fn ($q, $v) => $q->whereDate('Fecha_Compra', '>=', $v))
            ->when($filters['hasta'] ?? null, fn ($q, $v) => $q->whereDate('Fecha_Compra', '<=', $v))
            ->when($filters['estado'] ?? null, function ($q, $v) {
                $v === 'Sin seguimiento' ? $q->whereNull('Estado_Pedido') : $q->where('Estado_Pedido', $v);
            })
            ->when($filters['cliente'] ?? null, function ($q, $v) {
                // Escapar comodines para buscar texto literal.
                $v = str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], trim($v));
                $q->whereHas('usuario', fn ($u) => $u->where(function ($sub) use ($v) {
                    $sub->where('Nombre', 'like', '%'.$v.'%')
                        ->orWhere('Apellido', 'like', '%'.$v.'%')
                        ->orWhere('Correo', 'like', '%'.$v.'%')
                        ->orWhere('N_Documento', 'like', '%'.$v.'%');
                }));
            })
            ->orderByDesc('Fecha_Compra')->orderByDesc('ID_Compra')->get();
        return view('admin.orders.index', compact('orders', 'filters'));
    }

    public function show(Compra $order)
    {
        $order->load(['usuario', 'items.producto']);
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Compra $order)
    {
        $data = $request->validate([
            'estado' => ['required', Rule::in(Compra::ORDER_STATES)],
            'observacion' => ['nullable', 'string', 'max:400'],
        ]);
        $transitions = [
            'Sin seguimiento' => ['Recibido', 'Incidencia'],
            'Recibido' => ['En preparación', 'Incidencia'],
            'En preparación' => ['Listo para recoger', 'Incidencia'],
            'Listo para recoger' => ['Retirado', 'Incidencia'],
            'Incidencia' => ['Recibido', 'En preparación'],
            'Retirado' => [],
        ];
        DB::transaction(function () use ($order, $data, $request, $transitions) {
            $locked = Compra::query()->whereKey($order->getKey())->lockForUpdate()->firstOrFail();
            $old = $locked->order_status_label;
            $next = $data['estado'];
            if ($old !== $next && !in_array($next, $transitions[$old] ?? [], true)) {
                throw ValidationException::withMessages(['estado' => "No se permite cambiar de {$old} a {$next}. Sigue el flujo de preparación."]);
            }
            if ($next === 'Incidencia' && !trim((string) ($data['observacion'] ?? ''))) {
                throw ValidationException::withMessages(['observacion' => 'Explica el motivo de la incidencia.']);
            }
            $locked->Estado_Pedido = $next;
            $locked->Observacion_Pedido = trim((string) ($data['observacion'] ?? '')) ?: null;
            $locked->Estado_Pedido_Actualizado_En = now('America/Bogota');
            $locked->save();
            Log::info('Actualización administrativa del pedido', [
                'pedido' => $locked->ID_Compra, 'admin' => $request->user()->ID_user, 'anterior' => $old, 'nuevo' => $next,
            ]);
        }, 3);
        return redirect()->route('admin.orders.show', $order)->with('success', 'Seguimiento del pedido actualizado.');
    }
}
