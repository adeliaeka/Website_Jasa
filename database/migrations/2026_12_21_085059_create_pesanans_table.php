
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelanggan');
            $table->string('email');
            $table->string('no_hp');
            $table->string('layanan');
            $table->text('detail_pesanan');
            $table->date('tanggal_pesanan')->nullable();
            $table->string('nama_penyedia')->nullable();
            $table->string('kontak_penyedia')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->string('konfirmasi')->default('Menunggu');
            $table->string('status')->default('Menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
