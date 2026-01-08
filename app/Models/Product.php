<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'description', 'price', 'cost_price', 'stock', 'image'];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    protected static function booted()
    {
        // LOG SAAT UPDATE (DETECT CHANGES)
        static::updating(function ($product) {
            $changes = [];
            foreach ($product->getDirty() as $key => $newValue) {
                $oldValue = $product->getOriginal($key);
                if ($oldValue != $newValue) {
                    $changes[$key] = [
                        'from' => $oldValue,
                        'to' => $newValue
                    ];
                }
            }

            if (!empty($changes)) {
                $desc = "Mengubah " . $product->name . ": ";
                foreach ($changes as $field => $val) {
                    $desc .= ucfirst($field) . " dari " . number_format($val['from']) . " menjadi " . number_format($val['to']) . ". ";
                }

                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'action' => 'Update',
                    'model' => 'Product',
                    'description' => $desc,
                    'changes' => $changes
                ]);
            }
        });

        // LOG SAAT CREATE
        static::created(function ($product) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Create',
                'model' => 'Product',
                'description' => "Menambahkan produk baru: " . $product->name,
            ]);
        });

        // LOG SAAT DELETE
        static::deleted(function ($product) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Delete',
                'model' => 'Product',
                'description' => "Menghapus produk: " . $product->name,
            ]);
        });
    }
}