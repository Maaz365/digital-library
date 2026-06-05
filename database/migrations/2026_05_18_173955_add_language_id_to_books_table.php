<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {

            $table->foreignId('language_id')
                  ->nullable()
                  ->after('category_id')
                  ->constrained()
                  ->nullOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {

            $table->dropForeign(['language_id']);
            $table->dropColumn('language_id');

        });
    }
};