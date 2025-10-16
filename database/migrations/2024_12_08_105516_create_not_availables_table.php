<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('not_availables', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('formulir_id')->nullable();

            // Kolom waktu aman untuk semua versi MySQL
            $table->timestamp('start_time')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('end_time')->nullable();

            // Relasi ke tabel trx_formulir
            $table->foreign('formulir_id')
                  ->references('id')
                  ->on('trx_formulir')
                  ->onDelete('cascade'); // opsional tapi disarankan
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('not_availables');
    }
};
