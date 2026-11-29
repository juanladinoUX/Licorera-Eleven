<?php

namespace Tests\Unit;

use App\Models\Product;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class ElevenPricingTest extends TestCase
{
    public function test_discount_applies_to_non_alcoholic_product(): void
    {
        $product = new Product([
            'Nombre_Product' => 'Soda de Limon Eleven 0.0',
            'Valor_Product' => '12000.00',
            'Es_Sin_Alcohol' => 1,
            'Descuento_Porcentaje' => 25,
        ]);

        $this->assertSame('Sin alcohol', $product->category);
        $this->assertSame(25, $product->discountPercent());
        $this->assertSame(9000, $product->effectivePriceCop());
    }

    public function test_christmas_promotion_only_applies_between_inclusive_dates(): void
    {
        $product = new Product([
            'Nombre_Product' => 'Soda de Limon Eleven 0.0',
            'Valor_Product' => '12000.00',
            'Es_Sin_Alcohol' => 1,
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
                $this->assertSame($expected ? 9000 : 12000, $product->effectivePriceCop(), $now);
            }
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_discount_never_applies_to_other_products(): void
    {
        $product = new Product([
            'Nombre_Product' => 'Bebida no marcada',
            'Valor_Product' => '12000.00',
            'Es_Sin_Alcohol' => 0,
            'Descuento_Porcentaje' => 25,
        ]);

        $this->assertSame(0, $product->discountPercent());
        $this->assertSame(12000, $product->effectivePriceCop());
    }

    public function test_discount_above_limit_is_ignored(): void
    {
        $product = new Product([
            'Nombre_Product' => 'Jugo',
            'Valor_Product' => '10000.00',
            'Es_Sin_Alcohol' => 1,
            'Descuento_Porcentaje' => 120,
        ]);
        $this->assertSame(0, $product->discountPercent());
        $this->assertSame(10000, $product->effectivePriceCop());
    }
}
