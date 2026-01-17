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
        Schema::create('experts', function (Blueprint $table) {
            $table->id();
            $table->string('expert_name');
            $table->unsignedBigInteger('sport_id');
            $table->integer('experience');
            $table->decimal('ratings', 2, 1)->default(0);
            $table->string('avatar')->nullable();
            $table->text('about')->nullable();
            $table->string('address')->nullable();
            $table->json('available_time')->nullable(); // store time slots as JSON
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experts');
    }
};
