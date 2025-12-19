<?php

namespace App\Http\Controllers;


use App\Models\Station;
use Illuminate\Http\Request;
use App\Http\Requests\StationRequest;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\StationResource;
use App\Http\Requests\DeleteBySelectionRequest;

class StationController extends BaseController
{

    protected $model = Station::class;
    protected $resource = StationResource::class;


    public function index(PaginateRequest $request)
    {

        $records = $this->resource::collection($this->listRecord($request,$this->model,[]));
        // dd($records);
        return $records;
    }
    
    public function show($id)
    {
        return new $this->resource($this->showRecord($this->model, $id));
    }

    public function store(StationRequest $request)
    {
        $record = $this->storeRecord($request, $this->model);
        return new $this->resource($record);
    }

    public function update(StationRequest $request, $id)
    {
        $record = $this->updateRecord($request, $this->model, $id);
        return new $this->resource($record);
    }

    public function destroy($id)
    {
        return $this->deleteRecord($this->model, $id);
    }

    public function delete_by_selection(DeleteBySelectionRequest $request)
    {
        return $this->deleteRecords($this->model, $request->selectedIds);
    }

}
