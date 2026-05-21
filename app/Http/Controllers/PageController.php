<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        return view('services');
    }

    public function products()
    {
        return view('products.index');
    }

    public function clients()
    {
        return view('clients');
    }

    public function contact()
    {
        return view('contact');
    }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'first_name'   => 'required|string|max:100',
            'last_name'    => 'required|string|max:100',
            'email'        => 'required|email|max:255',
            'phone'        => 'nullable|string|max:30',
            'organization' => 'nullable|string|max:200',
            'subject'      => 'required|string|max:200',
            'message'      => 'required|string|min:10|max:3000',
        ]);

        // TODO: Send email notification via Mail::to('famoustechplus@gmail.com')
        // Example:
        // \Mail::to('famoustechplus@gmail.com')->send(new \App\Mail\ContactEnquiry($validated));

        return redirect()->route('contact')
            ->with('success', 'Thank you, ' . $validated['first_name'] . '! Your message has been received. We will get back to you within 24 hours.');
    }
}
