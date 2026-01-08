<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Measurement;
use Illuminate\Http\Request;

class MeasurementApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    //Get all records OR search by id, name, phone.
    public function index(Request $request)

    {
     $search = $request->get('search');
     if($search)
        {
            $measurement = Measurement::where('id', $search)
            ->orWhere('name', 'like', "%search%")
            ->orWhere('phone', 'like', "%search%")
            ->get();

            if($measurement->isEmpty())
            {
                return response()->json([
                    'success' => false,
                    'message' => 'No record found'
                ], 400);
            }

            return response()->json([
                'success' => true,
                'data' => $measurement
            ], 200);
        }

        //Default show pagination list
        $measurement = Measurement::orderBy('id', 'dec')->paginate(5);
        return response()->json([
            'success' => true,
            'data' => $measurement
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'serial_no'=>'required|string|max:255',
            'name'  => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:measurements,phone',
            'cloth_length' => 'nullable|string|max:50',
            'sleeve' => 'nullable|string|max:50',
            'chest' => 'nullable|string|max:50',
            'waist' => 'nullable|string|max:50',
            'hip' => 'nullable|string|max:50',
            'shoulder' => 'nullable|string|max:50',
            'bottom_width' => 'nullable|string|max:50',
            'trouser' => 'nullable|string|max:50',
            'collar' => 'nullable|string|max:50',
            'cuff' => 'nullable|string|max:50',
            'front' => 'nullable|string|max:50',
            'side' => 'nullable|string|max:50',
            'collar_band' => 'nullable|string|max:50',
            'cuffs' => 'nullable|string|max:50',
            'shalwar_extra' => 'nullable|string|max:50',
            'plate' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);
        $measurement = Measurement::create($validated);
        return response()->json([
            'success' => true,
            'message' => 'Record created successfully',
            'data' => $measurement
        ],201);
    }

    /**
     * show a single record by ID
     */
    public function show( $id)
    {
        $measurement = Measurement::find($id);

        if(!$measurement)
        {
            return response()->json([
                'success' => false,
                'message' => 'Record not found'
            ], 400);
        }

        return response()->json([
            'success' => true,
            'data' => $measurement
        ],200);
    }

    /**
     * Update a record by id
     */
    public function update(Request $request, $id)
    {
        $measurement = Measurement::find($id);

        if(!$measurement)
        {
            return response()->json([
                'success' => 'false',
                'message' => 'Record not found'
            ],400);
        }

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:20|unique:measurements,phone,' . $measurement->id,
            'cloth_length' => 'nullable|string|max:50',
            'sleeve' => 'nullable|string|max:50',
            'chest' => 'nullable|string|max:50',
            'waist' => 'nullable|string|max:50',
            'hip' => 'nullable|string|max:50',
            'shoulder' => 'nullable|string|max:50',
            'bottom_width' => 'nullable|string|max:50',
            'trouser' => 'nullable|string|max:50',
            'collar' => 'nullable|string|max:50',
            'cuff' => 'nullable|string|max:50',
            'front' => 'nullable|string|max:50',
            'side' => 'nullable|string|max:50',
            'collar_band' => 'nullable|string|max:50',
            'cuffs' => 'nullable|string|max:50',
            'shalwar_extra' => 'nullable|string|max:50',
            'plate' => 'nullable|string|max:50',
            'notes' => 'nullable|string',

        ]);

        $measurement->update($validated);
        return response()->json([
            'success' => true,
            'message' => 'Record Updated Successfully',
            'data' =>$measurement
        ],200);

    }

    /**
     * Remove or deleted single Record
     */
    public function destroy($id)
    {
        $measurement = Measurement::find($id);
     if(!$measurement)
     {
        return response()->json([
            'success' => false,
             'message' => 'Record not found',

        ],400);
     }
     $measurement->delete();

     return response()->json([
        'success' => true,
        'message' => 'Record deleted successfully'
     ],200);
    }
}
