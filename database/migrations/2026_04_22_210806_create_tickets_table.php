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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            // L'Relations: Chkoun chrah, w ina event
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); 
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            
            // M3loumat dyal l'Billet
            $table->string('ticket_number')->unique(); // Hada howa l'Code li ghayweli QR Code (Khaso ykon Unique)
            $table->string('status')->default('valide'); // L'état dyalo: valide, utilise, annule
            $table->decimal('price_paid', 8, 2)->default(0); // B ch7al chrah (Bach n7esbo l'Arba7 w l'Commission dyal 20%)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
