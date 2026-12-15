<?php
class DivisiModel
{
    public static function semua(): array
    {
        return Database::all('SELECT * FROM divisi ORDER BY nama_divisi');
    }
}
