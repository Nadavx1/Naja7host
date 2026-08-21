<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historique_progressions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('projet_id')
                ->constrained('projets')
                ->onDelete('cascade');

            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->integer('ancienne_progression')->default(0);
            $table->integer('nouvelle_progression');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historique_progressions');
    }
};