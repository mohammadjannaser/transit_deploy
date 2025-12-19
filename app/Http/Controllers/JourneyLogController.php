<?php

namespace App\Http\Controllers;

use App\Models\Station;
use App\Models\Transit;
use App\Models\JourneyLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\TransitRequest;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\TransitResource;
use App\Http\Requests\JourneyLogRequest;
use App\Http\Resources\JourneyLogResource;
use App\Http\Resources\TransitScreenResource;
use App\Http\Requests\DeleteBySelectionRequest;



class JourneyLogController extends BaseController
{

    protected $model = JourneyLog::class;
    protected $resource = JourneyLogResource::class;


    public function index(PaginateRequest $request)
    {
        // dd($request->all());
        Log::info('JourneyLogController index called with request: ', $request->all());
        return $this->resource::collection($this->listRecord($request,$this->model,['transit_id','status']));
    }
    
    public function show($id)
    {
        return new $this->resource($this->showRecord($this->model, $id));
    }

    public function store(JourneyLogRequest $request)
    {
        $record = $this->storeRecord($request, $this->model);
        return new $this->resource($record);
    }

    public function update(JourneyLogRequest $request, $id)
    {
        $record = $this->updateRecord($request, $this->model, $id);
        return new $this->resource($record);
    }

    public function destroy($id)
    {
        return $this->deleteRecord($this->model, $id);
    }
}
