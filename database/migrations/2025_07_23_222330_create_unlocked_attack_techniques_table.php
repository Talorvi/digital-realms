<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unlocked_attack_techniques', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('attack_technique_id');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('attack_technique_id')->references('id')->on('attack_techniques')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unlocked_attack_techniques');
    }
};
