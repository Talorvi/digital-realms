<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('digimon_attack_technique', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('digimon_id');
            $table->unsignedBigInteger('attack_technique_id');
            $table->unsignedInteger('required_level')->default(1);
            $table->timestamps();

            $table->foreign('digimon_id')->references('id')->on('digimons')->onDelete('cascade');
            $table->foreign('attack_technique_id')->references('id')->on('attack_techniques')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('digimon_attack_technique');
    }
};
