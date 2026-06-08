<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('penulis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_depan', 100);
            $table->string('nama_belakang', 100);
            $table->string('user_name', 50)->unique();
            $table->string('password');
            $table->string('foto')->nullable();
        });
    }
    public function down() {
        Schema::dropIfExists('penulis');
    }
};
