<?php

namespace App\Http\Controllers;

use App\Models\Chef;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use function PHPUnit\Framework\fileExists;

class ChefController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chefs = Chef::all();
        return view('admin.pages.chefs',compact('chefs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.forms.chef.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = Validator::make(
            $request->all(),[
                'name'=>'required|string',
                'position'=>'required|string',
                'description'=>'required|string',
                'image'=>'required|image|max:2048'
            ]
        );

        if($validateData->fails()) return redirect()->route('admin.chefs.index')->withErrors($validateData)->withInput();
        
        $image = $request->file('image');
        $imageName = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('uploads'), $imageName);

        $add = Chef::create([
            'name'=>$request->name,
            'position'=>$request->position,
            'description'=>$request->description,
            'image'=>$imageName
        ]);

        if($add) return redirect()->route('admin.chefs.index')->with('success', 'Data added successfully :)');
        else    return redirect()->route('admin.chefs.index')->with('error', 'Error adding data :(');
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
        $chef = Chef::findOrFail($id);
        return view('admin.forms.chef.update',compact('chef'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validateData = Validator::make(
            $request->all(),[
                'name'=>'required|string',
                'position'=>'required|string',
                'description'=>'required|string',
                'image'=>'nullable|image|max:2048'
            ]
        );

        if($validateData->fails()) return redirect()->route('admin.chefs.index')->withErrors($validateData)->withInput();
        
        $chef = Chef::findOrFail($id);
        $imageName = $chef->image;
        
        if($request->hasFile('image')) {
            $old_image_path = public_path('uploads/').$chef->image;
            if(fileExists($old_image_path)) 
                @unlink($old_image_path);

            //new image
            $new_image = $request->file('image');
            $imageName = time().'_'.$new_image->getClientOriginalName();
            $new_image->move(public_path('uploads'),$imageName);
        }
    
        $add = Chef::where('id',$id)->update([
            'name'=>$request->name,
            'position'=>$request->position,
            'description'=>$request->description,
            'image'=>$imageName
        ]);

        if($add) return redirect()->route('admin.chefs.index')->with('success', 'Data updated successfully :)');
        else    return redirect()->route('admin.chefs.index')->with('error', 'Error updating data :(');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $chef = Chef::findOrFail($id)->delete();
        if($chef) return redirect()->route('admin.chefs.index')->with('success', 'Chef removed successfully :(');
        else return redirect()->route('admin.chefs.index')->with('error', 'Error deleting data :)');
    }
}
