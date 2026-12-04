<?php

namespace App\Actions;

use App\Models\StockAlert;

class CreateStockAlertAction
{
    public function execute(int $productId, ?int $optionId, string $email): StockAlert
    {
        return StockAlert::query()->firstOrCreate([
            'product_id' => $productId,
            'product_option_id' => $optionId,
            'email' => strtolower(trim($email)),
            'notified_at' => null,
        ]);
    }
}
