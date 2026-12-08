<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function products() {
        return $this->belongsToMany(Product::class,'order_items')->withPivot('quantity','price')->withTimestamps();
    }
    public function recalculate(): void {
        $this->update(['total_amount'=>$this->items()->get()->sum(fn($item)=>$item->quantity * (float)$item->price)]);
    }
}
