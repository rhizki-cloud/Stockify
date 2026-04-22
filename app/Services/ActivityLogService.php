<?php

namespace App\Services;

use App\Models\UserActivity;

class ActivityLogService
{
    public static function log(string $activity, string $description, ?int $userId = null): void
    {
        UserActivity::create([
            'user_id' => $userId ?? auth()->id(),
            'activity' => $activity,
            'description' => $description,
            'created_at' => now(),
        ]);
    }
}