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
            Schema::create('enrollments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('etudiant_id')->constrained('etudiants')->cascadeOnDelete();
                $table->foreignId('cours_id')->constrained('cours')->cascadeOnDelete();
                $table->date('date_inscription');
                $table->string('status')->default('pending');          // pending | active
                $table->string('payment_status')->default('unpaid');   // unpaid | paid
                $table->decimal('note', 4, 2)->nullable();
                $table->unique(['etudiant_id', 'cours_id']);
                $table->timestamps();

  
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
