<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biodatas', function (Blueprint $table) {
            $table->id();                                              // BigIncrements, PK, auto increment
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // relasi ke users
            $table->string('nim', 20)->unique();
            $table->string('nama_lengkap', 100);
            $table->string('program_studi', 50);                       // TI / SI / MI
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tanggal_lahir');
            $table->string('no_hp', 15);
            $table->text('alamat');
            $table->string('foto', 255)->nullable();                   // path file di storage
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biodatas');
    }
};
