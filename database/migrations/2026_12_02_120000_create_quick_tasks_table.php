<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quick_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('phrase');
            $table->unsignedInteger('minutes_guess')->default(0);
            $table->boolean('kept')->default(false);
            $table->text('dropped_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quick_tasks');
    }
};
