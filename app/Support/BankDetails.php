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

    public static function save(array $data): void
    {
        foreach (array_keys(self::FIELDS) as $key) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $data[$key] ?? null, 'group' => 'payment']);
        }
    }
}
