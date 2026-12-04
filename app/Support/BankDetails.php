<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Bank details shown to customers for manual transfers. Edited by admins in
 * Filament (Administración → Datos bancarios) and stored in the settings table.
 */
class BankDetails
{
    public const FIELDS = [
        'bank_name' => 'Banco',
        'bank_beneficiary' => 'Nombre del beneficiario',
        'bank_account' => 'Número de cuenta (IBAN)',
        'bank_bic' => 'BIC / SWIFT',
        'bank_instructions' => 'Instrucciones para el cliente',
        'transfer_bonus_code' => 'Código de descuento por pago inmediato',
        'transfer_bonus_percent' => 'Porcentaje de descuento',
    ];

    public static function get(): array
    {
        return collect(array_keys(self::FIELDS))
            ->mapWithKeys(fn (string $key) => [$key => (string) Setting::getValue($key, '')])
            ->all();
    }

    public static function isConfigured(): bool
    {
        $d = self::get();

        return filled($d['bank_name']) && filled($d['bank_beneficiary']) && filled($d['bank_account']);
    }

    /** Bonus code shown on the payment step; empty code disables it. */
    public static function bonus(): ?array
    {
        $d = self::get();
        $code = strtoupper(trim($d['transfer_bonus_code']));
        $percent = (float) str_replace(',', '.', $d['transfer_bonus_percent'] ?: '5');

        return $code !== '' && $percent > 0 ? ['code' => $code, 'percent' => min($percent, 90)] : null;
    }

    public static function save(array $data): void
    {
        foreach (array_keys(self::FIELDS) as $key) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $data[$key] ?? null, 'group' => 'payment']);
        }
    }
}
