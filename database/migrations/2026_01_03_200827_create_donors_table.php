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
    Schema::create('donors', function (Blueprint $table) {
        $table->id();
        $table->string('fullname');
        $table->string('nik', 16);
        $table->enum('blood_group', ['A', 'B', 'AB', 'O']);
        $table->foreignId('hospital_id')->constrained()->cascadeOnDelete();
        $table->time('preferred_time')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donors');
    }
};
