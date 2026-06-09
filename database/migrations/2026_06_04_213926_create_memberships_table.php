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
        Schema::create('memberships', function (Blueprint $table) {

            $table->id();

             $table->foreignId('client_id');

            $table->foreignId('membership_type_id');

            $table->date('start_date');

            $table->date('end_date');

            $table->integer('remaining_visits')->nullable();

            $table->enum('status', [
                'active',
                'expired',
                'frozen'
        ]);

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('memberships');
    }
};
