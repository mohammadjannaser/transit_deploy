<?php

namespace App\Models;

use App\Models\Unit;
use App\Models\User;
use App\Models\Station;
use App\Models\BaseModel;
use App\Models\JourneyLog;
use Laravel\Passport\HasApiTokens;
use App\Http\Resources\StationResource;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Transit extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $table = 'transits';

    protected $fillable = [
        'start_date',
        'arrival_date',
        'estimated_arrival_date',
        'importer',
        'exporter',
        'serial_number',
        'track_number',
        'invoice_number',
        'quantity',
        'status',
        'description',   
    ];

    public function currentStation()
    {
        return $this->belongsTo(Station::class, 'current_station_id');
    }

    public function journeyLogs()
    {
        return $this->hasMany(JourneyLog::class, 'transit_id');
    }


    public function user()
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function scopeSearch($query, $search, array $columns = null)
    {
        if (!$search) {
            return $query;
        }
        
        $searchColumns = $columns ?? ['serial_number', 'track_number', 'invoice_number','importer','exporter'];
        
        return $query->where(function ($q) use ($search, $searchColumns) {
            foreach ($searchColumns as $index => $column) {
                if ($index === 0) {
                    $q->where($column, 'LIKE', "%{$search}%");
                } else {
                    $q->orWhere($column, 'LIKE', "%{$search}%");
                }
            }
        });
    }


    public function scopeFilter($query, $request)
    {
        if($request->has('search'))
        {
            $query->search($request->search);
        }
      
        if ($request->has('start_date') && $request->start_date !== '' && $request->start_date !== null) {
            $query->where('start_date', $request->start_date);
        }

        if ($request->has('arrival_date') && $request->arrival_date !== '' && $request->arrival_date !== null) {
            $query->where('arrival_date', $request->arrival_date);
        }

        if ($request->has('status') && $request->status !== '' && $request->status !== null) {
            $query->where('status', $request->status);
        }

        return $query;
        
    }

    protected static function booted()
    {
  
        static::creating(function ($model) {
            $model->created_by = auth()->id();
            $model->current_station_id = Station::whereNull('deleted_at')->where('order',1)->first()->id;
        });


        static::updating(function ($model) {

            $model->updated_by = auth()->id();


        });

        static::deleting(function ($model) {
            $model->deleted_by = auth()->id();
        });
        
    }
}