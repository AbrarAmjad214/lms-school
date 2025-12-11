<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateChapterQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('chapter_questions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('chapter_id'); // Which chapter
            $table->text('question'); // Question text
            $table->string('question_type')->default('short'); // short, long, mcq, essay
            $table->integer('marks')->default(1); // Marks for this question
            $table->text('answer')->nullable(); // Model answer
            $table->text('hints')->nullable(); // Hints
            $table->integer('question_number')->default(0); // Order
            $table->timestamps();
            
            $table->foreign('chapter_id')->references('id')->on('chapters')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('chapter_questions');
    }
}
