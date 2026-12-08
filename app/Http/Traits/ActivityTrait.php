<?php

namespace App\Http\Traits;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

trait ActivityTrait
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            // Customize log name
            ->useLogName(self::class)
            // Only defined attributes will be stored in the log on change
            ->logOnly(['title'])
            // Customize log description
            ->setDescriptionForEvent(
                fn (string $eventName) => self::class." model has been {$eventName}"
            );
    }
}
