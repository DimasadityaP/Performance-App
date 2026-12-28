<?php
class RoleModel
{
    public static function semua(): array
    {
        return Database::all('SELECT * FROM role ORDER BY id_role');
    }
}
