<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePapersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('papers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title', 200); // Paper title
            $table->text('description')->nullable(); // Paper description
            $table->unsignedInteger('subject_id'); // Which subject
            $table->unsignedInteger('created_by')->nullable(); // Teacher who created
            $table->json('chapter_ids')->nullable(); // Array of selected chapter IDs
            $table->integer('total_questions')->default(0); // Total questions in paper
            $table->integer('total_marks')->default(0); // Total marks
            $table->text('instructions')->nullable(); // Exam instructions
            $table->string('status')->default('draft'); // draft, published, archived
            $table->timestamps();
            
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('papers');
    }
}
