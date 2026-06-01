<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreEtudiantRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = Auth::user();
        return $user instanceof User && $user->isAdmin();
    }

public function rules(): array
{
    return [
        'name'      => ['required', 'string', 'max:255'],
        'email'     => ['required', 'email', 'unique:users,email'],
        'password'  => ['required', 'min:8'],
        'matricule' => ['required', 'string', 'unique:etudiants,matricule'],
        'section'   => ['required', 'in:A,B,C,D'],
        'niveau'    => ['required', 'in:L1,L2,L3,M1,M2'],
    ];
}
    
}
