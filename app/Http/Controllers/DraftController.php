<?php

namespace App\Http\Controllers;

use App\Http\Requests\DraftRequest;
use App\Http\Resources\DraftResource;
use App\Http\Resources\DraftShowResource;
use App\Models\Draft;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DraftController extends Controller
{
    public function userAllDrafts()
    {
        $id = Auth::id();
        $drafts = Draft::where('user_id', $id)->get();
        return DraftResource::collection($drafts);
    }
    public function storeDraft(DraftRequest $request)
    {
        $validated = $request->validated();
        $validated['user_id'] = Auth::id();
        Draft::create($validated);
        return response()->json(['message' => 'draft created successfully']);
    }
    public function retriveDraft($id)
    {
        $draft=Draft::findOrFail($id);
        $retrivedDraft = $draft;
        $draft->delete();
        return DraftShowResource::make($retrivedDraft);

    }
    public function deleteDraft($id)
    {
        $draft = Draft::where('id', $id)->first();
        $draft->delete();
        return response()->noContent();
    }
}
