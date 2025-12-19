<?php

namespace App\Models;

use App\Models\Unit;
use App\Models\User;
use App\Models\People;
use App\Models\Station;
use App\Models\Transit;
use App\Models\BaseModel;
use Laravel\Passport\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class JourneyLog extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $table = 'journey_logs';

    protected $fillable = [
    
        'transit_id',
        'station_id',
        'date_time',
        'status',
        'description',

    ];

    protected $casts = [
        'date_time' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function transit()
    {
        return $this->belongsTo(Transit::class, 'transit_id');
    }

    public function station() 
    {
        return $this->belongsTo(Station::class, 'station_id');
    }


    public function user()
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function scopeSearch($query, $request)
    {
        return $query;
    }

    public function scopeFilter($query, $request)
    {
        return $query;
    }

    protected static function booted()
    {
  
        static::creating(function ($model) {
            $model->created_by = auth()->id();
        });

        static::created(function ($model) {
          
            // dd($model);
            $model->transit->status = $model->status;
            $model->transit->current_station_id = $model->station->id;
            $model->transit->save();
        });


        static::updating(function ($model) {
            $model->updated_by = auth()->id();
        });

        static::updated(function ($model) {
         
            $model->transit->status = $model->status;
            $model->transit->current_station_id = $model->station->id;

            // record is soft deleted
            if ($model->isDirty('deleted_at') && $model->deleted_at != null) {
                // Get the latest journey log excluding the deleted one
                $latestLog = JourneyLog::where('transit_id', $model->transit_id)->orderBy('id', 'desc')->first();

                if($latestLog){
                    $model->transit->status = $latestLog->status;
                    $model->transit->current_station_id = $latestLog->station->id;
                } else {
                    $model->transit->status = 'pending';
                    $model->transit->current_station_id = 1;
                }
            }
            $model->save();
            $model->transit->save();
        });

        static::deleted(function ($model) {
            $model->deleted_by = auth()->id();


            // Store the latest status in transit
            $latestLog = JourneyLog::where('transit_id', $model->transit_id)->orderBy('id', 'desc')->first();

            if($latestLog){
                $model->transit->status = $latestLog->status;
                $model->transit->current_station_id = $latestLog->station->id;
            } else {
                $model->transit->status = 'pending';
                $model->transit->current_station_id = 1;
            }

            $model->save();
            $model->transit->save();

        });
        
    }
}