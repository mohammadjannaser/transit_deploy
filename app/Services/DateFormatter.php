<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\Setting;
use App\Enum\DateFormat;
use Morilog\Jalali\Jalalian;
use Illuminate\Support\Facades\Auth;

class DateFormatter
{
    public static function format($date): string
    {
    

        if( !$date ) {
            return '';
        }
        
        $user = Auth::user();
        if ($user && $user->date_type == 'hijri_shamsi') {
            return Jalalian::fromDateTime($date)->format('Y/m/d'); // Hijri format
        }

    
        return $date; // Default Gregorian format
    }
}
