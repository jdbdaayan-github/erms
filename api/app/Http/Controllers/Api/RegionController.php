<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Region;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    public function index()
{
    // Dadagdag lang natin ang ->withCount('offices')
    $regions = Region::where('deleted', false)
                     ->withCount('offices') // Ito ang magdadagdag ng 'offices_count' property
                     ->orderBy('region_id', 'asc')
                     ->get();

    return response()->json($regions);
}
}
