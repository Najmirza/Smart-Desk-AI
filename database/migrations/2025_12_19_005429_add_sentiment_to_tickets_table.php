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
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('sentiment')->nullable()->after('status'); // positive, neutral, negative
            $table->float('sentiment_score')->nullable()->after('sentiment'); // -1.0 to 1.0 (or 0-1)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['sentiment', 'sentiment_score']);
        });
    }
};
