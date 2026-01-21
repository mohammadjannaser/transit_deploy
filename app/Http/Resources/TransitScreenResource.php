<?php

namespace App\Http\Resources;

use App\Models\Station;
use App\Services\DateFormatter;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Resources\Json\JsonResource;

class TransitScreenResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // Load stations once (can be cached)
        $stations = Station::select(['id', 'name', 'order', 'percentage','transport_mode'])->orderBy('order')->get();

        $currentStation = $this->currentStation;
        $transportMode = $currentStation ? $currentStation->transport_mode : 'road';

        Log::info('Transport Mode: ' . $transportMode);

        return [
            'id' => $this->id,

            // Dates
            'start_date' => $this->start_date,
            'start_date_display' => DateFormatter::format($this->start_date),

            'arrival_date' => $this->arrival_date,
            'arrival_date_display' => DateFormatter::format($this->arrival_date),

            'estimated_arrival_date' => $this->estimated_arrival_date,
            'estimated_arrival_date_display' => DateFormatter::format($this->estimated_arrival_date),

            // Transit info
            'days_in_transit' => now()->diffInDays($this->start_date) . ' Days Passed',

            // Vehicle
            'vehicleImage' => $this->vehicleImage($transportMode),

            // Business data
            'exporter' => $this->exporter,
            'importer' => $this->importer,
            'serial_number' => $this->serial_number,
            'track_number' => $this->track_number,
            'title' => 'SN: ' . $this->serial_number,
            'invoice_number' => $this->invoice_number,
            'quantity' => $this->quantity,
            'status' => $this->status,
            'description' => $this->description,

            // Meta
            'created_by' => optional($this->user)->name,
            // Stations
            'stations' => StationResource::collection($stations),
            'current_station_order' => $currentStation ? $currentStation->order : null,
            'between_stations_percentage' => $this->betweenStationsPercentage(),
        ];
    }

    /**
     * Resolve vehicle image based on transport mode
     */
    protected function vehicleImage($mode)
    {
        switch ($mode) {
            case 'sea':
                return '/icons/cargo-ship.png';

            case 'air':
                return '/icons/airplane.png';

            case 'road':
                return '/icons/track.png';
            default:
                return '/icons/track.png';
        }
    }
    

    protected function betweenStationsPercentage()
    {

        // Get the last Journey Logs for the current transit and station
        $currentStation = $this->currentStation;
        if (!$currentStation) {
            return 0.00;
        }

        $logs = $this->journeyLogs()
            ->where('station_id', $currentStation->id)
            ->where('status', 'departured')
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$logs) {
            return 0.00;
        }

        $lastLog = $logs->date_time;
        $currentLog = now();

        $dayPassed = $lastLog->diffInDays($currentLog);

        $estimatedDays = $currentStation->estimated_days;

        if ($estimatedDays == 0) {
            return 0.00;
        }


        $totalTime = ($dayPassed / $estimatedDays);
        // dd($totalTime);

        if($totalTime > 1){
            $totalTime = 0.9;
        }
   

        return $totalTime;
    }
}
