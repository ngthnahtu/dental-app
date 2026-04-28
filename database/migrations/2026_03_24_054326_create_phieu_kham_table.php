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
        Schema::create('phieu_kham', function (Blueprint $table) {
            $table->id('maPK');
            $table->date('ngayTao');
            $table->string('chuanDoan')->nullable();
            $table->string('phuongPhap')->nullable();
            $table->tinyInteger('trangThai')->default(0);
            $table->unsignedBigInteger('maBN');
            $table->unsignedBigInteger('maBS');
            $table->unsignedBigInteger('maLT');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phieu_kham');
    }
};
