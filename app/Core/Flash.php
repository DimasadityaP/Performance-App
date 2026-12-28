<?php
class Flash
{
    public static function set(string $type, string $message): void
    {
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    public static function pull(): array
    {
        $items = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $items;
    }

    public static function keepOld(array $data): void
    {
        $_SESSION['old'] = $data;
    }

    public static function clearOld(): void
    {
        unset($_SESSION['old']);
    }
}
