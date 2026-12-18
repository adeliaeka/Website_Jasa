
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Admin
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('password');
            $table->timestamps();
        });

        // Tabel Pelanggan
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('no_hp');
            $table->text('alamat')->nullable();
            $table->string('password');
            $table->timestamps();
        });

        // Tabel Penyedia Jasa
        Schema::create('penyedia_jasas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('no_hp');
            $table->text('alamat')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('password');
            $table->timestamps();
        });

        // Tabel Layanan
        Schema::create('layanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penyedia_jasa_id')
                ->constrained('penyedia_jasas')
                ->cascadeOnDelete();
            $table->string('nama_layanan');
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 12, 2);
            $table->timestamps();
        });

        // Tabel Konsultasi
        Schema::create('konsultasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')
                ->constrained('pelanggans')
                ->cascadeOnDelete();
            $table->foreignId('penyedia_jasa_id')
                ->constrained('penyedia_jasas')
                ->cascadeOnDelete();
            $table->text('pesan');
            $table->text('balasan')->nullable();
            $table->enum('status', [
                'menunggu', 'dibalas', 'selesai'
            ])->default('menunggu');
            $table->timestamps();
        });

        // Tabel Pesanan
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')
                ->constrained('pelanggans')
                ->cascadeOnDelete();
            $table->foreignId('penyedia_jasa_id')
                ->constrained('penyedia_jasas')
                ->cascadeOnDelete();
            $table->date('tanggal_pesanan');
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->decimal('jumlah_dp', 12, 2)->default(0);
            $table->enum('status_pesanan', [
                'menunggu', 'diproses', 'selesai', 'dibatalkan'
            ])->default('menunggu');
            $table->timestamps();
        });

        // Tabel Detail Pesanan
        Schema::create('detail_pesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')
                ->constrained('pesanans')
                ->cascadeOnDelete();
            $table->foreignId('layanan_id')
                ->constrained('layanans')
                ->cascadeOnDelete();
            $table->integer('jumlah')->default(1);
            $table->decimal('harga', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });

        // Tabel Pembayaran
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')
                ->constrained('pesanans')
                ->cascadeOnDelete();
            $table->decimal('jumlah_bayar', 12, 2);
            $table->enum('jenis_pembayaran', [
                'DP', 'pelunasan'
            ])->default('DP');
            $table->enum('metode_pembayaran', [
                'transfer_bank', 'qris'
            ]);
            $table->string('bukti_pembayaran')->nullable();
            $table->enum('status_pembayaran', [
                'menunggu', 'berhasil', 'ditolak'
            ])->default('menunggu');
            $table->foreignId('diverifikasi_oleh')
                ->nullable()
                ->constrained('admins')
                ->nullOnDelete();
            $table->text('catatan_admin')->nullable();
            $table->timestamp('tanggal_verifikasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
        Schema::dropIfExists('detail_pesanans');
        Schema::dropIfExists('pesanans');
        Schema::dropIfExists('konsultasis');
        Schema::dropIfExists('layanans');
        Schema::dropIfExists('penyedia_jasas');
        Schema::dropIfExists('pelanggans');
        Schema::dropIfExists('admins');
    }
};
