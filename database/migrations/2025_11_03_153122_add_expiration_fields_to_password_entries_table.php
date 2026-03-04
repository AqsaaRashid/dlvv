<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('password_entries', function (Blueprint $table) {
        $table->boolean('reset_scheduled')->default(false);
        $table->timestamp('reset_at')->nullable();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('password_entries', function (Blueprint $table) {
            //
        });
    }
};
