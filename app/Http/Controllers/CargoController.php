<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\Cargo;
use App\Models\People;
use App\Http\Requests\CargoRequest;
use App\Http\Resources\CargoResource;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\DeleteBySelectionRequest;



class CargoController extends BaseController
{

    protected $model = Cargo::class;
    protected $resource = CargoResource::class;


    public function index(PaginateRequest $request)
    {
        return $this->resource::collection($this->listRecord($request,$this->model,[]))
        ->additional([
            'units' => Unit::whereNull('deleted_at')->whereNull('base_unit')->get(),
            'suppliers' => People::whereNull('deleted_at')->where('type','supplier')->get(),
            'people_cargos' => People::whereNull('deleted_at')->where('type','cargo')->get(),
            'total_items' => Cargo::sum('quantity'),
            'total_received' => Cargo::where('status','received')->sum('quantity'),
            'total_pending' => Cargo::where('status','pending')->sum('quantity'),
        ]);
    }
    
    public function show($id)
    {
        return new $this->resource($this->showRecord($this->model, $id));
    }

    public function store(CargoRequest $request)
    {
        $cargo = $this->storeRecord($request, $this->model);
        return new $this->resource($cargo);
    }

    public function update(CargoRequest $request, $id)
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

}
