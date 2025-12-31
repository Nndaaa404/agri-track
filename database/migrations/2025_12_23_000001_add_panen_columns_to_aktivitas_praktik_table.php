<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPanenColumnsToAktivitasPraktikTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('aktivitas_praktik', function (Blueprint $table) {
            $table->decimal('jumlah_panen', 10, 2)->nullable()->after('foto');
            $table->string('satuan')->nullable()->after('jumlah_panen');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('aktivitas_praktik', function (Blueprint $table) {
            $table->dropColumn(['jumlah_panen', 'satuan']);
        });
    }
}
