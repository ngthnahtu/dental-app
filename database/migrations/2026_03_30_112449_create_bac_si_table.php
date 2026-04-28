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
        Schema::create('bac_si', function (Blueprint $table) {
            $table->id('maBS');
            $table->string('tenBS');
            $table->date('ngaySinh');
            $table->tinyInteger('gioiTinh');
            $table->string('chuyenKhoa')->nullable();
            $table->text('gioiThieu');
            $table->string('sdtBS');
            $table->string('diaChi');
            $table->string('email');
            $table->tinyInteger('trangThai')->default(1);
            $table->tinyInteger('maTK')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bac_si');
    }
};
