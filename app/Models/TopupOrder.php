<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopupOrder extends Model
{
    protected $table = 'topup_orders';
    protected $fillable =
    [
        'game_id',
        'topup_selection_id',
        'user_id',
        'guest_name',
        'guest_email',
        'price',
        'midtrans_order_id',
        'snap_token',
        'payment_status',
        'expires_at'
    ];

    public function game() {
        return $this->belongsTo(Game::class);
    }
    public function selection() {
        return $this->hasMany(TopupSelection::class);
    }
}
