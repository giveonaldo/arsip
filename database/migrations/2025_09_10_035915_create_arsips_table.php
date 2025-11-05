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
        Schema::create('arsips', function (Blueprint $table) {
            $table->id();

            $table->string('nama')->required();
            $table->string('file')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('no_brankas')->nullable();
            $table->string('no_rak')->nullable();
            $table->string('no_map')->nullable();
            $table->string('no_dokumen')->nullable();
            $table->boolean('dapat_diunduh')->default(true);

            $table->foreignId('tahun_ajaran_id')->nullable()->constrained('tahun_ajarans')->onDelete('no action');
            $table->foreignId('semester_id')->nullable()->constrained('semesters')->onDelete('no action');
            $table->foreignId('department_id')->nullable()->constrained('arsip_departments')->onDelete('no action');
            $table->foreignId('kategori_id')->nullable()->constrained('kategoris')->onDelete('no action');
            $table->foreignId('sub_kategori_id')->nullable()->constrained('sub_kategoris')->onDelete('no action');
            $table->foreignId('sifat_arsip_id')->nullable()->constrained('sifat_arsips')->onDelete('no action');
            $table->foreignId('periode_wisuda_id')->nullable()->constrained('periode_wisudas')->onDelete('no action');
            $table->foreignId('tahun_terbit_id')->nullable()->constrained('tahun_terbits')->onDelete('no action');
            $table->foreignId('nama_staff_id')->nullable()->constrained('nama_staffs')->onDelete('no action');
            $table->foreignId('akre_standar_id')->nullable()->constrained('akre_standars')->onDelete('no action');
            $table->foreignId('akre_sub_standar_id')->nullable()->constrained('akre_sub_standars')->onDelete('no action');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arsips');
    }
};
