<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use Illuminate\Support\Facades\DB;
use App\Models\Contact;
use App\Models\ContactCustomField;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contacts.index');
    }

    public function store(StoreContactRequest $request)
    {
        DB::transaction(function () use ($request) {

            $contact = Contact::create($request->only('first_name','last_name','company'));

            foreach ($request->emails as $i => $email) {
                $contact->emails()->create([
                    'email' => $email,
                    'is_primary' => $i === 0
                ]);
            }

            foreach ($request->phones as $i => $phone) {
                $contact->phones()->create([
                    'phone' => $phone,
                    'is_primary' => $i === 0
                ]);
            }

              foreach ($request->custom_fields ?? [] as $fieldId => $value) {
                ContactCustomField::create([
                    'contact_id' => $contact->id,
                    'custom_field_id' => $fieldId,
                    'value' => $value
                ]);
            }

            if ($request->hasFile('profile_image')) {
                $path = $request->file('profile_image')->store('contacts', 'public');
                $contact->update(['profile_image' => $path]);
            }

        });

        return response()->json(['message' => 'Contact created']);
    }

    public function show(Contact $contact)
    {
        return response()->json(
            $contact->load('emails','phones')
        );
    }

    public function update(UpdateContactRequest $request, Contact $contact)
    {
        DB::transaction(function () use ($request, $contact) {

            $contact->update($request->only('first_name','last_name','company'));

            $contact->emails()->delete();
            foreach ($request->emails as $i => $email) {
                $contact->emails()->create([
                    'email' => $email,
                    'is_primary' => $i === 0
                ]);
            }

            $contact->phones()->delete();
            foreach ($request->phones as $i => $phone) {
                $contact->phones()->create([
                    'phone' => $phone,
                    'is_primary' => $i === 0
                ]);
            }
            foreach ($request->custom_fields ?? [] as $fieldId => $value) {
            ContactCustomField::updateOrCreate(
                [
                        'contact_id' => $contact->id,
                        'custom_field_id' => $fieldId
                    ],
                    ['value' => $value]
                );
            }
            if ($request->hasFile('profile_image')) {
                $path = $request->file('profile_image')->store('contacts', 'public');
                $contact->update(['profile_image' => $path]);
            }

        });

        return response()->json(['message' => 'Contact updated']);
    }

    public function destroy(Contact $contact)
{
    $contact->delete(); // soft delete
    return response()->json(['message' => 'Deleted']);
}

   
 public function filter(Request $request)
{
    $q = Contact::query()
        ->with(['emails', 'phones'])
        ->whereNull('deleted_at');

    if ($request->keyword) {
        $q->where(function ($query) use ($request) {
            $query->where('first_name', 'like', "%{$request->keyword}%")
                  ->orWhere('last_name', 'like', "%{$request->keyword}%")
                  ->orWhere('company', 'like', "%{$request->keyword}%")
                  ->orWhereHas('emails', fn ($e) =>
                        $e->where('email', 'like', "%{$request->keyword}%"))
                  ->orWhereHas('phones', fn ($p) =>
                        $p->where('phone', 'like', "%{$request->keyword}%"));
        });
    }

    return response()->json($q->latest()->get());
}




}

