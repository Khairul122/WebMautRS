<?php

class Constants {
    const PRIORITY_HIGH   = 0.67;
    const PRIORITY_MEDIUM = 0.33;

    public static function getPriorityInfo(float $score): array {
        if ($score >= self::PRIORITY_HIGH) {
            return ['label' => 'Tinggi', 'class' => 'success'];
        } elseif ($score >= self::PRIORITY_MEDIUM) {
            return ['label' => 'Sedang', 'class' => 'warning'];
        }
        return ['label' => 'Rendah', 'class' => 'danger'];
    }
}
