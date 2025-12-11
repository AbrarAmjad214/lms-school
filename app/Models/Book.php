<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'name', 'my_class_id', 'description', 'author', 'book_type', 
        'url', 'location', 'total_copies', 'issued_copies', 'content', 'extracted_data'
    ];

    protected $casts = [
        'extracted_data' => 'array',
    ];

    /**
     * Class relationship - Each book belongs to a class
     */
    public function my_class()
    {
        return $this->belongsTo('App\Models\MyClass', 'my_class_id');
    }

    /**
     * Chapters in this book
     */
    public function chapters()
    {
        return $this->hasMany('App\Models\Chapter', 'book_id');
    }
}


