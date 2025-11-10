<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vista extends Model
{
    use HasFactory;

    protected $fillable = [
        'plantilla_id', 'nombre', 'config'
    ];

    protected $casts = [
        'config' => 'array',
    ];

    public function plantilla(): BelongsTo { return $this->belongsTo(Plantilla::class); }
}