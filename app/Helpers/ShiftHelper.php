<?php

use App\Models\Shift;

class ShiftHelper
{
    public static function active()
    {
        return Shift::where('status', 'open')
            ->orderBy('jam_mulai', 'desc')
            ->first();
    }

    public static function hasActive()
    {
        return self::active() !== null;
    }
}
