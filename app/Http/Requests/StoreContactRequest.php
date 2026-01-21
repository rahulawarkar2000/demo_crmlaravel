<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
   public function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name'  => 'nullable|string|max:255',
            'company'    => 'nullable|string|max:255',
            'emails'     => 'required|array|min:1',
            'emails.*'   => 'email',
            'phones'     => 'required|array|min:1',
            'phones.*'   => 'string|min:10',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        ];
    }

}
