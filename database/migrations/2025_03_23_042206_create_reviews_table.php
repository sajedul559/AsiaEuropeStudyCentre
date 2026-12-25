<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // reviewer full name
            $table->foreignId('model_id')->nullable();
            $table->string('model_type')->nullable();
            $table->string('title')->nullable();
            $table->string('designation')->nullable(); // reviewer designation
            $table->string('reviewer_image')->nullable(); // reviewer image
            $table->text('review_text')->nullable();; // full review text
            $table->unsignedTinyInteger('star_rating'); // number of stars given by the reviewer
            $table->timestamp('review_date')->nullable(); // date of the review
            $table->boolean('is_approved')->default(false); // whether the review is approved or not
            $table->foreignId('created_by')->nullable();
            $table->foreignId('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
