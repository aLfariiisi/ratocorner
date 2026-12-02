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
        Schema::table('cafe_settings', function (Blueprint $table) {
            $table->text('about_description')->nullable()->after('address');
            $table->text('about_vision')->nullable()->after('about_description');
            $table->text('about_mission')->nullable()->after('about_vision');
            $table->string('about_image_path')->nullable()->after('about_mission');
            $table->string('maps_embed_url')->nullable()->after('about_image_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cafe_settings', function (Blueprint $table) {
            $table->dropColumn(['about_description', 'about_vision', 'about_mission', 'about_image_path', 'maps_embed_url']);
        });
    }
};
