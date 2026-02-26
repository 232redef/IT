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
        Schema::create('users', function (Blueprint $table){
            $table->id();
            $table->string('name');
            $table->string('lastname');
            $table->integer('age')->nullable();
            $table->date('godrozdenia');
            $table->date('userdatecreate');
            $table->string('email')->comment('user@mail.com');
            $table->decimal('salary')->default('0.0');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
