<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Party extends Model
{
    protected $fillable = ['name', 'name_bn', 'symbol', 'symbol_image', 'color', 'vote_count'];

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}
