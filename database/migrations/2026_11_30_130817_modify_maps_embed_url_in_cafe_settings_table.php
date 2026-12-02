<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyMapsEmbedUrlInCafeSettingsTable extends Migration
{
    public function up()
    {
        Schema::table('cafe_settings', function (Blueprint $table) {
            $table->text('maps_embed_url')->nullable()->change(); // Mengubah tipe data menjadi TEXT
        });
    }

    public function down()
    {
        Schema::table('cafe_settings', function (Blueprint $table) {
            $table->string('maps_embed_url', 255)->change(); // Mengembalikan ke VARCHAR(255)
        });
    }
}