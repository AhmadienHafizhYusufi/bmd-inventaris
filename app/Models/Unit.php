<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    protected $fillable = ['kode_unit', 'nama_unit'];

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }
}