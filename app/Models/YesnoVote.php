<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YesnoVote extends Model
{
    protected $fillable = ['vote', 'device_fingerprint', 'phone', 'email', 'ip_address', 'city', 'region', 'country'];
}
