<?php

namespace App\Models;

use Eloquent;

class ChapterQuestion extends Eloquent
{
    protected $fillable = ['chapter_id', 'question', 'question_type', 'marks', 'answer', 'hints', 'question_number'];

    protected $table = 'chapter_questions';

    /**
     * Chapter relationship
     */
    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }
}
