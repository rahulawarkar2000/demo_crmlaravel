<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        $contacts = Contact::with('emails')
            ->latest()
            ->get();

        return view('dashboard', [
            'totalContacts' => Contact::count(),
            'recentContacts' => $contacts
        ]);
        
    }

    
}


