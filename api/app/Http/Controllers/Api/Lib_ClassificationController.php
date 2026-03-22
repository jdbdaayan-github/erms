<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Lib_ClassificationResource;
use App\Models\Lib_Classification;
use Illuminate\Http\Request;

class Lib_ClassificationController extends Controller
{
    public function index(Request $request)
    {
        $query = Lib_Classification::query()
            ->withCount('series');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('class_name', 'like', "%$s%")
                ->orWhere('class_code', 'like', "%$s%");
            });
        }
        $results = $query->get();

        return response()->json($results);
    }
}
