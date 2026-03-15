<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopupSelection extends Model
{
    protected $fillable = ['game_id', 'price', 'quantity', 'custom'];

    public function game() {
        return $this->belongsTo(Game::class);
    }
    public function type() {
        return $this->belongsTo(ItemType::class);
    }
    public function holding() {
        return $this->hasMany(TopupOrder::class);
    }
}
