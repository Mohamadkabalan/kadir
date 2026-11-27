<?php

namespace App\Http\Controllers;

use App\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:50'],
            'msg_subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        try {
            $contact = new Contact();
            $contact->name = $data['name'];
            $contact->email = $data['email'];
            $contact->phone_number = $data['phone_number'];
            $contact->msg_subject = $data['msg_subject'];
            $contact->message = $data['message'];
            $contact->save();

            return response()->json(['status' => 200, 'message' => 'Your message has been sent successfully']);
        } catch (\Exception $e) {
            report($e);

            return response()->json(['status' => 500, 'message' => 'Message not sent ,Please contact our office']);
        }
    }
}
