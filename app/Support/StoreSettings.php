<?php

namespace App\Support;

use App\Models\StoreSetting;

class StoreSettings
{
    public static function get(): StoreSetting
    {
        return StoreSetting::current();
    }

    public static function name(): string
    {
        return self::get()->store_name;
    }

    public static function logoUrl(): ?string
    {
        return self::get()->logoUrl();
    }
}
