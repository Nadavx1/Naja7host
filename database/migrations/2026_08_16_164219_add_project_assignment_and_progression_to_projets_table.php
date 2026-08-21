<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::table('projets', function (Blueprint $table) {
            $table->foreignId('employe_id')
                ->nullable()
                ->after('date_fin')
                ->constrained('users')
                ->nullOnDelete();

            $table->unsignedTinyInteger('progression')
                ->default(0)
                ->after('employe_id');
        });
    }

    
    public function down(): void
    {
        Schema::table('projets', function (Blueprint $table) {
            $table->dropForeign(['employe_id']);
            $table->dropColumn(['employe_id', 'progression']);
        });
    }
};
