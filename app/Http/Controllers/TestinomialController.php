<?php

namespace App\Http\Controllers;

use App\Models\Testinomial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use function PHPUnit\Framework\fileExists;

class TestinomialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // return "Hello";
        $testinomials = Testinomial::all();
        return view('admin.forms.testinomial.testinomials', compact('testinomials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.forms.testinomial.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = Validator::make(
            $request->all(),[
                'author' => 'required|string',
                'job' => 'required|string',
                'feedback' => 'required|string',
                'rating' => 'required|numeric|min:0|max:5',
                'image' => 'required|image|max:2048'
            ]
        );

        if($validateData->fails()) {
            return redirect()->route('admin.testinomial.create')->withErrors($validateData)->withInput();
        }

        $image = $request->file('image');
        $imageName = time().'_'.$image->getClientOriginalName();
        // $image->move(public_path().'/uploads'.$imageName);
        $image->move(public_path('uploads'),$imageName);

        $add = Testinomial::create([
            'author'=>$request->author,
            'job'=>$request->job,
            'feedback'=>$request->feedback,
            'rating'=>$request->rating,
            'image'=>$imageName
        ]);

        if($add)   return redirect()->route('admin.testinomial.index')->with('success','Data added successfully :)');
        else    return redirect()->route('admin.testinomial.index')->with('error','Error adding testinomial :(');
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
        $testinomial = Testinomial::findOrFail($id);
        return view('admin.forms.testinomial.update',compact('testinomial'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validateData = Validator::make(
            $request->all(),[
                'author' => 'required|string',
                'job' => 'required|string',
                'feedback' => 'required|string',
                'rating' => 'required|numeric|min:0|max:5',
                'image' => 'nullable|image|max:2048'
            ]
        );

        if($validateData->fails()) {
            return redirect()->route('admin.testinomial.create')->withErrors($validateData)->withInput();
        }

        $testinomial = Testinomial::findOrFail($id);
        $image_name = $testinomial->image;

        if($request->hasFile('image')) {
            $old_image_path = public_path('uploads/').$testinomial->image;
            if(fileExists($old_image_path)) {
                @unlink($old_image_path);
            }

            //new image
            $image = $request->file('image');
            $image_name = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads'),$image_name);
        }

        $testinomial = Testinomial::where('id',$id)->update([
            'author'=>$request->author,
            'job'=>$request->job,
            'feedback'=>$request->feedback,
            'rating'=>$request->rating,
            'image'=>$image_name,
        ]);

        if($testinomial) return redirect()->route('admin.testinomial.index')->with('success', 'Testinomial updated successfully :)');
        else return redirect()->route('admin.testinomial.index')->with('error', 'Error updating data :)');
        // return($request->all());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $testinomial = Testinomial::findOrFail($id)->delete();
        if($testinomial) return redirect()->route('admin.testinomial.index')->with('success', 'Testinomial deleted successfully :(');
        else return redirect()->route('admin.testinomial.index')->with('error', 'Error deleting data :)');
    }
}
