<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateChaptersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('chapters', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 200); // Chapter name like "Chapter 1: Introduction"
            $table->unsignedInteger('book_id'); // Foreign key to books
            $table->unsignedInteger('subject_id')->nullable(); // Foreign key to subjects
            $table->integer('chapter_number')->nullable(); // Chapter number/order
            $table->text('description')->nullable(); // Chapter description/summary
            $table->integer('total_questions')->default(0); // Total questions in this chapter
            $table->timestamps();
            
            $table->foreign('book_id')->references('id')->on('books')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('chapters');
    }
}
