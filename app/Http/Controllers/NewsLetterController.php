<?php

namespace App\Http\Controllers;

use App\Newsletter;
use Illuminate\Http\Request;

class NewsLetterController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        try {
            $newsletter = new Newsletter();
            $newsletter->email = $data['email'];
            $newsletter->save();

            return response()->json(['status' => 200, 'message' => 'Your message has been sent successfully']);
        } catch (\Exception $e) {
            report($e);

            return response()->json(['status' => 500, 'message' => 'Message not sent ,Please contact our office']);
        }
    }
}
