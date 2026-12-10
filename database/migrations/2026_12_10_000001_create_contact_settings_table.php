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
        Schema::create('contact_settings', function (Blueprint $table) {
            $table->id();
            $table->text('address');
            $table->string('short_address', 150)->nullable();
            $table->string('phone', 50);
            $table->string('email', 150);
            $table->string('whatsapp_number', 25);
            $table->text('whatsapp_message')->nullable();
            $table->string('working_hours_weekday', 150)->nullable();
            $table->string('working_hours_weekend', 150)->nullable();
            $table->text('maps_url')->nullable();
            $table->text('maps_embed_url')->nullable();
            $table->string('facebook_url', 255)->nullable();
            $table->string('twitter_url', 255)->nullable();
            $table->string('linkedin_url', 255)->nullable();
            $table->string('instagram_url', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_settings');
    }
};
