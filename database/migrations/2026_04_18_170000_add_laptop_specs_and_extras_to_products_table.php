<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLaptopSpecsAndExtrasToProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('brand')->nullable()->after('category_id');
            $table->string('model')->nullable()->after('brand');
            $table->string('cpu')->nullable()->after('image_path');
            $table->string('gpu')->nullable()->after('cpu');
            $table->unsignedSmallInteger('ram_gb')->nullable()->after('gpu');
            $table->string('storage')->nullable()->after('ram_gb');
            $table->string('screen_size')->nullable()->after('storage');
            $table->string('os')->nullable()->after('screen_size');
            $table->json('extra_specs')->nullable()->after('os');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'brand',
                'model',
                'cpu',
                'gpu',
                'ram_gb',
                'storage',
                'screen_size',
                'os',
                'extra_specs',
            ]);
        });
    }
}
