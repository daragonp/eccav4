<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('special_events') && ! Schema::hasColumn('special_events', 'date_ranges')) {
            Schema::table('special_events', function (Blueprint $table) {
                $table->json('date_ranges')->nullable()->after('daily_end_time');
            });

            DB::table('special_events')
                ->where('schedule_mode', 'daily_range')
                ->whereNull('date_ranges')
                ->orderBy('id')
                ->get()
                ->each(function ($row) {
                    if (! $row->start_date) {
                        return;
                    }
                    $ranges = [[
                        'start_date' => substr((string) $row->start_date, 0, 10),
                        'end_date' => substr((string) ($row->end_date ?: $row->start_date), 0, 10),
                        'start_time' => substr((string) ($row->daily_start_time ?: '19:00:00'), 0, 5),
                        'end_time' => substr((string) ($row->daily_end_time ?: '20:00:00'), 0, 5),
                    ]];

                    DB::table('special_events')
                        ->where('id', $row->id)
                        ->update(['date_ranges' => json_encode($ranges)]);
                });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('special_events') && Schema::hasColumn('special_events', 'date_ranges')) {
            Schema::table('special_events', function (Blueprint $table) {
                $table->dropColumn('date_ranges');
            });
        }
    }
};
