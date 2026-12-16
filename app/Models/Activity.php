<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    use HasUuids;

    protected $fillable = [
        'banner_image',
        'icon',
        'title',
        'description',
        'image',
    ];

    public function qnas(): HasMany
    {
        return $this->hasMany(Qna::class);
    }
}
