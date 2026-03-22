<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lib_Record_Series;
use Illuminate\Http\Request;

class Lib_RecordSeriesController extends Controller
{
    public function index(Request $request)
    {
        $query = Lib_Record_Series::query()
        // Use the relationship name defined in your Model
        ->with('classification') 
        // Only get records where 'deleted' is false (based on your migration)
        ->where('deleted', false);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('series_name', 'like', "%$s%")
                // Search inside the related classification table
                ->orWhereHas('classification', function($subQ) use ($s) {
                    $subQ->where('class_name', 'like', "%$s%")
                        ->orWhere('class_code', 'like', "%$s%");
                });
            });
        }

        // Optional: Filter by specific class_id if passed from the frontend dropdown
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $results = $query->latest()->get();

        return response()->json($results);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'series_name' => 'required|string|max:255',
            'class_id'    => 'required|exists:lib_classifications,class_id',
        ]);

        $series = Lib_Record_Series::create([
            'series_name' => $validated['series_name'],
            'class_id'    => $validated['class_id'],
            'created_by'  => auth()->id(), // Automatically get the logged-in user
            'deleted'     => false,
        ]);

        // Load the classification relationship before returning so the UI can show the name
        $series->load('classification');

        return response()->json($series, 201);
    }

    public function update(Request $request, $id)
    {
        $series = Lib_Record_Series::where('series_id', $id)->first();

        if (!$series) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $validated = $request->validate([
            'series_name' => 'required|string|max:255',
            'class_id'    => 'required|exists:lib_classifications,class_id',
        ]);

        $series->update([
            'series_name' => $validated['series_name'],
            'class_id'    => $validated['class_id'],
            'modified_by' => auth()->id() // I-track kung sino ang huling nag-edit
        ]);

        // I-load ang relationship para updated ang name sa table
        $series->load('classification');

        return response()->json($series);
    }

    public function destroy($id)
    {
        $series = Lib_Record_Series::find( $id );

        if (!$series) {
            return response()->json(['message' => 'Record not found.'], 404);
        }

        $series->update([
            'deleted' => true,
            'modified_by' => auth()->id()
        ]);

        return response()->json(['message' => 'Series moved to trash successfully.']);
    }
}
