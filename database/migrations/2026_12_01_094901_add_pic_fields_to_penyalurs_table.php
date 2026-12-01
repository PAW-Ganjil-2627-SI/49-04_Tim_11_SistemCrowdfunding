
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penyalurs', function (Blueprint $table) {
            $table->string('nama_pic')->nullable();
            $table->string('kontak_pic')->nullable();
            $table->string('jabatan_pic')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('penyalurs', function (Blueprint $table) {
            $table->dropColumn([
                'nama_pic',
                'kontak_pic',
                'jabatan_pic'
            ]);
        });
    }
};
