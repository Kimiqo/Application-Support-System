<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds database indexes to activity_updates for performant queries:
     *  - (activity_id, created_at): daily tracker grouped queries
     *  - (user_id): user lookup joins
     *  - (status, created_at): stats queries (done/pending counts by date)
     */
    public function up(): void
    {
        Schema::table('activity_updates', function (Blueprint $table) {
            $table->index(['activity_id', 'created_at'], 'idx_activity_updates_activity_date');
            $table->index(['user_id'], 'idx_activity_updates_user');
            $table->index(['status', 'created_at'], 'idx_activity_updates_status_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_updates', function (Blueprint $table) {
            $table->dropIndex('idx_activity_updates_activity_date');
            $table->dropIndex('idx_activity_updates_user');
            $table->dropIndex('idx_activity_updates_status_date');
        });
    }
};
