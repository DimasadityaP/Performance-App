<?php
class Env
{
    private static array $data = [];

    public static function load(string $file): void
    {
        if (!is_file($file)) {
            return;
        }
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
                continue;
            }
            [$key, $value] = explode('=', $line, 2);
            self::$data[trim($key)] = trim(trim($value), "\"'");
        }
    }

    public static function get(string $key, string $default = ''): string
    {
        return self::$data[$key] ?? $default;
    }
}
