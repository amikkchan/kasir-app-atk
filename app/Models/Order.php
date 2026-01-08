<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice',
        'user_id',
        'total',
        'paid',
        'change',
        'status',
    ];

    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }
    
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedTotalAttribute()
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

}
