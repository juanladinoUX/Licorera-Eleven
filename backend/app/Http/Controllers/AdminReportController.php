<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\ElevenReportPdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** Reportes administrativos: siempre se derivan de las tablas existentes. */
class AdminReportController extends Controller
{
    public static function bestSellers(array $filters = [], ?int $limit = null): Collection
    {
        $firstDate = DB::table('compra')->min('Fecha_Compra');
        $start = !empty($filters['desde']) ? Carbon::parse($filters['desde']) : ($firstDate ? Carbon::parse($firstDate) : Carbon::today('America/Bogota'));
        $end = !empty($filters['hasta']) ? Carbon::parse($filters['hasta']) : Carbon::today('America/Bogota');
        $periodDays = max(1, $start->startOfDay()->diffInDays($end->endOfDay()) + 1);
        $months = max(1.0, $periodDays / 30.44);
        $query = DB::table('product_compra as pc')
            ->join('compra as c', 'c.ID_Compra', '=', 'pc.ID_Compra')
            ->join('productos as p', 'p.ID_Product', '=', 'pc.ID_Product')
            ->when(!empty($filters['desde']), fn ($q) => $q->whereDate('c.Fecha_Compra', '>=', $filters['desde']))
            ->when(!empty($filters['hasta']), fn ($q) => $q->whereDate('c.Fecha_Compra', '<=', $filters['hasta']))
            ->selectRaw('p.ID_Product AS product_id, p.Nombre_Product AS product_name, SUM(pc.Cantidad_Por_Product) AS units, COUNT(DISTINCT pc.ID_Compra) AS order_count, SUM(pc.Subtotal) AS revenue, MAX(c.Fecha_Compra) AS last_order')
            ->groupBy('p.ID_Product', 'p.Nombre_Product')
            ->orderByDesc('units')
            ->orderBy('p.Nombre_Product');
        if ($limit) $query->limit($limit);
        return $query->get()->map(function ($row) use ($months) {
            $row->units = (int) $row->units;
            $row->order_count = (int) $row->order_count;
            $row->revenue = (float) $row->revenue;
            $row->orders_per_month = round($row->order_count / $months, 2);
            return $row;
        });
    }

    public static function inventory(): Collection
    {
        return Product::query()->orderBy('Nombre_Product')->get();
    }

    private function filters(Request $request): array
    {
        return $request->validate([
            'desde' => ['nullable', 'date_format:Y-m-d'],
            'hasta' => array_filter(['nullable', 'date_format:Y-m-d', $request->filled('desde') ? 'after_or_equal:desde' : null]),
        ]);
    }

    private static function escapeSpreadsheet($value): string
    {
        $text = (string) ($value ?? '');
        return preg_match('/^[\s]*[=+\-@]/u', $text) ? "'".$text : $text;
    }

    private function streamCsv(string $name, array $header, callable $rows)
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $handle = fopen('php://output', 'wb');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $header, ';');
            foreach ($rows() as $row) fputcsv($handle, array_map(self::escapeSpreadsheet(...), $row), ';');
            fclose($handle);
        }, $name.'_'.now()->format('Ymd_His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function bestSellersCsv(Request $request)
    {
        $filters = $this->filters($request);
        return $this->streamCsv('eleven_productos_mas_vendidos',
            ['ID producto', 'Nombre', 'Unidades registradas', 'Pedidos diferentes', 'Pedidos/mes aprox.', 'Ingresos asociados COP', 'Último pedido'],
            fn () => self::bestSellers($filters)->map(fn ($r) => [
                $r->product_id, $r->product_name, $r->units, $r->order_count,
                number_format($r->orders_per_month, 2, '.', ''), number_format($r->revenue, 2, '.', ''), $r->last_order,
            ])
        );
    }

    public function bestSellersPdf(Request $request)
    {
        $filters = $this->filters($request);
        $sales = self::bestSellers($filters);
        $rows = $sales->map(fn ($r) => [
            '#'.$r->product_id, $r->product_name, (string)$r->units, (string)$r->order_count,
            number_format($r->orders_per_month, 2, ',', '.'), '$'.number_format($r->revenue, 0, ',', '.'),
            $r->last_order ? Carbon::parse($r->last_order)->format('d/m/Y') : '-',
        ])->all();
        return $this->pdf('Productos más vendidos', 'Período: '.($filters['desde'] ?? 'Histórico').' a '.($filters['hasta'] ?? 'Hoy'), [
            ['label' => 'ID', 'width' => 39], ['label' => 'Producto', 'width' => 138],
            ['label' => 'Unidades', 'width' => 52], ['label' => 'Pedidos', 'width' => 52],
            ['label' => 'Pedidos/mes', 'width' => 58], ['label' => 'Ingresos', 'width' => 97],
            ['label' => 'Último', 'width' => 64],
        ], $rows, ['Productos: '.$sales->count(), 'Unidades: '.$sales->sum('units')], 'eleven_mas_vendidos');
    }

    public function inventoryCsv()
    {
        return $this->streamCsv('eleven_inventario',
            ['ID', 'Producto', 'Stock actual', 'Stock mínimo', 'Estado de inventario', 'Estado del producto', 'Precio lista COP', 'Valor stock COP'],
            fn () => self::inventory()->map(fn ($p) => [
                $p->ID_Product, $p->Nombre_Product, $p->Stock_Product, $p->Stock_Minimo,
                $p->Stock_Product <= 0 ? 'Agotado' : ($p->hasLowStock() ? 'Bajo mínimo' : 'Disponible'),
                $p->Estado_Product ? 'Activo' : 'Inactivo',
                number_format((float)$p->Valor_Product, 2, '.', ''),
                number_format((float)$p->Valor_Product * (int)$p->Stock_Product, 2, '.', ''),
            ])
        );
    }

    public function inventoryPdf()
    {
        $products = self::inventory();
        $rows = $products->map(fn ($p) => [
            '#'.$p->ID_Product, $p->Nombre_Product, (string)$p->Stock_Product, (string)$p->Stock_Minimo,
            $p->Stock_Product <= 0 ? 'Agotado' : ($p->hasLowStock() ? 'Bajo mínimo' : 'Disponible'),
            '$'.number_format((float)$p->Valor_Product * (int)$p->Stock_Product, 0, ',', '.'),
        ])->all();
        return $this->pdf('Inventario actual', 'Stock y umbral por producto al momento de generar el archivo', [
            ['label' => 'ID', 'width' => 44], ['label' => 'Producto', 'width' => 154],
            ['label' => 'Stock', 'width' => 60], ['label' => 'Mínimo', 'width' => 60],
            ['label' => 'Estado', 'width' => 89], ['label' => 'Valor COP', 'width' => 87],
        ], $rows, [
            'Productos: '.$products->count(), 'Bajo mínimo: '.$products->filter(fn ($p) => $p->hasLowStock())->count(),
            'Valor lista: $'.number_format($products->sum(fn ($p) => (float)$p->Valor_Product * (int)$p->Stock_Product), 0, ',', '.'),
        ], 'eleven_inventario');
    }

    private function pdf(string $title, string $description, array $columns, array $rows, array $summary, string $filename)
    {
        $pdf = ElevenReportPdf::build($title, $description, $columns, $rows, $summary);
        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'_'.now()->format('Ymd_His').'.pdf"',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
