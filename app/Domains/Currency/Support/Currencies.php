<?php

declare(strict_types=1);

namespace App\Domains\Currency\Support;

final class Currencies
{
    /**
     * Include the organization's existing code for installations using a legacy currency.
     *
     * @return array<int, string>
     */
    public static function currencyCodes(?string $current): array
    {
        $codes = array_keys((array) config('currencies.supported', []));
        $current = strtoupper(trim((string) $current));

        if ($current !== '' && ! in_array($current, $codes, true)) {
            $codes[] = $current;
        }

        return $codes;
    }

    /**
     * The currencies offered for new choices, plus the current code so an
     * organization or record can keep a legacy value.
     *
     * @return array<int, string>
     */
    public static function selectableCodes(?string $current = null): array
    {
        $codes = array_values(array_filter(
            (array) config('currencies.selectable', ['USD', 'KHR']),
            static fn ($code) => is_string($code) && $code !== '',
        ));
        $codes = array_map(static fn (string $code) => strtoupper($code), $codes);
        $current = strtoupper(trim((string) $current));

        if ($current !== '' && ! in_array($current, $codes, true)) {
            $codes[] = $current;
        }

        return array_values(array_unique($codes));
    }
}
