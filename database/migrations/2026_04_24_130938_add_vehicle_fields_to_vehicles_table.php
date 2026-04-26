<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->string('brand')->after('id');
            $table->string('model')->after('brand');
            $table->integer('year')->after('model');
            $table->integer('price')->after('year');
            $table->string('status')->default('available')->after('price');
        });
    }

    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn([
                'brand',
                'model',
                'year',
                'price',
                'status',
            ]);
        });
    }
};