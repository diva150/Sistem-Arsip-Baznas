<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Opd extends Model
{
    protected $table = 'opd';

    protected $fillable = [
        'name',
        'code',
        'contact_person',
        'phone',
        'address',
    ];

    public function muzakis(): HasMany
    {
        return $this->hasMany(Muzaki::class);
    }

    public function penerimaanOpds(): HasMany
    {
        return $this->hasMany(PenerimaanOpd::class);
    }
}
