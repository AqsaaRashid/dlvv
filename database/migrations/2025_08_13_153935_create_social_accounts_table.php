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
    Schema::create('social_accounts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('password_entry_id')->constrained()->onDelete('cascade');
        $table->string('platform'); // Facebook, Twitter, etc.
        $table->string('username')->nullable();
        $table->text('encrypted_password');
        $table->string('url')->nullable();
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_accounts');
    }
};
