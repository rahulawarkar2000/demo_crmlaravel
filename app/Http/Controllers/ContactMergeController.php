<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ContactMergeService;
use App\Models\Contact;
use App\Models\ContactMergeHistory;

class ContactMergeController extends Controller
{
    public function merge(Request $request, ContactMergeService $service)
    {
        $request->validate([
            'master_id' => 'required|exists:contacts,id',
            'secondary_ids' => 'required|array|min:1'
        ]);

        $service->merge(
            $request->master_id,
            $request->secondary_ids
        );

        return response()->json([
            'message' => 'Contacts merged successfully'
        ]);
    }
    public function history(Contact $contact)
    {
        return ContactMergeHistory::where('master_contact_id',$contact->id)
            ->latest()
            ->get();
    }

}

