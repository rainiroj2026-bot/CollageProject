<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service_provider_profile extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'banner',
        'status',
        'meta_title',
        'meta_keywords',
        'meta_discription',
    ];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'category_id');
    }
}
