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
        Schema::create('ec_product_strains', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->mediumText('description')->nullable();
            $table->string('status', 60)->default('published');
            $table->timestamps();
        });

        Schema::create('ec_product_strains_products', function (Blueprint $table) {
            $table->foreignId('product_strains_id')->index();
            $table->foreignId('product_id')->index();
            $table->primary(['product_id', 'product_strains_id'], 'product_collections_product_primary_key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ec_product_strains_products');
        Schema::dropIfExists('ec_product_strains');
    }
};
