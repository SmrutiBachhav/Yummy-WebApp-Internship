<?php

namespace App\Http\Controllers;

use App\Mail\bookingemail;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookings = Booking::all();
        return view('admin.pages.booking', compact('bookings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.pages.booktable');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = Validator::make(
            $request->all(),[
                'name'=>'required|string',
                'email'=>'required|email',
                'phone'=>'required|string',
                'date'=>'required|date',
                'time'=>'required|date_format:H:i',
                'people'=>'required|integer',
                'message'=>'nullable|string'
            ]        
        );

        if($validateData->fails()) return redirect()->back()->withErrors($validateData)->withInput();

        // dd($request->all());
        $add = Booking::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'date'=>$request->date,
            'time'=>$request->time,
            'people'=>$request->people,
            'message'=>$request->message,
            'status' => 'pending',  
        ]);

        $details = [
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'date'=>$request->date,
            'time'=>$request->time,
            'people'=>$request->people,
            'message'=>$request->message,
            'status' => 'pending',
            'action'=>'admin'
        ];

        // $userEmail = $request->email;
       
        $adminEmail = 'bachhavsmruti@gmail.com';
      
        $adminMessage = 'A new booking has arrived :)';
        // $message = 'Welcome to the world of Delicious food :P';
        try {
            Mail::to($adminEmail)->send(new bookingemail($adminMessage, $details));

            return back()->with('success', 'Thanks for booking your stay with us :)');
        } catch (\Exception $e) {
            return back()->with('error', 'Unable to submit form :(');
        }
        // if($add) return redirect()->back()->with('success','Booked :)');
        // else    return redirect()->back()->with('error','Error :)');

    }

    public function approve(string $id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->status !== 'pending') {
            return back();
        }

       $status = Booking::where('id',$id)->update([
            'status' => 'approved'
        ]);

        $details = [
            'name' => $booking->name,
            'email' => $booking->email,
            'phone' => $booking->phone,
            'date' => $booking->date,
            'time' => $booking->time,
            'people' => $booking->people,
            'message' => $booking->message,
            'status' => $booking->status,
            'action' => 'approved',
        ];

        $userMessage = 'Your booking has been approved :)';

        Mail::to($booking->email)
            ->send(new bookingemail($userMessage, $details));

        return back()->with('success', 'Booking approved & mail sent');
    }

    public function decline(string $id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->status !== 'pending') {
            return back();
        }

        $status = Booking::where('id',$id)->update([
            'status' => 'decline'
        ]);

        $details = [
            'name' => $booking->name,
            'email' => $booking->email,
            'phone' => $booking->phone,
            'date' => $booking->date,
            'time' => $booking->time,
            'people' => $booking->people,
            'message' => $booking->message,
            'status' => $booking->status,
            'action' => 'declined',
        ];

        $userMessage = 'Unfortunately, your booking was declined :(';

        Mail::to($booking->email)
            ->send(new bookingemail($userMessage, $details));

        return back()->with('success', 'Booking declined & mail sent');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
