<?php

namespace Tests\Unit;

use Formaku\Cms\Services\OfferCalculator;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Expected amounts were worked out by hand, not copied from the calculator. */
class OfferCalculatorTest extends TestCase
{
    public function test_half_a_cent_rounds_up_on_a_line_and_on_vat(): void
    {
        // 1.5 x 99.99 = 149.985
        $line = $this->calculate([$this->item('1.5', 9999, null)]);
        $this->assertSame([['net_cents' => 14999]], $line['lines']);

        // 5% of 0.50 = 0.025
        $this->assertSame(3, $this->calculate([$this->item(1, 50, 5)])['vat_cents']);
        // 5% of 0.49 = 0.0245
        $this->assertSame(2, $this->calculate([$this->item(1, 49, 5)])['vat_cents']);
        // 0.001 x 4.99 = 0.00499
        $this->assertSame(0, $this->calculate([$this->item('0.001', 499, 23)])['net_cents']);
    }

    public function test_vat_is_rounded_once_per_rate(): void
    {
        // 23% of 0.99 = 0.2277. Rounding each line first would give 3 x 0.08 = 0.24.
        $result = $this->calculate(array_fill(0, 3, $this->item(1, 33, '23')));

        $this->assertSame([['rate' => '23', 'net_cents' => 99, 'vat_cents' => 23, 'gross_cents' => 122]], $result['vat']);
        $this->assertSame([99, 23, 122], [$result['net_cents'], $result['vat_cents'], $result['gross_cents']]);
    }

    public function test_percent_discount_is_split_between_rates_without_losing_a_cent(): void
    {
        // 10% of 1483.33 = 148.33, split as 100.00 + 33.33 + 10.00 + 5.00.
        $result = $this->calculate([
            $this->item(1, 5000, null),
            $this->item(1, 33333, '8'),
            $this->item(2, 50000, '23.00'),
            $this->item(1, 10000, '0'),
        ], ['type' => 'percent', 'value' => '10']);

        $this->assertSame([
            'lines' => [['net_cents' => 5000], ['net_cents' => 33333], ['net_cents' => 100000], ['net_cents' => 10000]],
            'subtotal_cents' => 148333,
            'discount_cents' => 14833,
            'vat' => [
                ['rate' => '23', 'net_cents' => 90000, 'vat_cents' => 20700, 'gross_cents' => 110700],
                ['rate' => '8', 'net_cents' => 30000, 'vat_cents' => 2400, 'gross_cents' => 32400],
                ['rate' => '0', 'net_cents' => 9000, 'vat_cents' => 0, 'gross_cents' => 9000],
                ['rate' => null, 'net_cents' => 4500, 'vat_cents' => 0, 'gross_cents' => 4500],
            ],
            'net_cents' => 133500,
            'vat_cents' => 23100,
            'gross_cents' => 156600,
        ], $result);
    }

    public function test_amount_discount_gives_an_odd_cent_to_the_higher_rate(): void
    {
        $result = $this->calculate([$this->item(1, 1000, '8'), $this->item(1, 1000, '23')], ['type' => 'amount', 'value' => 101]);

        $this->assertSame([949, 950], array_column($result['vat'], 'net_cents'));
        // 23% of 9.49 = 2.1827, 8% of 9.50 = 0.76
        $this->assertSame([218, 76], array_column($result['vat'], 'vat_cents'));
        $this->assertSame(1899 + 294, $result['gross_cents']);
    }

    public function test_full_discount_empty_and_free_offers_come_to_zero(): void
    {
        $full = $this->calculate([$this->item(3, 3333, '23'), $this->item(1, 1, '5.5')], ['type' => 'percent', 'value' => 100]);
        $this->assertSame(10000, $full['discount_cents']);
        $this->assertSame(['23', '5.5'], array_column($full['vat'], 'rate'));
        $this->assertSame(0, $full['gross_cents']);

        $empty = $this->calculate([], ['type' => 'percent', 'value' => 10]);
        $this->assertSame([[], [], 0], [$empty['lines'], $empty['vat'], $empty['gross_cents']]);

        $this->assertSame(0, $this->calculate([$this->item(1, 0, '23')], ['type' => 'percent', 'value' => 10])['gross_cents']);
    }

    public function test_the_highest_total_does_not_overflow(): void
    {
        $max = OfferCalculator::MAX_NET_CENTS;
        $result = $this->calculate(
            [$this->item(1, intdiv($max, 2), '100'), $this->item(1, intdiv($max, 2), '23')],
            ['type' => 'amount', 'value' => $max - 1],
        );

        $this->assertSame([0, 1], array_column($result['vat'], 'net_cents'));
        $this->assertSame($max * 2, $this->calculate([$this->item(1, $max, '100')])['gross_cents']);
    }

    #[DataProvider('invalidOffers')]
    public function test_invalid_values_name_the_field(string $field, array $items, ?array $discount = null): void
    {
        try {
            $this->calculate($items, $discount);
            $this->fail('Expected a validation error.');
        } catch (ValidationException $exception) {
            $this->assertSame([$field], array_keys($exception->errors()));
        }
    }

    public static function invalidOffers(): array
    {
        $item = ['quantity' => 1, 'unit_price_cents' => 100, 'vat_rate' => '23'];

        return [
            'zero quantity' => ['items.0.quantity', [['quantity' => '0.000'] + $item]],
            'negative quantity' => ['items.0.quantity', [['quantity' => -1] + $item]],
            'float quantity' => ['items.0.quantity', [['quantity' => 1.5] + $item]],
            'comma in quantity' => ['items.0.quantity', [['quantity' => '1,5'] + $item]],
            'four decimal places' => ['items.0.quantity', [['quantity' => '1.0001'] + $item]],
            'trailing newline' => ['items.0.quantity', [['quantity' => "1\n"] + $item]],
            'negative price in the second item' => ['items.1.unit_price_cents', [$item, ['unit_price_cents' => -1] + $item]],
            'text price' => ['items.0.unit_price_cents', [['unit_price_cents' => '100'] + $item]],
            'vat above 100' => ['items.0.vat_rate', [['vat_rate' => '100.01'] + $item]],
            'unknown vat' => ['items.0.vat_rate', [['vat_rate' => 'zw'] + $item]],
            'missing vat' => ['items.0.vat_rate', [['quantity' => 1, 'unit_price_cents' => 100]]],
            'line above the limit' => ['items', [['quantity' => 2, 'unit_price_cents' => OfferCalculator::MAX_NET_CENTS] + $item]],
            'total above the limit' => ['items', [['unit_price_cents' => OfferCalculator::MAX_NET_CENTS] + $item, $item]],
            'too many items' => ['items', array_fill(0, OfferCalculator::MAX_ITEMS + 1, $item)],
            'discount above 100 percent' => ['discount.value', [$item], ['type' => 'percent', 'value' => '100.5']],
            'discount above the total' => ['discount.value', [$item], ['type' => 'amount', 'value' => 101]],
            'negative discount' => ['discount.value', [$item], ['type' => 'amount', 'value' => -1]],
            'unknown discount type' => ['discount.type', [$item], ['type' => 'coupon', 'value' => 1]],
        ];
    }

    private function item(string|int $quantity, int $price, string|int|null $vat): array
    {
        return ['quantity' => $quantity, 'unit_price_cents' => $price, 'vat_rate' => $vat];
    }

    private function calculate(array $items, ?array $discount = null): array
    {
        return (new OfferCalculator)->calculate($items, $discount);
    }
}
