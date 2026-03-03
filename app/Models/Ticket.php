<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    // Campos que se pueden asignar de forma masiva
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
    ];

    /**
     * Relación: un ticket pertenece a un usuario.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
