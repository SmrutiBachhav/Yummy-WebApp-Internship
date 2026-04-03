<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

use function PHPUnit\Framework\fileExists;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $images = Gallery::all();
        return view('admin.pages.gallery', compact('images'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.forms.gallery.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:2048'
        ]);

        $image = $request->image;
        $imageName = time().'_'.$image->getClientOriginalName();

        $image->move(public_path('uploads'), $imageName);
        // $image->move(public_path().'/uploads/'.$imageName);

        $add = Gallery::create([
            'image'=>$imageName
        ]);

        if($add)    return redirect()->route('admin.gallery.index')->with('success', 'Image added successfully :)');
        else        return redirect()->route('admin.gallery.index')->with('error', 'Error adding image :(');
    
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
        $image = Gallery::findOrFail($id);
        return view('admin.forms.gallery.update',compact('image'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'image' => 'required|image|max:2048'
        ]);

        $image = Gallery::findOrFail($id);
        $imageName = $image->image;

        $old_image_path = public_path('/uploads').$imageName;
        if(fileExists($old_image_path)) 
            @unlink($old_image_path);
        
        $image = $request->image;
        $imageName = time().'_'.$image->getClientOriginalName();

        $image->move(public_path('uploads'), $imageName);
        // $image->move(public_path().'/uploads/'.$imageName);

        $edit = Gallery::where('id',$id)->update([
            'image'=>$imageName
        ]);

        if($edit)    return redirect()->route('admin.gallery.index')->with('success', 'Image updated successfully :)');
        else        return redirect()->route('admin.gallery.index')->with('error', 'Error updating image :(');
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $image = Gallery::findOrFail($id)->delete();
        if($image)    return redirect()->route('admin.gallery.index')->with('success', 'Image deleted  successfully :(');
        else        return redirect()->route('admin.gallery.index')->with('error', 'Error deleting image :)');
    
    }
}
