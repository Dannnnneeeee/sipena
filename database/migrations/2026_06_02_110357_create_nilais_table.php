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
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained()->cascadeOnDelete();
            $table->foreignId('guru_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('nilai_tugas');
            $table->unsignedTinyInteger('nilai_uts');
            $table->unsignedTinyInteger('nilai_uas');
            $table->decimal('nilai_akhir', 5, 2)->default(0); // diisi otomatis oleh model
            $table->string('status')->default('-'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilais');
    }
};
