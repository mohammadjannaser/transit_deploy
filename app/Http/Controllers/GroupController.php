<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Http\Requests\GroupRequest;
use App\Http\Resources\GroupResource;
use App\Http\Requests\PaginateRequest;
use App\Http\Requests\DeleteBySelectionRequest;



class GroupController extends BaseController
{

    protected $model = Group::class;
    protected $resource = GroupResource::class;
    //------------- GET ALL GROUPS ---------\\

    public function index(PaginateRequest $request)
    {
        return $this->resource::collection($this->listRecord($request,$this->model,[]));
    }

    
    public function show($id)
    {
        return new $this->resource($this->showRecord($this->model, $id));
    }

    public function store(GroupRequest $request)
    {
        $group = $this->storeRecord($request, $this->model);
        return new $this->resource($group);
    }

    public function update(GroupRequest $request, $id)
    {
        $group = $this->updateRecord($request, $this->model, $id);
        return new $this->resource($group);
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
