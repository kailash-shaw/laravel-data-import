<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name', 191)->nullable();
            $table->string('phone1', 191)->nullable();
            $table->string('phone2', 191)->nullable();
            $table->string('email1', 191)->nullable();
            $table->string('email2', 191)->nullable();
            $table->text('address1', 191)->nullable();
            $table->text('address2', 191)->nullable();
            $table->string('site_url', 191)->nullable();
            $table->string('indeed_link', 100)->nullable();
            $table->string('facebook_link', 100)->nullable();
            $table->string('twitter_link', 100)->nullable();
            $table->string('instagram_link', 100)->nullable();
            $table->string('logo', 100)->nullable();
            $table->string('footer_logo', 100)->nullable();
            $table->text('footer_text', 191)->nullable();
            $table->text('google_map', 191)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('site_settings');
    }
};
