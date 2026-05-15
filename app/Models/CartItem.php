<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getSubtotalAttribute()
    {
        return $this->product->current_price * $this->quantity;
    }

    public function incrementQuantity($amount = 1): void
    {
        $this->quantity += $amount;
        $this->save();
    }

    public function decrementQuantity($amount = 1): void
    {
        $this->quantity -= $amount;
        if ($this->quantity <= 0) {
            $this->delete();
        } else {
            $this->save();
        }
    }
}
