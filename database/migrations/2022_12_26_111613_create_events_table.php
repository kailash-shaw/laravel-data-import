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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('event_type', 191)->nullable();
            $table->string('event_month', 191)->nullable();
            $table->string('event_name', 191)->nullable();
            $table->string('first_name', 191)->nullable();
            $table->string('last_name', 191)->nullable();
            $table->string('address_line_1', 191)->nullable();
            $table->string('city', 191)->nullable();
            $table->string('state', 191)->nullable();
            $table->string('zip_code', 191)->nullable();
            $table->string('carrier_route', 191)->nullable();
            $table->string('vehicle', 191)->nullable();
            $table->string('vehicle_year', 191)->nullable();
            $table->string('vehicle_make', 191)->nullable();
            $table->string('vehicle_model', 191)->nullable();
            $table->string('store', 191)->nullable();
            $table->string('store_number', 191)->nullable();
            $table->string('store_city', 191)->nullable();
            $table->string('oc_coupon', 191)->nullable();
            $table->string('coupon_image', 191)->nullable();
            $table->string('expiration_date', 191)->nullable();
            $table->string('source', 191)->nullable();
            $table->string('market', 191)->nullable();
            $table->string('region', 191)->nullable();
            $table->integer('status')->default(1);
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
        Schema::dropIfExists('events');
    }
};
