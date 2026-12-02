<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\StockOpname;
use RuntimeException;

class StockService
{
    public function restock(Ingredient $ingredient, float $quantity, float $unitCost, ?int $vendorId = null): void
    {
        $record = Ingredient::find($ingredient->getKey());

        if (! $record) {
            throw new RuntimeException('Data bahan baku tidak ditemukan di database.');
        }

        $oldStock = (float) $record->current_stock;
        $oldCost = (float) $record->cost_per_unit;
        $newStock = $oldStock + $quantity;
        $newCost = $newStock > 0
            ? (($oldStock * $oldCost) + ($quantity * $unitCost)) / $newStock
            : $unitCost;

        $updateData = [
            'current_stock' => $newStock,
            'cost_per_unit' => round($newCost, 2),
        ];

        if ($vendorId) {
            $updateData['vendor_id'] = $vendorId;
        }

        Ingredient::whereKey($record->getKey())->update($updateData);
        $ingredient->refresh();
    }

    public function applyOpname(StockOpname $opname): void
    {
        $ingredient = $opname->ingredient;

        if (! $ingredient || ! $ingredient->getKey()) {
            throw new RuntimeException('Data bahan baku pada stok opname tidak ditemukan.');
        }

        $record = Ingredient::find($ingredient->getKey());

        if (! $record) {
            throw new RuntimeException('Data bahan baku pada stok opname tidak ditemukan di database.');
        }

        Ingredient::whereKey($record->getKey())->update([
            'current_stock' => $opname->physical_stock,
        ]);
        $ingredient->refresh();
    }
}