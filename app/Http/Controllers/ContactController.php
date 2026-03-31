<?php

namespace App\Http\Controllers;
use App\Models\Contact;

use Illuminate\Http\Request;

class ContactController extends Controller
{
        public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
         
            'message' => 'required|string',
        ]);

        Contact::create($request->only('name', 'email', 'message'));

        return back()->with('success', 'Votre message a été envoyé avec succès !');
    }

    // Admin dashboard
    public function index()
    {
        $contacts = Contact::latest()->get();
        return view('admin.contacts', compact('contacts'));
    }

    // Optional: delete message
    public function destroy($id)
    {
        Contact::destroy($id);
        return back()->with('success', 'Message supprimé avec succès.');
    }

}
