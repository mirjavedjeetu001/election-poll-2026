<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    protected $fillable = ['party_id', 'device_fingerprint', 'phone', 'email', 'ip_address', 'city', 'region', 'country'];

    public function party()
    {
        return $this->belongsTo(Party::class);
    }
}
