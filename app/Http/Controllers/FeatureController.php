<?php

namespace App\Http\Controllers;

use App\Models\Feature;
use Illuminate\Http\Request;

class FeatureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $features = Feature::all();
        return view('admin.forms.features.features', compact('features'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.forms.features.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'feature'=>'required|string',
            'description'=>'required|string',
        ]);

        $add = Feature::create([
            'feature' => $request->feature,
            'description' => $request->description
        ]);

        if($add) return redirect()->route('admin.features.index')->with('success', 'Data added successfully :)');
        else return redirect()->route('admin.features.index')->with('error', 'Error adding data :(');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $feature = Feature::findOrFail($id);
        return view('admin.forms.features.update', compact('feature'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'feature' => 'required|string',
            'description' => 'required|string'
        ]);

        $feature = Feature::where('id',$id)->update([
            'feature' => $request->feature,
            'description' => $request->description,
        ]);

        if($feature) return redirect()->route('admin.features.index')->with('success', 'Data updated successfully :)');
        else return redirect()->route('admin.features.index')->with('error', 'Error updating data :(');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $feature = Feature::where('id',$id)->delete();
        if($feature) return redirect()->route('admin.features.index')->with('success', 'Data deleted successfully :(');
        else return redirect()->route('admin.features.index')->with('error', 'Error deleting data :)');
    }
}
