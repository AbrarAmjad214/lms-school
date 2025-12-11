<?php

namespace App\Models;

use Eloquent;

class Paper extends Eloquent
{
    protected $fillable = ['title', 'description', 'subject_id', 'created_by', 'chapter_ids', 'total_questions', 'total_marks', 'instructions', 'status'];

    protected $casts = [
        'chapter_ids' => 'array', // Auto-cast JSON to array
    ];

    /**
     * Subject relationship - Each paper belongs to a subject
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Creator relationship - Who created this paper
     */
    public function creator()
    {
        return $this->belongsTo(\App\User::class, 'created_by');
    }

    /**
     * Questions in this paper
     */
    public function questions()
    {
        return $this->hasMany(PaperQuestion::class);
    }

    /**
     * Get chapters used in this paper
     */
    public function chapters()
    {
        return $this->hasMany(Chapter::class)
            ->whereIn('id', $this->chapter_ids ?? []);
    }
}
