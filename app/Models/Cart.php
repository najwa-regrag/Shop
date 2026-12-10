<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id'];

    public function user()
    {
        return $this->belongsTo(user::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function getTotalPrice()
    {
        $total = 0;
        foreach ($this->items as $item){
            $total += $item->quantity * $item->price;
        }
        return $total;
    }
}
