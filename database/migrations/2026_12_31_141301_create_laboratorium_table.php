
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laboratorium', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kode')->unique();
            $table->string('kapasitas');
            $table->string('status')->default('Tersedia');
            $table->text('fasilitas');
            $table->string('gambar')->nullable();
            $table->timestamps();
        });

        DB::table('laboratorium')->insert([
            [
                'nama' => 'Lab Komputer',
                'kode' => 'LAB-301',
                'kapasitas' => '40 PC',
                'status' => 'Tersedia',
                'fasilitas' => 'Core i7, RAM 16GB, Proyektor',
            ],
            [
                'nama' => 'Lab Jaringan',
                'kode' => 'LAB-302',
                'kapasitas' => '32 PC',
                'status' => 'Digunakan',
                'fasilitas' => 'Cisco Router, Mikrotik, Rack Server',
            ],
            [
                'nama' => 'Lab Multimedia',
                'kode' => 'LAB-305',
                'kapasitas' => '30 PC',
                'status' => 'Tersedia',
                'fasilitas' => 'iMac, Adobe Creative Cloud, Studio Audio',
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('laboratorium');
    }
};
