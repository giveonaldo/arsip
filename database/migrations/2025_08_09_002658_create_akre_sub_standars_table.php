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
        Schema::create('akre_sub_standars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('akre_standar_id')->constrained('akre_standars')->onDelete('no action');
            $table->string('sub_standar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('akre_sub_standars');
    }
};
