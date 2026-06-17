<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Language extends Model
{
    protected $fillable = ['name', 'dvd_id'];
    public function dvd(): BelongsTo //import namespace
    {
        return $this->belongsTo(Dvd::class);
    }
}
