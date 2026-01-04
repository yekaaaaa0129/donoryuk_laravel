<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('donors', function (Blueprint $table) {
        $table->date('birthdate')->nullable()->after('nik');
        $table->enum('gender', ['L', 'P'])->nullable()->after('birthdate');
        $table->enum('rhesus', ['Positive', 'Negative'])->nullable();
        $table->string('phone')->nullable();
        $table->string('email')->nullable();
        $table->text('address')->nullable();
        $table->date('last_donor_date')->nullable();
        $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
    });
}

public function down()
{
    Schema::table('donors', function (Blueprint $table) {
        $table->dropColumn([
            'birthdate',
            'gender',
            'rhesus',
            'phone',
            'email',
            'address',
            'last_donor_date',
            'status'
        ]);
    });
}

};
