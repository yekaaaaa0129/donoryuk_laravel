<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('hospital_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('user_name');
            $table->text('user_address');
            $table->integer('user_age');

            $table->enum('blood_group', ['A', 'B', 'AB', 'O']);
            $table->integer('quantity_taken');

            $table->enum('status', ['pending', 'approved', 'rejected'])
                  ->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_requests');
    }
};
