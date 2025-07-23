<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attack_techniques', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('power')->default(0);
            $table->unsignedInteger('accuracy')->default(100);
            $table->unsignedInteger('energy_cost')->default(0);
            $table->string('type')->default('normal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attack_techniques');
    }
};
