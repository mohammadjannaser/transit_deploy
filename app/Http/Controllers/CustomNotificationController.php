<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomNotificationRequest;
use App\Http\Resources\CustomNotificationResource;
use App\Models\CustomNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CustomNotificationController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->limit;
        $search = $request->query('search');
        $query = CustomNotification::search($search);
        $totalRows = $query->count();
        if ($perPage == "-1") {
            $perPage = $totalRows;
        }
        $query = $query->latest()->paginate($perPage);
        return CustomNotificationResource::collection($query);
    }
    public function store(CustomNotificationRequest $request)
    {
        $validated = $request->validated();
        $validated['current_date'] = Carbon::now();
        CustomNotification::create($validated);
        return response()->json(['success' => true]);
    }
    public function show(CustomNotification $customNotification)
    {
        return CustomNotificationResource::make($customNotification);
    }
    public function update(CustomNotificationRequest $request, CustomNotification $customNotification)
    {
        $customNotification->update($request->validated());
        return response()->json(['success' => true]);
    }
    public function destroy($id)
    {
        $notification = CustomNotification::findOrFail($id);
        $notification->delete();
        return response()->noContent();
    }
}
