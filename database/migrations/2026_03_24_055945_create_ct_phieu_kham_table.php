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
        Schema::create('ct_phieu_kham', function (Blueprint $table) {
            $table->unsignedBigInteger('maPK');
            $table->unsignedBigInteger('maDV');
            $table->double('chiPhi');
            $table->tinyInteger('soLuong');
            $table->string('ghiChu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ct_phieu_kham');
    }
};
