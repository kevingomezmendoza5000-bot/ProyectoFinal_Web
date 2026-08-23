<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * Atributos que se pueden asignar de forma masiva.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'subtotal',
        'tax',
        'shipping_cost',
        'total',
        'payment_method',
        'paypal_order_id',
        'shipping_name',
        'shipping_phone',
        'shipping_address',
        'tracking_number',
        'status',
    ];

    /**
     * Relación: un pedido pertenece a un usuario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación: un pedido tiene muchos ítems.
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}