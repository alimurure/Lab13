<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Photo extends Model
{
    use HasFactory;

    protected $fillable = ['album_id', 'url', 'caption'];

    public function album(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Album::class);
    }
}