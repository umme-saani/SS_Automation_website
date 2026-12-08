<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Brings the activity_log table from spatie/laravel-activitylog v3 to v5.
 * Tracked changes move from `properties` into the new `attribute_changes` column.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_log', function (Blueprint $table) {
            if (! Schema::hasColumn('activity_log', 'event')) {
                $table->string('event')->nullable()->after('subject_id');
            }

            if (! Schema::hasColumn('activity_log', 'attribute_changes')) {
                $table->json('attribute_changes')->nullable()->after('causer_id');
            }
        });

        DB::table('activity_log')->whereNotNull('properties')->eachById(function ($row) {
            $properties = json_decode($row->properties, true);

            if (! is_array($properties)) {
                return;
            }

            $changes = array_intersect_key($properties, array_flip(['attributes', 'old']));

            if ($changes === []) {
                return;
            }

            $remaining = array_diff_key($properties, $changes);

            DB::table('activity_log')->where('id', $row->id)->update([
                'attribute_changes' => json_encode($changes),
                'properties' => $remaining === [] ? null : json_encode($remaining),
            ]);
        });
    }

    public function down(): void
    {
        DB::table('activity_log')->whereNotNull('attribute_changes')->eachById(function ($row) {
            DB::table('activity_log')->where('id', $row->id)->update([
                'properties' => json_encode(array_merge(
                    json_decode($row->properties ?? '[]', true) ?: [],
                    json_decode($row->attribute_changes, true) ?: []
                )),
            ]);
        });

        Schema::table('activity_log', function (Blueprint $table) {
            $table->dropColumn(['event', 'attribute_changes']);
        });
    }
};
