<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    public function contactUs()
    {
        return view('users.contactUs');
    }

    public function adminContactMsg()
    {
        $msg_count = Contact::count();
        $message = Contact::with('user')->paginate(3);

        return view('admin.adminContactMsg', compact('message', 'msg_count'));
    }

    public function deleteContactMsg($id)
    {
        Contact::where('id', $id)->delete();

        return back()->with('success', "Contact Message was deleted successfully");
    }

    public function submitMsg(Request $request)
    {
        // Validate message
        $request->validate([
            'msg' => 'required|string|max:5000',
        ], [
            'msg.required' => 'Please enter a message before sending.',
            'msg.string'   => 'The message must be a valid text.',
            'msg.max'      => 'The message cannot exceed 5000 characters.',
        ]);

        Contact::create([
            'user_id' => Auth::user()->id,
            'contact_message' => $request->msg,
        ]);

        return back()->with(['success' => 'Your message has been sent']);
    }
}
