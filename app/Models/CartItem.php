<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = ['cart_id', 'product_id', 'quantity'];

    /**
     * Relasi ke Cart
     */
    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    /**
     * Relasi ke Product
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * ACCESSOR SUBTOTAL
     * Fungsi ini yang membuat {{ $item->subtotal }} di Blade bisa muncul angkanya.
     */
    public function getSubtotalAttribute()
    {
        // Mengambil display_price dari model Product (sudah menghitung diskon)
        // Jika product null (keamanan), return 0 agar tidak error.
        $price = $this->product ? $this->product->display_price : 0;
        
        return $this->quantity * $price;
    }
}