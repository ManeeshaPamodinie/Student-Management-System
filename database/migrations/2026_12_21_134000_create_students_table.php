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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string(column:'reg_no') -> unique();
            $table->string(column:'name');
            $table->string(column:'email');
            $table->string(column:'address');
            $table->date(column:'DOB');
            $table->integer(column:'phone_no');
            $table->integer(column:'password');
            $table->string(column:'image');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
