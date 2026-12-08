<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Indexes for the newest-first lookups the app makes constantly: the latest
 * check overall (the status page), checks older than the prune cutoff, and
 * each feed’s latest check and connection failure (every feed check and every
 * feed page poll). Without them, each lookup sorts the rows it matched.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('checks', function (Blueprint $table) {
            $table->index('created_at');
            $table->index(['feed_id', 'created_at']);
        });

        Schema::table('connection_failures', function (Blueprint $table) {
            $table->index(['feed_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('checks', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
            $table->dropIndex(['feed_id', 'created_at']);
        });

        Schema::table('connection_failures', function (Blueprint $table) {
            $table->dropIndex(['feed_id', 'created_at']);
        });
    }
};
