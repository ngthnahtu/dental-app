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
        Schema::create('le_tan', function (Blueprint $table) {
            $table->id('maLT');
            $table->string('tenLT');
            $table->date('ngaySinh');
            $table->tinyInteger('gioiTinh')->default(0);
            $table->string('sdtLT');
            $table->string('diaChi');
            $table->string('email');
            $table->tinyInteger('trangThai')->default(1);
            $table->tinyInteger('maTK')->default(2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('le_tan');
    }
};
