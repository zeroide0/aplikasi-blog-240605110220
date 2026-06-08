<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('artikel', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_penulis')->constrained('penulis');
            $table->foreignId('id_kategori')->constrained('kategori_artikel');
            $table->string('judul');
            $table->text('isi');
            $table->string('gambar');
            $table->string('hari_tanggal');
        });
    }
    public function down() {
        Schema::dropIfExists('artikel');
    }
};
