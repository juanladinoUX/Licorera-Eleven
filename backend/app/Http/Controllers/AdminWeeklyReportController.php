<?php

namespace App\Http\Controllers;

use App\Support\ElevenReportPdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Corte por semana calendario colombiana: lunes a domingo, sin tareas programadas. */
class AdminWeeklyReportController extends Controller
{
    private function report(Request $request): array
    {
        $data = $request->validate(['semana' => ['nullable', 'date_format:Y-m-d']]);
        $anchor = Carbon::parse($data['semana'] ?? Carbon::today('America/Bogota')->toDateString(), 'America/Bogota');
        $start = $anchor->copy()->startOfWeek(Carbon::MONDAY)->format('Y-m-d');
        $end = $anchor->copy()->endOfWeek(Carbon::SUNDAY)->format('Y-m-d');
        $today = Carbon::today('America/Bogota');
        $limitDate = $today->copy()->addDays(30);

        $weeklySales = DB::table('product_compra as pc')
            ->join('compra as c', 'c.ID_Compra', '=', 'pc.ID_Compra')
            ->whereBetween('c.Fecha_Compra', [$start, $end])
            ->groupBy('pc.ID_Product')
            ->selectRaw('pc.ID_Product AS id_producto, SUM(pc.Cantidad_Por_Product) AS unidades, COUNT(DISTINCT pc.ID_Compra) AS pedidos, SUM(pc.Subtotal) AS valor_registrado');

        $products = DB::table('productos as p')
            ->leftJoinSub($weeklySales, 's', 's.id_producto', '=', 'p.ID_Product')
            ->select('p.ID_Product', 'p.Nombre_Product', 'p.Foto_Product', 'p.Stock_Product', 'p.Stock_Minimo', 'p.Valor_Product', 'p.Fecha_Vencimiento')
            ->selectRaw('COALESCE(s.unidades, 0) AS unidades, COALESCE(s.pedidos, 0) AS pedidos, COALESCE(s.valor_registrado, 0) AS valor_registrado')
            ->orderBy('p.Nombre_Product')->get()->map(function ($row) use ($today, $limitDate) {
                $row->unidades = (int) $row->unidades;
                $row->pedidos = (int) $row->pedidos;
                $row->valor_registrado = (float) $row->valor_registrado;
                $row->valor_inventario = max(0, (int) $row->Stock_Product) * (float) $row->Valor_Product;
                $imageName = basename(str_replace('\\', '/', (string) ($row->Foto_Product ?? '')));
                $row->image_url = $imageName !== '' && is_file(public_path('imgs/'.$imageName)) ? asset('imgs/'.$imageName) : asset('imgs/catalogo-placeholder.svg');
                $row->vencimiento = 'Sin fecha registrada';
                if ($row->Fecha_Vencimiento && (int) $row->Stock_Product > 0) {
                    $expiry = Carbon::parse($row->Fecha_Vencimiento, 'America/Bogota');
                    if ($expiry->lt($today)) $row->vencimiento = 'Vencido';
                    elseif ($expiry->lte($limitDate)) $row->vencimiento = 'Próximo a vencer';
                    else $row->vencimiento = 'En fecha';
                } elseif ($row->Fecha_Vencimiento) {
                    $row->vencimiento = 'Sin existencias';
                }
                return $row;
            });

        $top = $products->filter(fn ($r) => $r->unidades > 0)->sortByDesc('unidades')->take(10)->values();
        // Menor rotación incluye explícitamente artículos sin pedidos durante la semana.
        $slow = $products->sortBy([['unidades', 'asc'], ['Stock_Product', 'desc']])->take(10)->values();
        $expiring = $products->filter(fn ($r) => in_array($r->vencimiento, ['Vencido', 'Próximo a vencer'], true))
            ->sortBy('Fecha_Vencimiento')->values();
        $inventoryValue = $products->sum('valor_inventario');
        $weeklyOrders = DB::table('compra')->whereBetween('Fecha_Compra', [$start, $end])->count();
        return compact('start', 'end', 'products', 'top', 'slow', 'expiring', 'inventoryValue', 'weeklyOrders');
    }

    public function index(Request $request)
    {
        return view('admin.reports.weekly', $this->report($request));
    }

    private function csvValue($value): string
    {
        $s = (string) ($value ?? '');
        return preg_match('/^\s*[=+\-@]/u', $s) ? "'".$s : $s;
    }

    public function csv(Request $request)
    {
        $report = $this->report($request);
        return response()->streamDownload(function () use ($report) {
            $handle = fopen('php://output', 'wb');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Producto ID', 'Producto', 'Semana inicio', 'Semana fin', 'Unidades semana', 'Pedidos semana', 'Importe registrado COP', 'Stock actual', 'Stock mínimo', 'Valor inventario COP', 'Fecha vencimiento', 'Alerta vencimiento'], ';');
            foreach ($report['products'] as $p) {
                fputcsv($handle, array_map($this->csvValue(...), [
                    $p->ID_Product, $p->Nombre_Product, $report['start'], $report['end'], $p->unidades, $p->pedidos,
                    number_format($p->valor_registrado, 2, '.', ''), $p->Stock_Product, $p->Stock_Minimo,
                    number_format($p->valor_inventario, 2, '.', ''), $p->Fecha_Vencimiento, $p->vencimiento,
                ]), ';');
            }
            fclose($handle);
        }, 'eleven_reporte_semanal_'.$report['start'].'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'private, no-store',
        ]);
    }

    public function pdf(Request $request)
    {
        $report = $this->report($request);
        $rows = $report['products']->sortByDesc('unidades')->map(fn ($p) => [
            '#'.$p->ID_Product, $p->Nombre_Product, $p->unidades, $p->pedidos,
            $p->Stock_Product, '$'.number_format($p->valor_inventario, 0, ',', '.'),
            $p->Fecha_Vencimiento ?: '-', $p->vencimiento,
        ])->values()->all();
        $pdf = ElevenReportPdf::build('Reporte semanal', 'Pedidos: '.$report['start'].' a '.$report['end'].' · Inventario al momento de consulta', [
            ['label' => 'ID', 'width' => 34], ['label' => 'Producto', 'width' => 116],
            ['label' => 'Uds.', 'width' => 35], ['label' => 'Ped.', 'width' => 35],
            ['label' => 'Stock', 'width' => 39], ['label' => 'Valor stock', 'width' => 79],
            ['label' => 'Vence', 'width' => 72], ['label' => 'Alerta', 'width' => 87],
        ], $rows, [
            'Pedidos: '.$report['weeklyOrders'],
            'Valor stock: $'.number_format($report['inventoryValue'], 0, ',', '.'),
            'Vencimientos: '.$report['expiring']->count(),
        ]);
        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="eleven_reporte_semanal_'.$report['start'].'.pdf"',
            'Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
