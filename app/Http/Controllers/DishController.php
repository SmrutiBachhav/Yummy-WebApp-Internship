<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Validator;

class DishController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dishes = Dish::with('category')->get();
        $categories = Category::with('dishes')->get();
        // return $dishes;
        return view('admin.pages.menu',compact('dishes', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.forms.menu.dishes.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = Validator::make(
           $request->all(),
           [
            'name'=>'required|string',
            'category'=>'required|exists:categories,id',
            'description'=>'required|string',
            'price'=>'required|numeric|min:0',
            'image'=>'required|image|max:2048'
           ] 
        );

        if($validateData->fails()) {
            return redirect()->route('admin.menu.dish.create')->withErrors($validateData)->withInput();
        }

        $image = $request->file('image');
        $name = $image->getClientOriginalName();
        $imageName = time().'_'.$name;
        $image->move(public_path('uploads'),$imageName);
        // $image->move(public_path().'/uploads',$imageName);

        $dish = Dish::create([
            'name'=>$request->name,
            'category_id'=>$request->category,
            'description'=>$request->description,
            'price'=>$request->price,
            'image'=>$imageName
        ]);
        return redirect()->route('admin.menu.dish.index')->with('success', 'Dish added successfully :)');
        // return($request->all());
        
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
        $dish = Dish::findOrFail($id);
        $categories = Category::all();
        return view('admin.forms.menu.dishes.update',compact('dish', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validateData = Validator::make(
           $request->all(),
           [
            'name'=>'required|string',
            'category'=>'required|exists:categories,id',
            'description'=>'required|string',
            'price'=>'required|numeric|min:0',
            'image'=>'nullable|image|max:2048'
           ] 
        );

        if($validateData->fails()) {
            return redirect()->route('admin.menu.dish.index')->withErrors($validateData)->withInput();
        }

        $dish = Dish::findOrFail($id);

        //old image name
        $imageName = $dish->image;

        if($request->hasFile('image')) {
            $old_image_path = public_path('uploads/').$dish->image;
            if(file_exists($old_image_path)) {
                @unlink($old_image_path);
            }

            //new image
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads'),$imageName);
        }
        
        $dish = Dish::where('id',$id)->update([
            'name'=>$request->name,
            'category_id'=>$request->category,
            'description'=>$request->description,
            'price'=>$request->price,
            'image'=>$imageName
        ]);
        if($dish) return redirect()->route('admin.menu.dish.index')->with('success', 'Dish updated successfully :)');
        else return redirect()->route('admin.menu.dish.index')->with('error', 'Error updating data :)');
        // return($request->all());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Dish::findOrFail($id)->delete();
        return redirect()->route('admin.menu.dish.index')->with('success', 'Dish Removed successfully : |');
    }
}
