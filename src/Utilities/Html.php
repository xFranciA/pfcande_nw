<?php

namespace Utilities;

class Html
{
    public static function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
    }

    public static function escapeRow(array $row): array
    {
        foreach ($row as $key => $value) {
            if (is_string($value)) {
                $row[$key] = self::e($value);
            }
        }
        return $row;
    }

    public static function money($value): string
    {
        return number_format((float) $value, 2, ".", ",");
    }

    private function __construct()
    {
    }
}
