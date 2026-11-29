<?php

namespace App\Http\Controllers;

use App\Models\Compra;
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

        return view('admin.dashboard', [
            'products' => Product::query()->orderByDesc('ID_Product')->limit(30)->get(),
            'users' => User::query()->orderByDesc('ID_user')->limit(30)->get(),
            'orders' => (clone $query)->with('usuario')->orderByDesc('Fecha_Compra')->orderByDesc('ID_Compra')->limit(25)->get(),
            'totalSales' => $total,
            'purchaseCount' => $purchaseCount,
            'avgSale' => $purchaseCount > 0 ? $total / $purchaseCount : 0,
            'productCount' => Product::count(),
            'userCount' => User::count(),
            'activeUsers' => User::where('estado', 1)->count(),
            'activeProducts' => Product::where('Estado_Product', 1)->count(),
            'lowStock' => Product::where('Stock_Product', '<=', 5)->count(),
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
            fputcsv($out, ['ID compra','Fecha','ID usuario','Nombre usuario','Correo usuario','Total COP'], ';');
            foreach ($this->purchaseQuery($filters)->with('usuario')->orderBy('ID_Compra')->cursor() as $order) {
                fputcsv($out, [
                    $order->ID_Compra,
                    $order->Fecha_Compra?->format('Y-m-d'),
                    $order->ID_User,
                    $this->excelCell(trim(($order->usuario?->Nombre ?? '').' '.($order->usuario?->Apellido ?? ''))),
                    $this->excelCell($order->usuario?->Correo ?? ''),
                    number_format((float) $order->Total_Compra, 2, '.', ''),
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
}
