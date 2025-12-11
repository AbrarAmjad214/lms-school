<?php

namespace App\Models;

use Eloquent;

class Chapter extends Eloquent
{
    protected $fillable = ['name', 'book_id', 'subject_id', 'chapter_number', 'description', 'total_questions'];

    /**
     * Book relationship - Each chapter belongs to a book
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Subject relationship - Each chapter belongs to a subject
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Questions in this chapter
     */
    public function questions()
    {
        return $this->hasMany(PaperQuestion::class);
    }

    /**
     * Chapter questions (bank of questions)
     */
    public function chapter_questions()
    {
        return $this->hasMany(ChapterQuestion::class);
    }
}
