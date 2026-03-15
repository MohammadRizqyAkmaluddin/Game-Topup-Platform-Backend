<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemType extends Model
{
    protected $fillable = ['type'];

    public function selection() {
        return $this->hasMany(TopupSelection::class);
    }
}
