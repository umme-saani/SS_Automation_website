<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\{Lead};

class LeadFormController extends Controller
{
    //
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * Name
     * City
     * Location
     * Email
     * Mobile
     * Address
     * Message
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string|max:10000',
            'address' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:100',
            'page_url' => 'nullable|string'
        ]);

        $lead = new Lead;

        $lead->firstname = $request->first_name;
        $lead->lastname = $request->last_name;
        $lead->email = $request->email;
        $lead->phone = $request->phone;
        $lead->address = $request->address;
        $lead->subject = $request->subject;
        $lead->message = $request->message;
        // The page address is filled in automatically; keep what fits the column (100)
        $lead->page_url = Str::limit((string) $request->page_url, 100, '');

        $lead->save();

        $message = array('status'=>200, 'message'=>setting('site.get_in_touch_message'));
        return response()->json($message);
    }
}

