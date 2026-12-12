<?php

declare(strict_types=1);

use App\Enums\CalendarSyncStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('series', function (Blueprint $table) {
            $table->string('sync_status')->after('calendar_url')->default(CalendarSyncStatus::PENDING->value);
            $table->string('sync_error')->after('sync_status')->nullable();
            $table->timestamp('synced_at')->after('sync_error')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('series', function (Blueprint $table) {
            $table->dropColumn('synced_at');
            $table->dropColumn('sync_error');
            $table->dropColumn('sync_status');
        });
    }
};
