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
        Schema::create('benh_nhan', function (Blueprint $table) {
            $table->id('maBN');
            $table->string('tenBN');
            $table->date('ngaySinh');
            $table->tinyInteger('gioiTinh');
            $table->string('sdtBN');
            $table->string('diaChi');
            $table->string('email');
            $table->tinyInteger('maTK')->default(3);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('benh_nhan');
    }
};
