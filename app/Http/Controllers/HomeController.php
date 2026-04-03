<?php
namespace App\Http\Controllers;

use App\Models\Home;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HomeController extends Controller
{
    public function index()
    {
        $home = Home::first();
        return view('admin.forms.home.home', compact('home'));
    }

    public function edit(string $id)
    {
        $home = Home::findOrFail($id);
        return view('admin.forms.home.update', compact('home'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'tagline' => 'sometimes|string',
            'description' => 'sometimes|string',
            'image' => 'nullable|image|max:2048'
        ]);

        $home = Home::findOrFail($id);

        if ($request->hasFile('image')) {
            if ($home->image && File::exists(public_path('uploads/' . $home->image))) {
                File::delete(public_path('uploads/' . $home->image));
            }

            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads'), $imageName);

            $home->image = $imageName;
        }

        if ($request->filled('tagline')) {
            $home->tagline = $request->tagline;
        }

        if ($request->filled('description')) {
            $home->description = $request->description;
        }

        $home->save();

        return redirect()->route('admin.home.index')
            ->with('success', 'Details updated successfully');
    }
}
