<?php

namespace App\Services;

use App\Models\Contact;
use App\Models\ContactMergeHistory;
use Illuminate\Support\Facades\DB;

class ContactMergeService
{
    public function merge(int $masterId, array $secondaryIds): void
    {
        DB::transaction(function () use ($masterId, $secondaryIds) {

            $master = Contact::with(['emails','phones','customFields'])
                ->findOrFail($masterId);

            foreach ($secondaryIds as $secondaryId) {

                if ($secondaryId == $masterId) {
                    continue;
                }

                $secondary = Contact::with(['emails','phones','customFields'])
                    ->findOrFail($secondaryId);

                // 🔹 Full snapshot (NO DATA LOSS)
                ContactMergeHistory::create([
                    'master_contact_id' => $master->id,
                    'merged_contact_id' => $secondary->id,
                    'merged_data' => $secondary->toJson(),
                ]);

                // 🔹 Merge Emails (no duplicates)
                foreach ($secondary->emails as $email) {
                    if (!$master->emails()->where('email', $email->email)->exists()) {
                        $master->emails()->create([
                            'email' => $email->email,
                            'is_primary' => false
                        ]);
                    }
                }

                // 🔹 Merge Phones (no duplicates)
                foreach ($secondary->phones as $phone) {
                    if (!$master->phones()->where('phone', $phone->phone)->exists()) {
                        $master->phones()->create([
                            'phone' => $phone->phone,
                            'is_primary' => false
                        ]);
                    }
                }

                // 🔹 Merge Custom Fields (conflict-safe)
                foreach ($secondary->customFields as $scf) {

                    $masterValue = $master->customFields()
                        ->where('custom_field_id', $scf->custom_field_id)
                        ->first();

                    if (!$masterValue) {
                        $master->customFields()->create([
                            'custom_field_id' => $scf->custom_field_id,
                            'value' => $scf->value
                        ]);
                    } elseif ($masterValue->value !== $scf->value) {
                        // Conflict → history
                        ContactMergeHistory::create([
                            'master_contact_id' => $master->id,
                            'merged_contact_id' => $secondary->id,
                            'merged_data' => json_encode([
                                'custom_field_id' => $scf->custom_field_id,
                                'secondary_value' => $scf->value
                            ])
                        ]);
                    }
                }

                // 🔹 Soft delete secondary (recoverable)
                $secondary->delete();
            }
        });
    }
}
