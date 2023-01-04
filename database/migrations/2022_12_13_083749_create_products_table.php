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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->integer('category_id')->unsigned()->nullable();
            $table->string('title', 100)->nullable();
            $table->string('heading', 100)->nullable();
            $table->string('image', 100)->nullable();
            $table->decimal('price', 10, 2)->nullable()->default(00.00);
            $table->text('how_to_use')->nullable();
            $table->text('ingredients')->nullable();
            $table->text('shipping')->nullable();
            $table->text('short_description')->nullable();
            $table->text('description')->nullable();
            $table->string('meta_keyword', 191)->nullable();
            $table->string('meta_description', 191)->nullable();
            $table->boolean('is_featured')->nullable()->default(false);
            $table->enum('product_label', ['1', '2', '3'])->default('1')->comment("1=>'New',2=>'Sale',3=>'Sold'");
            $table->enum('status', ['1', '2', '3'])->default('1');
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
        Schema::dropIfExists('products');
    }
};
