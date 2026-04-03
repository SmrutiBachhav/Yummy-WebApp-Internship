<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contact = Contact::first();
        return view('admin.pages.contact', compact('contact'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        $contact = Contact::first();
        return view('admin.forms.contact.update', compact('contact'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'address' => 'sometimes|string',
            'contact' => 'sometimes|string',
            'email' => 'sometimes|email',
            'timings' => 'sometimes|string'
        ]);

        $contact = Contact::findOrFail($id);
        foreach(['address','contact','email','timings'] as $field) {
            if($request->exists($field)) {
                $contact->$field = $request->$field;
            }
        }

        if($contact->save())   return redirect()->route('admin.contact.index')->with('success', 'Details updated successfully :)'); 
        else  return redirect()->route('admin.contact.index')->with('error', 'Error updating data !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
