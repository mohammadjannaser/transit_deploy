<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Station extends Model
{

    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'name',
        'estimated_days',
        'transport_mode',
        'location',
        'order',
    ];


    public function scopeSearch($query, $search)
    {
        return $query->when($search, function ($query) use ($search) {
            return $query->where('name', 'LIKE', "%{$search}%");
        });
    }

    public function scopeFilter($query, $request)
    {
        if ($request->search !== null)
        {
            $query->search($request->search);
        }

        return $query;
    }

    protected static function boot()
    {
        parent::boot();

        // After any station is created, updated, or deleted
        static::saved(function ($station) {
            self::recalculatePercentages();
        });

        static::deleted(function ($station) {
            self::recalculatePercentages();
        });
    }

    private static function recalculatePercentages()
    {
        $stations = self::orderBy('order')->get();
        $totalStations = $stations->count();

        if ($totalStations === 0) {
            return;
        }

        // Calculate total estimated days
        $totalDays = $stations->sum('estimated_days');

        if ($totalDays == 0) {
            // If no estimated days, distribute evenly based on order
            foreach ($stations as $index => $station) {
                
                $station->percentage = 0;
                $station->saveQuietly(); // Avoid triggering the saved event again
            }
        } else {
            // Calculate cumulative days and percentages based on estimated days
            $cumulativeDays = 0;
            
            foreach ($stations as $station) {
                // Add this station's estimated days to cumulative total
                $cumulativeDays += $station->estimated_days;
                
                // Calculate percentage based on cumulative days divided by total days
                $percentage = ($cumulativeDays / $totalDays) * 100;
                
                $station->percentage = round($percentage, 2);
                $station->saveQuietly(); // Avoid triggering the saved event again
            }
        }
    }

}
