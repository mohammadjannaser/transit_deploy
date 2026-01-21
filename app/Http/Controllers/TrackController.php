<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Station;
use App\Models\Transit;
use Illuminate\Http\Request;
use App\Http\Requests\TransitRequest;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\TransitResource;
use App\Http\Resources\TransitScreenResource;
use App\Http\Requests\DeleteBySelectionRequest;



class TrackController extends BaseController
{

    public function viewTracking()
    {

        $setting = Setting::first();

        $data = [
            'pageTitle' => $setting->CompanyName,
            'companyName' => $setting->CompanyName,
            'companyLogo' => $setting->logo,
            'supportPhone' => $setting->CompanyPhone,
        ];

        return view('tracking', $data);
    }

/**
     * Track shipment by track number
     */
    public function track(Request $request)
    {
        $request->validate([
            'track_number' => 'required|string|max:50'
        ]);

        $trackNumber = $request->input('track_number');
        
        // Find transit by track number
        $transit = Transit::with(['currentStation', 'journeyLogs', 'user'])
            ->where('track_number', $trackNumber)
            ->first();

        if (!$transit) {
            return response()->json([
                'success' => false,
                'message' => 'No shipment found with tracking number: ' . $trackNumber
            ], 404);
        }

        // Return as resource
        return response()->json([
            'success' => true,
            'data' => new \App\Http\Resources\TransitScreenResource($transit)
        ]);
    }

}