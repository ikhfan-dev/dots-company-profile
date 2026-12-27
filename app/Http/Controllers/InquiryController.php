<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InquiryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // Honeypot trap for automated spam bots
        if ($request->filled('website')) {
            return redirect()->to(route('home') . '#contact')->with('success', true);
        }

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        if ($validator->fails()) {
            return redirect()->to(route('home') . '#contact')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->to(route('home') . '#contact')->with('success', true);
    }
}
