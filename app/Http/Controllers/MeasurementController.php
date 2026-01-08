<?php

namespace App\Http\Controllers;

use App\Models\Measurement;
use Illuminate\Http\Request;

class MeasurementController extends Controller
{
    // Show list OR single record based on search
    public function index(Request $request)
    {
         $search = $request->get('search');

    if ($search) {
        // Find one record by id, name or phone
        $measurement = Measurement::where('id', $search)
            ->orWhere('name', 'LIKE', "%$search%")
            ->orWhere('phone', 'LIKE', "%$search%")
            ->first();

        if ($measurement) {
            // ✅ go to show.blade.php
            return view('show', compact('measurement'));
        } else {
            return redirect()->route('measurements.index')
                ->with('error', '⚠️ معاف کیجیے، آپ کے تلاش کے مطابق کوئی ریکارڈ موجود نہیں۔');
        }
    }

    // Default → show list with pagination
    $measurements = Measurement::orderBy('id', 'desc')->paginate(2);

    return view('index', compact('measurements'));
    }

    // Store new record
    public function store(Request $request)
    {

        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:20|unique:measurements,phone',
        ]);

        Measurement::create($request->all());

        return redirect()->route('show_all')
            ->with('success', 'Record added successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $measurement = Measurement::findOrFail($id);
        return view('edit', compact('measurement'));
    }

    // Update record
    public function update(Request $request, $id)
    {
        $measurement = Measurement::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:20|unique:measurements,phone,' . $measurement->id,
        ]);

        $measurement->update($request->all());

        return redirect()->route('show_all')
            ->with('success', 'Record updated successfully!');
    }

    // Delete record
    public function destroy($id)
    {
        $measurement = Measurement::findOrFail($id);
        $measurement->delete();

        return redirect()->route('measurements.index')
            ->with('success', 'Record deleted successfully!');
    }


    public function show_all(Request $request)
    {
         $search = $request->get('search');

    if ($search) {
        // Find one record by id, name or phone
        $measurement = Measurement::where('id', $search)
            ->orWhere('name', 'LIKE', "%$search%")
            ->orWhere('phone', 'LIKE', "%$search%")
            ->first();

        if ($measurement) {
            // ✅ go to show.blade.php
            return view('show_all', compact('measurement'));
        } else {
            return redirect()->route('show_all')
                ->with('error', 'No record found.');
        }
    }

    // Default → show list with pagination
    $measurements = Measurement::orderBy('id', 'desc')->paginate(2);

    return view('show_all', compact('measurements'));

    }



}
