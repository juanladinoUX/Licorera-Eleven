<?php

namespace Tests\Unit;

use App\Models\Product;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class ElevenPricingTest extends TestCase
{
    public function test_any_product_can_have_an_admin_discount_preview(): void
    {
        $product = new Product([
            'Nombre_Product' => 'Producto del inventario',
            'Valor_Product' => '12000.00',
            'Descuento_Porcentaje' => 25,
        ]);

        $this->assertSame(25, $product->discountPercent());
        $this->assertSame(9000, $product->discountedPricePreviewCop());
        $this->assertSame(12000, $product->effectivePriceCop());
    }

    public function test_dates_are_inclusive_for_the_admin_preview_in_colombia(): void
    {
        $product = new Product([
            'Nombre_Product' => 'Producto navideño',
            'Valor_Product' => '12000.00',
            'Descuento_Porcentaje' => 25,
            'Descuento_Inicio' => '2026-12-01',
            'Descuento_Fin' => '2026-12-31',
        ]);

        try {
            foreach ([
                '2026-11-30 13:00:00' => 0,
                '2026-12-01 13:00:00' => 25,
                '2026-12-31 13:00:00' => 25,
                '2027-01-01 13:00:00' => 0,
            ] as $now => $expected) {
                Carbon::setTestNow(Carbon::parse($now, 'America/Bogota'));
                $this->assertSame($expected, $product->discountPercent(), $now);
                $this->assertSame($expected ? 9000 : 12000, $product->discountedPricePreviewCop(), $now);
                $this->assertSame(12000, $product->effectivePriceCop(), $now);
            }
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_invalid_percentage_is_not_applied_to_preview(): void
    {
        $product = new Product([
            'Nombre_Product' => 'Producto',
            'Valor_Product' => '10000.00',
            'Descuento_Porcentaje' => 120,
        ]);

        $this->assertSame(0, $product->discountPercent());
        $this->assertSame(10000, $product->discountedPricePreviewCop());
    }
}
