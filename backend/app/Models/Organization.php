<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Concerns\\HasUuids;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;

class Organization extends Model
{
    use HasUuids;

    protected $fillable = [
        'legal_name',
        'display_name',
        'country_code',
        'default_currency',
        'status',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}