<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Testimoni extends Model
{
    use HasUuids;

    protected $fillable = [
        'avatar',
        'name',
        'position',
        'message',
    ];
}
