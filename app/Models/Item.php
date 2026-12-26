<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Item extends Model
{
    protected $fillable = [
        'category_id',
        'code',
        'name',
        'price',
        'stock',
        'min_stock',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function recordMovement(string $type, int $quantity, ?string $note = null): StockMovement
    {
        return DB::transaction(function () use ($type, $quantity, $note) {
            $item = static::whereKey($this->id)->lockForUpdate()->first();

            if ($type === 'out' && $item->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok tidak cukup. Stok saat ini: ' . $item->stock . '.',
                ]);
            }

            $item->stock += ($type === 'in') ? $quantity : -$quantity;
            $item->save();

            $this->stock = $item->stock;

            return $item->stockMovements()->create([
                'type' => $type,
                'quantity' => $quantity,
                'note' => $note,
            ]);
        });
    }
}
