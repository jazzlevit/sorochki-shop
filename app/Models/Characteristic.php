<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Characteristic extends Model
{
    protected $fillable = ['key', 'label', 'sort_order'];

    protected $casts = ['sort_order' => 'integer'];

    public function values(): HasMany
    {
        return $this->hasMany(CharacteristicValue::class)->orderBy('sort_order')->orderBy('value');
    }
}
