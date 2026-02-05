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
    $schema = function (Blueprint $table) {
        $table->id();
        $table->string('foto')->nullable();
        $table->string('nama');
        $table->text('alamat');
        $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
        $table->string('jenis_klien');
        $table->string('rujukan');
        $table->string('penempatan');
        $table->date('tanggal_masuk');
        $table->date('tanggal_keluar')->nullable();
        $table->timestamps();
    };

    Schema::create('kliens', $schema);
    Schema::create('klien_singgahs', $schema);
}
};
