<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('categories', function (Blueprint $table) {
        // Step 1: add column without foreign key first
        $table->unsignedBigInteger('user_id')->nullable()->after('id');
    });

    // Step 2: temporarily fill user_id with a default user (like admin)
    // Run this only if you already have users in your table
    DB::table('categories')->update(['user_id' => 1]); // assuming user with ID=1 exists

    // Step 3: now safely add foreign key
    Schema::table('categories', function (Blueprint $table) {
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('categories', function (Blueprint $table) {
        $table->dropForeign(['user_id']);
        $table->dropColumn('user_id');
    });
}

};
