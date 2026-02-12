<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKategoriIdToBukuTable extends Migration
{
    public function up()
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->unsignedBigInteger('KategoriID')->after('id');

            $table->foreign('KategoriID')
                  ->references('KategoriID')
                  ->on('kategoris')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->dropForeign(['KategoriID']);
            $table->dropColumn('KategoriID');
        });
    }
}