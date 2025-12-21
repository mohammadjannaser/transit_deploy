<?php

namespace App\Http\Controllers;

use App\Models\Station;
use App\Models\Transit;
use Illuminate\Http\Request;
use App\Http\Requests\TransitRequest;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\TransitResource;
use App\Http\Resources\JourneyLogResource;
use App\Http\Resources\TransitScreenResource;
use App\Http\Requests\DeleteBySelectionRequest;



class TransitController extends BaseController
{

    protected $model = Transit::class;
    protected $resource = TransitResource::class;


    public function index(PaginateRequest $request)
    {
        return $this->resource::collection($this->listRecord($request,$this->model,[]))
        ->additional([
            'total_items' => Transit::sum('quantity'),
            'total_completed' => Transit::where('status','completed')->sum('quantity'),
            'total_pending' => Transit::where('status','pending')->sum('quantity'),
            'stations'      => Station::whereNull('deleted_at')->orderBy('order')->get(),
        ]);
    }
    
    public function show($id)
    {
        return new $this->resource($this->showRecord($this->model, $id));
    }

    public function store(TransitRequest $request)
    {
        $cargo = $this->storeRecord($request, $this->model);
        return new $this->resource($cargo);
    }

    public function update(TransitRequest $request, $id)
    {
        $cargo = $this->updateRecord($request, $this->model, $id);
        return new $this->resource($cargo);
    }

    public function destroy($id)
    {
        return $this->deleteRecord($this->model, $id);
    }

    public function delete_by_selection(DeleteBySelectionRequest $request)
    {
        return $this->deleteRecords($this->model, $request->selectedIds);
    }

    
    public function getScreenData(Request $request)
    {
        $records = Transit::where('status','!=','completed')->latest()->get();
        // dd($records);
        return TransitScreenResource::collection($records);
    }

    public function printTransit($transitID)
    {
        $transit = Transit::with(['user', 'journeyLogs.user', 'journeyLogs.station'])->findOrFail($transitID);
    
        return response()->json([
            'transit' => new TransitResource($transit),
            'journey_logs' => JourneyLogResource::collection($transit->journeyLogs)
        ]);
    }


}
