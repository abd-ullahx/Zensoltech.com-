<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class AdminContactController extends Controller
{
    //
     // 📩 Show all contact messages
    public function index()
    {
        $contacts = Contact::latest()->paginate(10);
        return view('admin.contact', compact('contacts'));
    }

      // 👁️ View single message
    public function show($id)
    {
        $contact = Contact::findOrFail($id);

        // Auto mark as read when opened
        if ($contact->status === 'new') {
            $contact->update(['status' => 'read']);
        }

        return view('admin.contact-show', compact('contact'));
    }

    // 🔄 Update status manually (read / replied)
    public function updateStatus(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);

        $request->validate([
            'status' => 'required|in:new,read,replied',
        ]);

        $contact->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status updated successfully!');
    }

    // 🗑️ Delete contact message
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->back()->with('success', 'Message deleted successfully!');
    }
    
}
