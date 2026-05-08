<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'customer_name', 'customer_email',
        'customer_phone', 'customer_address', 'subtotal', 'discount',
        'shipping_fee', 'total', 'coupon_code', 'status', 'note'
    ];

    public static $statuses = [
        'new'        => 'Mới',
        'processing' => 'Đang giao',
        'shipped'    => 'Đã giao',
        'cancelled'  => 'Đã hủy',
    ];

    public static $statusColors = [
        'new'        => 'primary',
        'processing' => 'warning',
        'shipped'    => 'success',
        'cancelled'  => 'danger',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::$statuses[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::$statusColors[$this->status] ?? 'secondary';
    }
}
