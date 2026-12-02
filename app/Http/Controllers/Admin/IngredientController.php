<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Vendor;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class IngredientController extends Controller
{
    public function index(): View
    {
        $stocks = Ingredient::with('vendor')->latest()->paginate(15);
        $lowStocks = Ingredient::lowStock()->get();
        $vendors = Vendor::orderBy('name')->get();

        return view('admin.stocks.index', compact('stocks', 'lowStocks', 'vendors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:50', 'unique:ingredients,code'],
            'vendor_id' => ['nullable', 'exists:vendors,id'],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:20'],
            'cost_per_unit' => ['required', 'numeric', 'min:0'],
            'current_stock' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        if (empty($validated['code'])) {
            $nextNumber = (Ingredient::max('id') ?? 0) + 1;
            $validated['code'] = sprintf('ING-%04d', $nextNumber);

            while (Ingredient::where('code', $validated['code'])->exists()) {
                $validated['code'] = 'ING-' . strtoupper(Str::random(6));
            }
        }

        Ingredient::create($validated);

        return back()->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function update(Request $request, $stock, StockService $stockService): RedirectResponse
    {
        $stockId = $stock instanceof Ingredient ? $stock->getKey() : $stock;
        $ingredient = Ingredient::findOrFail($stockId);

        $validated = $request->validate([
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'unit_cost' => ['required', 'numeric', 'min:0'],
            'vendor_id' => ['nullable', 'exists:vendors,id'],
        ]);

        DB::transaction(function () use ($ingredient, $validated, $stockService) {
            $stockService->restock(
                $ingredient,
                (float) $validated['quantity'],
                (float) $validated['unit_cost'],
                $validated['vendor_id'] ?? null
            );

            foreach ($ingredient->products as $product) {
                foreach ($product->recipes()->where('ingredient_id', $ingredient->id)->get() as $recipe) {
                    $recipe->update([
                        'cost' => round($recipe->quantity * $ingredient->fresh()->cost_per_unit, 2),
                    ]);
                }
                $product->refreshHpp();
            }
        });

        return back()->with('success', "Restock {$ingredient->name} berhasil dan HPP produk terkait telah diperbarui.");
    }

    public function destroy($stock): RedirectResponse
    {
        $stockId = $stock instanceof Ingredient ? $stock->getKey() : $stock;
        $ingredient = Ingredient::findOrFail($stockId);

        $usedInRecipes = $ingredient->productRecipes()->whereHas('product')->exists();
        $usedInProducts = $ingredient->products()->exists();

        if ($usedInRecipes || $usedInProducts) {
            $productNames = $ingredient->products()
                ->pluck('name')
                ->whenEmpty(function () use ($ingredient) {
                    return $ingredient->productRecipes()
                        ->with('product')
                        ->get()
                        ->pluck('product.name');
                })
                ->filter()
                ->unique()
                ->implode(', ');

            $message = "Bahan baku '{$ingredient->name}' tidak dapat dihapus karena masih digunakan pada resep produk";
            $message .= $productNames !== '' ? ": {$productNames}." : '.';

            return back()->with('error', $message);
        }

        try {
            $deleted = $ingredient->delete();
        } catch (\Throwable $e) {
            return back()->with('error', "Gagal menghapus bahan baku '{$ingredient->name}': {$e->getMessage()}");
        }

        if (! $deleted) {
            return back()->with('error', "Bahan baku '{$ingredient->name}' tidak dapat dihapus.");
        }

        return back()->with('success', "Bahan baku '{$ingredient->name}' berhasil dihapus.");
    }
}