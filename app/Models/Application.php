<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    protected $fillable = [
        'user_id',
        'internship_id',
        'cover_letter',
        'resume_path',
        'status',
    ];

    /**
     * Get the student who applied.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the internship applied for.
     */
    public function internship(): BelongsTo
    {
        return $this->belongsTo(Internship::class);
    }

    /**
     * Get the convention agreement for this application.
     */
    public function convention()
    {
        return $this->hasOne(Convention::class);
    }
}
