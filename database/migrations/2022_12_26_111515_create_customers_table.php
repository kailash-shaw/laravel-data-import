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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_first_name', 191)->nullable();
            $table->string('customer_last_name', 191)->nullable();
            $table->string('customer_address', 191)->nullable();
            $table->string('city', 191)->nullable();
            $table->string('customer_state', 191)->nullable();
            $table->string('zip_code', 191)->nullable();
            $table->string('Store_Number', 191)->nullable();
            $table->string('vehicle_year', 191)->nullable();
            $table->string('vehicle_make', 191)->nullable();
            $table->string('vehicle_model', 191)->nullable();
            $table->string('promo_codes', 191)->nullable();
            $table->longText('promo_descriptions')->nullable();
            $table->string('last_invoice_date', 191)->nullable();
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
        Schema::dropIfExists('customers');
    }
};
