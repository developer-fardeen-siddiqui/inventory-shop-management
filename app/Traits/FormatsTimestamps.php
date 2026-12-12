<?php

namespace App\Traits;

use App\Helpers\DateHelper;

trait FormatsTimestamps
{
    /**
     * Format the created_at timestamp for display.
     */
    public function getCreatedAtAttribute(mixed $value): string
    {
        return DateHelper::formatDateTime($value);
    }

    /**
     * Format the updated_at timestamp for display.
     */
    public function getUpdatedAtAttribute(mixed $value): string
    {
        return DateHelper::formatDateTime($value);
    }
}
