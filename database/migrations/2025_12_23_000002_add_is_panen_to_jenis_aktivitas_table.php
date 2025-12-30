<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsPanenToJenisAktivitasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('jenis_aktivitas', 'is_panen')) {
            Schema::table('jenis_aktivitas', function (Blueprint $table) {
                $table->boolean('is_panen')->default(false)->after('butuh_tanaman');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('jenis_aktivitas', 'is_panen')) {
            Schema::table('jenis_aktivitas', function (Blueprint $table) {
                $table->dropColumn('is_panen');
            });
        }
    }
}
