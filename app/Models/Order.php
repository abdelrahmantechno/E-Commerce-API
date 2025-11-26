<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];

    function user()
    {
        return $this->belongsTo(User::class);
    }

    function order_details()
    {
        return $this->hasMany(OrderDetails::class);
    }

    function payments()
    {
        return $this->hasOne(Payment::class);
    }
    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }
}
