<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCoursRequest extends FormRequest
{
    public function authorize(): bool { return true; }

public function rules(): array
{
    return [
        'intitule'      => ['required', 'string', 'max:255'],
        'code'          => ['required', 'string', 'unique:cours,code'],
        'credits'       => ['required', 'integer', 'min:1', 'max:10'],
        'niveau'        => ['required', 'in:L1,L2,L3,M1,M2'],
        'semestre'      => ['required', 'in:S1,S2'],
        'professeur_id' => ['required', 'exists:professeurs,id'],
    ];
}
}
