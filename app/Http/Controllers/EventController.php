<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Support\Facades\Validator;

use function PHPUnit\Framework\fileExists;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::all();
        return view('admin.pages.events', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.forms.events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = Validator::make(
            $request->all(),[
                'name'=>'required|string',
                'price'=>'required|numeric|min:0',
                'description' => 'required|string',
                'image' => 'required|image|max:2048'
            ]
        );

        if($validateData->fails()) return redirect()->route('admin.events.index')->withErrors($validateData)->withInput();
        
        $image = $request->image;
        $imageName = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('uploads'), $imageName);
        // $image->move(public_path().'/uploads',$imageName);

        $add = Event::create([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imageName
        ]);

        if($add)    return redirect()->route('admin.events.index')->with('success', 'Data added successfully');
        else        return redirect()->route('admin.events.index')->with('error', 'Error adding data');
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
        $event = Event::findOrFail($id);
        return view('admin.forms.events.update',compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validateData = Validator::make(
            $request->all(),[
                'name'=>'required|string',
                'price'=>'required|numeric|min:0',
                'description' => 'required|string',
                'image' => 'nullable|image|max:2048'
            ]
        );

        if($validateData->fails()) return redirect()->route('admin.events.index')->withErrors($validateData)->withInput();
        
        $event = Event::findOrFail($id);
        $imageName = $event->image;
     
        if($request->hasFile('image')) {
            $old_image_path = public_path('uploads/').$event->image;
            if(fileExists($old_image_path)) {
                @unlink($old_image_path);
            }
            //new image
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads'), $imageName);
        }

        $add = Event::where('id',$id)->update([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imageName
        ]);

        if($add)    return redirect()->route('admin.events.index')->with('success', 'Data updated successfully');
        else        return redirect()->route('admin.events.index')->with('error', 'Error updating data');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Event::findOrFail($id)->delete();
        return redirect()->route('admin.events.index')->with('success', 'Event Removed successfully : |');
    }
}
