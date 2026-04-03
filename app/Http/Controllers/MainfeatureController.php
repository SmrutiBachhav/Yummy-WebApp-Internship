<?php

namespace App\Http\Controllers;

use App\Models\Mainfeature;
use Illuminate\Http\Request;

class MainfeatureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $features = Mainfeature::all();
        return view('admin.forms.features.mainfeatures.mainfeatures', compact('features'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.forms.features.mainfeatures.create');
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

        $add = Mainfeature::create([
            'feature' => $request->feature,
            'description' => $request->description
        ]);

        if($add) return redirect()->route('admin.mainfeatures.index')->with('success', 'Data added successfully :)');
        else return redirect()->route('admin.mainfeatures.index')->with('error', 'Error adding data :(');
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
        $feature = Mainfeature::findOrFail($id);
        return view('admin.forms.features.mainfeatures.update', compact('feature'));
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

        $feature = Mainfeature::where('id',$id)->update([
            'feature' => $request->feature,
            'description' => $request->description,
        ]);

        if($feature) return redirect()->route('admin.mainfeatures.index')->with('success', 'Data updated successfully :)');
        else return redirect()->route('admin.mainfeatures.index')->with('error', 'Error updating data :(');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $feature = Mainfeature::where('id',$id)->delete();
        if($feature) return redirect()->route('admin.mainfeatures.index')->with('success', 'Data deleted successfully :(');
        else return redirect()->route('admin.mainfeatures.index')->with('error', 'Error deleting data :)');
    }
}

