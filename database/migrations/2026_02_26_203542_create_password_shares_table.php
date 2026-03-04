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
    Schema::create('password_shares', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('password_entry_id');
        $table->string('recipient_email');
        $table->timestamps();

        $table->foreign('password_entry_id')
              ->references('id')
              ->on('password_entries')
              ->onDelete('cascade');
    });
}

public function down()
{
    Schema::dropIfExists('password_shares');
}   
};
