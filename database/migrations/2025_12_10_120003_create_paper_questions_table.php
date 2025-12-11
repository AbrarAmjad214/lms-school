<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePaperQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('paper_questions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('paper_id'); // Which paper
            $table->unsignedInteger('chapter_id')->nullable(); // From which chapter
            $table->integer('question_number'); // Order in paper (1, 2, 3...)
            $table->text('question'); // Question text
            $table->string('question_type')->default('short'); // short, long, mcq, essay
            $table->integer('marks')->default(1); // Marks for this question
            $table->text('answer')->nullable(); // Model answer (optional)
            $table->text('hints')->nullable(); // Hints for answering
            $table->timestamps();
            
            $table->foreign('paper_id')->references('id')->on('papers')->onDelete('cascade');
            $table->foreign('chapter_id')->references('id')->on('chapters')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('paper_questions');
    }
}
