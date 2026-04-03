<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index() {
        return response()->json([
            'about'=>About::first()
        ]);
    }

    public function update(Request $request, $id) {
        $request->validate([
            'img1'=>'nullable|image|mimes:jpg,png,jpeg',
            'description'=>'sometimes|string',
            'features'=>'sometimes|string',
            'subDescription'=>'sometimes|string',
            'video'=>'nullable|mimes:mp4|max:20480' //20MB
        ]);

        $about = About::findOrFail($id);

        //IMAGE UPDATE
        if($request->hasFile('img1')) {
            if($about->img1 && file_exists(public_path('uploads/'.$about->img1))) {
                    unlink(public_path('uploads/'.$about->img1));
                }

            $image = $request->file('img1');
            $imageName = time().'.'.$image->getClientOriginalName();
            $image->move(public_path('uploads/'),$imageName);
            
            $about->img1 = $imageName;
        }

        //VIDEO UPDATE
        if($request->hasFile('video')) {
            if($about->video && file_exists(public_path('uploads/'.$about->video))) {
                    unlink(public_path('uploads/'.$about->video));
                }

            $video = $request->file('video');
            $videoName = time().'.'.$video->getClientOriginalName();
            $video->move(public_path('uploads/'),$videoName);
            
            $about->video = $videoName;
        }



        foreach (['description','features','subDescription','bookContact'] as $field) {
            if ($request->has($field)) {
                $about->$field = $request->$field;
            }
        }

        $about->save();

        // $about ->update([
        //     'description'=>$request->description,
        //     'features'=>$request->features,
        //     'subDescription'=>$request->subDescription,
        //     'video'=>$request->video,
        // ]);
        // $about->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'About updated'
        ]);
    }
}
