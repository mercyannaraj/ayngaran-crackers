<?php
namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller {

    public function store(Request $request) {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'nullable|string|max:100',
            'phone'      => 'required|string|max:15',
            'email'      => 'required|email',
            'subject'    => 'required|string',
            'message'    => 'required|string|max:1000',
        ]);

        $name = trim($request->first_name . ' ' . $request->last_name);

        Enquiry::create([
            'name'    => $name,
            'phone'   => $request->phone,
            'email'   => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return back()->with('success', '✅ Enquiry submit ஆச்சு! விரைவில் தொடர்புகொள்கிறோம்.');
    }
}