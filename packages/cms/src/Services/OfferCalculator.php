<?php

namespace Formaku\Cms\Services;

use Brick\Math\BigInteger;
use Illuminate\Validation\ValidationException;

/**
 * Offer totals in integer minor units (grosze, cents). Halves round up.
 *
 * Prices are net. A discount applies to the whole offer and is split between the VAT rates in proportion
 * to their net value. VAT is rounded once per rate, so it can differ from a sum of VAT rounded per line.
 */
final class OfferCalculator
{
    public const MAX_ITEMS = 200;

    /** One billion in the main unit of the currency. */
    public const MAX_NET_CENTS = 100_000_000_000;

    /**
     * Quantities and percentages are decimal strings or integers, never floats. A null VAT rate means
     * that no VAT is charged (exempt or outside its scope), which is reported apart from the 0% rate.
     *
     * @param  list<array{quantity: string|int, unit_price_cents: int, vat_rate: string|int|null}>  $items
     * @param  array{type: 'percent', value: string|int}|array{type: 'amount', value: int}|null  $discount  An amount is net, in minor units.
     * @return array{
     *     lines: list<array{net_cents: int}>,
     *     subtotal_cents: int,
     *     discount_cents: int,
     *     vat: list<array{rate: string|null, net_cents: int, vat_cents: int, gross_cents: int}>,
     *     net_cents: int,
     *     vat_cents: int,
     *     gross_cents: int
     * }
     */
    public function calculate(array $items, ?array $discount = null): array
    {
        if (count($items) > self::MAX_ITEMS) {
            $this->fail('items', 'An offer can have at most '.self::MAX_ITEMS.' items.');
        }

        $lines = [];
        $groups = [];
        $subtotal = 0;
        foreach (array_values($items) as $index => $item) {
            $quantity = $this->decimal($item['quantity'] ?? null, 3);
            if ($quantity === null || $quantity === 0) {
                $this->fail("items.$index.quantity", 'Enter a quantity above zero with at most 3 decimal places.');
            }
            $price = $item['unit_price_cents'] ?? null;
            if (! is_int($price) || $price < 0 || $price > self::MAX_NET_CENTS) {
                $this->fail("items.$index.unit_price_cents", 'Enter a net price in minor units, zero or more.');
            }
            $rate = $item['vat_rate'] ?? null;
            $points = $rate === null ? null : $this->decimal($rate, 2);
            if (! array_key_exists('vat_rate', $item) || ($rate !== null && ($points === null || $points > 10_000))) {
                $this->fail("items.$index.vat_rate", 'Enter a VAT rate from 0 to 100 with at most 2 decimal places, or null when no VAT is charged.');
            }

            $net = $this->share($quantity, $price, 1_000);
            $subtotal += $net;
            if ($subtotal > self::MAX_NET_CENTS) {
                $this->fail('items', 'The offer total is too high.');
            }
            $lines[] = ['net_cents' => $net];
            // -1 keeps "no VAT" apart from 0% and sorts it last.
            $groups[$points ?? -1] = ($groups[$points ?? -1] ?? 0) + $net;
        }
        krsort($groups);

        $discountCents = $this->discount($discount, $subtotal);
        $reductions = $this->allocate($discountCents, $groups, $subtotal);

        $vat = [];
        foreach ($groups as $points => $net) {
            $net -= $reductions[$points];
            $tax = $points === -1 ? 0 : $this->share($net, $points, 10_000);
            $vat[] = ['rate' => $points === -1 ? null : $this->percent($points), 'net_cents' => $net, 'vat_cents' => $tax, 'gross_cents' => $net + $tax];
        }

        return [
            'lines' => $lines,
            'subtotal_cents' => $subtotal,
            'discount_cents' => $discountCents,
            'vat' => $vat,
            'net_cents' => array_sum(array_column($vat, 'net_cents')),
            'vat_cents' => array_sum(array_column($vat, 'vat_cents')),
            'gross_cents' => array_sum(array_column($vat, 'gross_cents')),
        ];
    }

    private function discount(?array $discount, int $subtotal): int
    {
        if ($discount === null) {
            return 0;
        }
        $value = $discount['value'] ?? null;
        if (($discount['type'] ?? null) === 'percent') {
            $points = $this->decimal($value, 2);
            if ($points === null || $points > 10_000) {
                $this->fail('discount.value', 'Enter a discount from 0 to 100 percent with at most 2 decimal places.');
            }

            return $this->share($subtotal, $points, 10_000);
        }
        if (($discount['type'] ?? null) !== 'amount') {
            $this->fail('discount.type', 'Choose a percent or amount discount.');
        }
        if (! is_int($value) || $value < 0 || $value > $subtotal) {
            $this->fail('discount.value', 'Enter a net discount in minor units, not higher than the offer total.');
        }

        return $value;
    }

    /**
     * Largest remainder method: the parts always add up to the whole discount.
     *
     * @param  array<int, int>  $groups
     * @return array<int, int>
     */
    private function allocate(int $discount, array $groups, int $subtotal): array
    {
        $parts = array_fill_keys(array_keys($groups), 0);
        if ($discount === 0) {
            return $parts;
        }
        $remainders = [];
        foreach ($groups as $key => $net) {
            [$quotient, $remainder] = BigInteger::of($discount)->multipliedBy($net)->quotientAndRemainder($subtotal);
            $parts[$key] = $quotient->toInt();
            $remainders[$key] = $remainder->toInt();
        }
        // The sort is stable, so equal remainders favour the higher rate.
        arsort($remainders);
        foreach (array_slice(array_keys($remainders), 0, $discount - array_sum($parts)) as $key) {
            $parts[$key]++;
        }

        return $parts;
    }

    /** $value * $numerator / $denominator for values of zero or more, halves up. */
    private function share(int $value, int $numerator, int $denominator): int
    {
        $result = BigInteger::of($value)->multipliedBy($numerator)->multipliedBy(2)->plus($denominator)->quotient(2 * $denominator);
        if ($result->isGreaterThan(self::MAX_NET_CENTS)) {
            $this->fail('items', 'The offer total is too high.');
        }

        return $result->toInt();
    }

    /** "1.5" with 3 places becomes 1500. Null when the value is not a plain decimal. */
    private function decimal(mixed $value, int $places): ?int
    {
        if ((! is_string($value) && ! is_int($value)) || ! preg_match('/\A(\d{1,9})(?:\.(\d{1,'.$places.'}))?\z/', (string) $value, $match)) {
            return null;
        }

        return (int) ($match[1].str_pad($match[2] ?? '', $places, '0'));
    }

    private function percent(int $points): string
    {
        $fraction = rtrim(sprintf('%02d', $points % 100), '0');

        return intdiv($points, 100).($fraction === '' ? '' : '.'.$fraction);
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
