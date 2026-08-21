<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projets', function (Blueprint $table) {

            $table->foreignId('domaine_id')
                ->nullable()
                ->constrained('domaines')
                ->nullOnDelete();

            $table->foreignId('hebergement_id')
                ->nullable()
                ->constrained('hebergements')
                ->nullOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('projets', function (Blueprint $table) {

            $table->dropForeign(['domaine_id']);
            $table->dropForeign(['hebergement_id']);

            $table->dropColumn([
                'domaine_id',
                'hebergement_id'
            ]);
        });
    }
};