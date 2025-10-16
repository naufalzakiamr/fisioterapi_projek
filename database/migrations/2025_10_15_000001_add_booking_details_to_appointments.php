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
        Schema::table('appointments', function (Blueprint $table) {
            $table->integer('duration')->default(60)->after('scheduled_at'); // minutes
            $table->string('patient_name')->nullable()->after('user_id');
            $table->integer('patient_age')->nullable()->after('patient_name');
            $table->string('patient_contact')->nullable()->after('patient_age');
            $table->text('medical_history')->nullable()->after('patient_contact');
            $table->unsignedBigInteger('service_id')->nullable()->after('medical_history');
            $table->foreign('service_id')->references('id')->on('ref_layanans')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn(['duration','patient_name','patient_age','patient_contact','medical_history','service_id']);
        });
    }
};
