<?php

namespace humhub\modules\activities\models;

/**
 * Value object representing a single activity.
 */
class Activity
{
    public readonly string $title;
    public readonly string $description;
    public readonly string $date;
    public readonly string $icon;

    public function __construct(string $title, string $description, string $date, string $icon)
    {
        $this->title = $title;
        $this->description = $description;
        $this->date = $date;
        $this->icon = $icon;
    }
}
