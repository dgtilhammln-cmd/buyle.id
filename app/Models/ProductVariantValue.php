<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariantValue extends Model
{
    protected $fillable = [
        'variant_option_id',
        'value',
        'image',
        'price',
        'price_adjustment',
        'stock',
        'ticket_pax',
        'sku',
    ];

    protected function casts(): array
    {
        return [
            'price'            => 'decimal:2',
            'price_adjustment' => 'decimal:2',
            'stock'            => 'integer',
            'ticket_pax'       => 'integer',
        ];
    }

    // =========================================================================
    // Relationships
    // =========================================================================

    /**
     * Opsi varian yang memiliki nilai ini.
     */
    public function variantOption(): BelongsTo
    {
        return $this->belongsTo(ProductVariantOption::class, 'variant_option_id');
    }

    /**
     * Alias for variantOption() — kept for backward-compatibility with legacy
     * callers that use ->option?->name (e.g. views, CheckoutService).
     */
    public function option(): BelongsTo
    {
        return $this->variantOption();
    }

    /**
     * Semua item cart yang memilih varian ini.
     */
    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class, 'variant_value_id');
    }

    /**
     * Semua item order yang memilih varian ini.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'variant_value_id');
    }

    // =========================================================================
    // Accessors / Helpers
    // =========================================================================

    /**
     * Hitung harga final varian berdasarkan harga khusus varian atau harga efektif produk + price_adjustment.
     * Jika harga khusus varian dikosongkan (null) pada varian tiket bundling (ticket_pax > 1),
     * harga otomatis dikalikan dengan jumlah isi tiket (effective_price * ticket_pax).
     */
    public function finalPrice(): float
    {
        if ($this->price !== null && (float)$this->price > 0) {
            return (float)$this->price;
        }
        $product = $this->variantOption?->product;
        $basePrice = $product ? (float) ($product->effective_price ?? $product->price ?? 0) : 0;
        $unitPrice = max(0, $basePrice + $this->price_adjustment);
        $pax = max(1, (int) ($this->ticket_pax ?? 1));
        return $unitPrice * $pax;
    }

    /**
     * Apakah varian ini masih tersedia (stock > 0).
     */
    public function isAvailable(): bool
    {
        return $this->stock === null || $this->stock > 0;
    }
}
