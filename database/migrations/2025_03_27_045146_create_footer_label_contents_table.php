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
        Schema::create('footer_label_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('footer_label_id')->constrained('footer_labels')->onDelete('cascade');
            $table->string('name');
            $table->string('menu_type')->default(TYPE_PAGE);
            $table->string('link_url')->nullable();
            $table->boolean('is_external')->default(false)->nullable();
            $table->boolean('is_target_blank')->default(false)->nullable();
            $table->integer('page_id')->nullable();
            $table->string('content_position')->nullable();
            $table->enum('status', [STATUS_ACTIVE, STATUS_INACTIVE])->default(STATUS_ACTIVE);
            $table->foreignId('created_by')->nullable()->constrained('users', 'id')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users', 'id')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footer_label_contents');
    }
};
