<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $table = 'games';
    protected $fillable = ['name', 'currency_type', 'image'];

    protected $appends = ['image_url'];
    protected function getImageUrlAttribute() {
        return asset('storage/game/' . $this->image);
    }

    public function selection() {
        return $this->hasMany(TopupSelection::class);
    }
    public function holding() {
        return $this->hasMany(TopupOrder::class);
    }
}
