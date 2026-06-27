<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('berita_acara', function (Blueprint $table) {

            $table->bigIncrements('id_berita_acara');

            // Informasi utama
            $table->string('judul');
            $table->longText('isi_berita_acara');

            // Tujuan / peserta
            $table->text('tujuan')->nullable();
            $table->text('tujuan_string')->nullable();

            // Informasi acara
            $table->string('tempat')->nullable();

            $table->date('tanggal_acara')->nullable();

            $table->time('waktu_mulai')->nullable();

            $table->time('waktu_selesai')->nullable();

            // Nomor berita acara
            $table->string('nomor_berita_acara')->nullable();

            // Status
            $table->enum('status', [
                'pending',
                'approve',
                'reject',
                'correction'
            ])->default('pending');

            // Penandatangan
            $table->string('nama_bertandatangan')->nullable();

            // Kode surat
            $table->string('kode', 10)->nullable();

            // Bagian kerja
            $table->string('kode_bagian', 20)->nullable();

            // Seri surat
            $table->string('seri_surat', 10)->nullable();

            // Pembuat
            $table->string('pembuat')->nullable();

            // Catatan revisi
            $table->longText('catatan')->nullable();

            // Feedback approval
            $table->longText('feedback')->nullable();

            // Tanggal dokumen
            $table->date('tgl_dibuat')->nullable();

            $table->dateTime('tgl_disahkan')->nullable();

            // Soft delete
            $table->softDeletes();

            // Timestamp
            $table->timestamps();
        });
        DB::statement("ALTER TABLE berita_acara ADD lampiran LONGBLOB;");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berita_acara');
    }
};
