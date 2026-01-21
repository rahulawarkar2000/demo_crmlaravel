<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;

class ContactApiController extends Controller
{
    public function index()
    {
        return Contact::with('emails')
            ->latest()
            ->get();
    }
}
