<?php

namespace App\Models;

use Eloquent;

class PaperQuestion extends Eloquent
{
    protected $fillable = ['paper_id', 'chapter_id', 'question_number', 'question', 'question_type', 'marks', 'answer', 'hints'];

    protected $table = 'paper_questions';

    /**
     * Paper relationship - Each question belongs to a paper
     */
    public function paper()
    {
        return $this->belongsTo(Paper::class);
    }

    /**
     * Chapter relationship - Which chapter this question is from
     */
    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }
}
