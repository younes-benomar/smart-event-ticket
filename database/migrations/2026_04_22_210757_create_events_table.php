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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            // L'Relations: Chkoun sawb l'event, w ina catégorie fih
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); 
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            
            // L'm3loumat l'assassiya
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('city'); 
            $table->string('location')->nullable();
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            
            // L'flouss w L'blayss
            $table->decimal('price', 8, 2)->default(0); // 0 kat3ni Gratuit
            $table->integer('capacity')->nullable(); // null kat3ni Illimitée
            
            // Options
            $table->string('image')->nullable(); // Tswira dyal l'affiche
            $table->boolean('requires_approval')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
