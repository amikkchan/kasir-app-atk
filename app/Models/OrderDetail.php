<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
        'subtotal',
    ];

    /**
     * 🔹 Relasi ke Order
     * Satu detail milik satu order.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * 🔹 Relasi ke Product
     * Setiap detail punya satu produk terkait.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * 🔹 Accessor harga format rupiah (opsional)
     */
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /**
     * 🔹 Accessor subtotal format rupiah (opsional)
     */
    public function getFormattedSubtotalAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }
}
