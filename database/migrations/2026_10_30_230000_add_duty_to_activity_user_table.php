<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('activity_user', 'duty')) {
            Schema::table('activity_user', function (Blueprint $table): void {
                $table->string('duty')->nullable()->after('recommendation_letter');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('activity_user', 'duty')) {
            Schema::table('activity_user', function (Blueprint $table): void {
                $table->dropColumn('duty');
            });
        }
    }
};
