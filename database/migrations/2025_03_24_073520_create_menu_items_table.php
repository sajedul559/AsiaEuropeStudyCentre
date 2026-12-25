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
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('text')->nullable();
            $table->string('menu_type')->default(TYPE_PAGE);
            $table->string('link_url')->nullable();
            $table->boolean('is_external')->default(false)->nullable();
            $table->boolean('is_target_blank')->default(false)->nullable();
            $table->integer('page_id')->nullable();
            $table->enum('status', [1, 0])->default(1);
            $table->string('image')->nullable();
            $table->boolean('is_mega_menu')->default(false)->nullable();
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
        Schema::dropIfExists('menu_items');
    }
};
