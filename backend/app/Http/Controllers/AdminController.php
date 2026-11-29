<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Receta;
use App\Support\ElevenReportPdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    private function filters(Request $request): array
    {
        return $request->validate([
            'desde' => ['nullable','date_format:Y-m-d'],
            'hasta' => array_filter(['nullable','date_format:Y-m-d', $request->filled('desde') ? 'after_or_equal:desde' : null]),
        ]);
    }

    private function purchaseQuery(array $filters)
    {
        return Compra::query()
            ->when(!empty($filters['desde']), fn ($q) => $q->whereDate('Fecha_Compra', '>=', $filters['desde']))
            ->when(!empty($filters['hasta']), fn ($q) => $q->whereDate('Fecha_Compra', '<=', $filters['hasta']));
    }

    public function dashboard(Request $request)
    {
        $filters = $this->filters($request);
        $query = $this->purchaseQuery($filters);
        $allOrders = $this->purchaseQuery($filters)->with('usuario');
        $total = (float) (clone $query)->sum('Total_Compra');
        $purchaseCount = (clone $query)->count();
        $latestSaleDate = (clone $query)->max('Fecha_Compra');
        $endMonth = $latestSaleDate ? Carbon::parse($latestSaleDate)->startOfMonth() : now()->startOfMonth();
        $firstMonth = $endMonth->copy()->subMonths(7);

        $monthly = (clone $query)
            ->whereDate('Fecha_Compra', '>=', $firstMonth->format('Y-m-d'))
            ->whereDate('Fecha_Compra', '<=', $endMonth->copy()->endOfMonth()->format('Y-m-d'))
            ->selectRaw("DATE_FORMAT(Fecha_Compra, '%Y-%m') AS periodo, SUM(Total_Compra) AS total, COUNT(*) AS cantidad")
            ->groupBy('periodo')
            ->orderBy('periodo')
            ->get()->keyBy('periodo');

        $chart = collect(range(0, 7))->map(function ($offset) use ($firstMonth, $monthly) {
            $month = $firstMonth->copy()->addMonths($offset);
            $key = $month->format('Y-m');
            return [
                'label' => $month->translatedFormat('M Y'),
                'key' => $key,
                'revenue' => (float) ($monthly->get($key)?->total ?? 0),
                'count' => (int) ($monthly->get($key)?->cantidad ?? 0),
            ];
        });
        $maxRevenue = max(1, (float) $chart->max('revenue'));

        $recipesReady = Schema::hasTable('recetas');
        $lowStockProducts = Product::query()->whereColumn('Stock_Product', '<', 'Stock_Minimo')->orderBy('Stock_Product')->orderBy('ID_Product')->get();
        $bestsellers = AdminReportController::bestSellers($filters, 15);
        $countQuery = DB::table('compra')->select('ID_User')->selectRaw('COUNT(*) AS cantidad');
        $purchasesByUser = $countQuery->groupBy('ID_User')->pluck('cantidad', 'ID_User');
        // Los CRUD cargan todos los registros: el administrador debe poder gestionar todo el catálogo y las cuentas.
        $users = User::query()->orderByDesc('ID_user')->get();
        $tiposClientes = $users->pluck('ID_user')->mapWithKeys(function ($id) use ($purchasesByUser) {
            $count = (int) ($purchasesByUser[$id] ?? 0);
            return [$id => $count === 0 ? 'Nuevo' : ($count <= 2 ? 'Ocasional' : ($count <= 5 ? 'Habitual' : 'Frecuente'))];
        })->all();
        return view('admin.dashboard', [
            'recipesReady' => $recipesReady,
            'recipes' => $recipesReady ? Receta::orderByDesc('ID_Receta')->get() : collect(),
            'products' => Product::query()->orderByDesc('ID_Product')->get(),
            'users' => $users,
            'tiposClientes' => $tiposClientes,
            'orders' => $allOrders->orderByDesc('Fecha_Compra')->orderByDesc('ID_Compra')->get(),
            'totalSales' => $total,
            'purchaseCount' => $purchaseCount,
            'avgSale' => $purchaseCount > 0 ? $total / $purchaseCount : 0,
            'productCount' => Product::count(),
            'userCount' => User::count(),
            'activeUsers' => User::where('estado', 1)->count(),
            'activeProducts' => Product::where('Estado_Product', 1)->count(),
            'lowStock' => $lowStockProducts->count(),
            'lowStockProducts' => $lowStockProducts,
            'bestsellers' => $bestsellers,
            'inventoryPreview' => Product::orderBy('Stock_Product')->orderBy('Nombre_Product')->get(),
            'inventoryValue' => (float) (DB::table('productos')->selectRaw('COALESCE(SUM(Stock_Product * Valor_Product), 0) AS total')->first()?->total ?? 0),
            'chart' => $chart,
            'maxRevenue' => $maxRevenue,
            'filters' => $filters,
            'latestSaleDate' => $latestSaleDate,
        ]);
    }

    private function excelCell($value): string
    {
        $text = (string) ($value ?? '');
        // Avoid Excel formula injection in user-controlled exports.
        return preg_match('/^[\s]*[=+\-@]/u', $text) ? "'".$text : $text;
    }

    public function exportPurchases(Request $request)
    {
        $filters = $this->filters($request);
        $filename = 'eleven_historial_compras_'.now()->format('Ymd_His').'.csv';
        return response()->streamDownload(function () use ($filters) {
            $out = fopen('php://output', 'wb');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID compra','Fecha','ID usuario','Nombre usuario','Correo usuario','Total COP','Método de pago','Referencia','Estado del pago'], ';');
            foreach ($this->purchaseQuery($filters)->with('usuario')->orderBy('ID_Compra')->cursor() as $order) {
                fputcsv($out, [
                    $order->ID_Compra,
                    $order->Fecha_Compra?->format('Y-m-d'),
                    $order->ID_User,
                    $this->excelCell(trim(($order->usuario?->Nombre ?? '').' '.($order->usuario?->Apellido ?? ''))),
                    $this->excelCell($order->usuario?->Correo ?? ''),
                    number_format((float) $order->Total_Compra, 2, '.', ''),
                    $order->payment_method_label,
                    $this->excelCell($order->Referencia_Pedido ?? ''),
                    $order->payment_status_label,
                ], ';');
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'no-store']);
    }

    public function exportUsers()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output','wb');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID','Nombre','Apellido','Documento','Correo','Rol','Estado'], ';');
            foreach (User::orderBy('ID_user')->cursor() as $user) {
                fputcsv($out, [
                    $user->ID_user,
                    $this->excelCell($user->Nombre),
                    $this->excelCell($user->Apellido),
                    $this->excelCell($user->N_Documento),
                    $this->excelCell($user->Correo),
                    $user->Rol_User,
                    $user->estado ? 'Activo':'Inactivo',
                ], ';');
            }
            fclose($out);
        }, 'eleven_usuarios_'.now()->format('Ymd_His').'.csv', ['Content-Type'=>'text/csv; charset=UTF-8','Cache-Control'=>'no-store']);
    }

    /** PDF de compras: exactamente el mismo intervalo que el CSV y el dashboard. */
    public function exportPurchasesPdf(Request $request)
    {
        $filters = $this->filters($request);
        $orders = $this->purchaseQuery($filters)->with('usuario')->orderBy('ID_Compra')->get();
        $rows = $orders->map(fn ($o) => [
            '#'.$o->ID_Compra,
            $o->Fecha_Compra?->format('d/m/Y') ?? '-',
            trim(($o->usuario?->Nombre ?? 'Sin usuario').' '.($o->usuario?->Apellido ?? '')),
            $o->usuario?->Correo ?? '-',
            '$'.number_format((float) $o->Total_Compra, 0, ',', '.'),
            $o->payment_method_label,
        ])->all();
        $period = ($filters['desde'] ?? 'Inicio').' a '.($filters['hasta'] ?? 'Hoy');
        $pdf = ElevenReportPdf::build('Compras registradas', 'Datos de la tabla compra · Periodo: '.$period, [
            ['label'=>'ID','width'=>34], ['label'=>'Fecha','width'=>61], ['label'=>'Usuario','width'=>112],
            ['label'=>'Correo','width'=>143], ['label'=>'Valor COP','width'=>80], ['label'=>'Medio','width'=>69],
        ], $rows, [
            'Compras: '.$orders->count(),
            'Total registrado: $'.number_format((float)$orders->sum('Total_Compra'),0,',','.'),
        ]);
        return response($pdf, 200, [
            'Content-Type'=>'application/pdf',
            'Content-Disposition'=>'attachment; filename="eleven_reporte_compras_'.now()->format('Ymd_His').'.pdf"',
            'Cache-Control'=>'no-store, private',
            'X-Content-Type-Options'=>'nosniff',
        ]);
    }

    /** El reporte de usuarios evita exportar números de documento. */
    public function exportUsersPdf()
    {
        $users = User::orderBy('ID_user')->get();
        $rows = $users->map(fn ($u) => [
            '#'.$u->ID_user, trim($u->Nombre.' '.$u->Apellido), $u->Correo,
            $u->Rol_User, $u->estado ? 'Activo' : 'Inactivo',
        ])->all();
        $pdf = ElevenReportPdf::build('Usuarios registrados', 'Relación de cuentas de usuario · Acceso administrativo', [
            ['label'=>'ID','width'=>43], ['label'=>'Nombre completo','width'=>150],
            ['label'=>'Correo','width'=>156], ['label'=>'Rol','width'=>65], ['label'=>'Estado','width'=>85],
        ], $rows, [
            'Usuarios: '.$users->count(),
            'Activos: '.$users->where('estado', true)->count(),
        ]);
        return response($pdf, 200, [
            'Content-Type'=>'application/pdf',
            'Content-Disposition'=>'attachment; filename="eleven_reporte_usuarios_'.now()->format('Ymd_His').'.pdf"',
            'Cache-Control'=>'no-store, private',
            'X-Content-Type-Options'=>'nosniff',
        ]);
    }
}
