<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = Auth::user();
        return $user instanceof User && ($user->isProfesseur() || $user->isAdmin());
    }

public function rules(): array
{
    return [
        'etudiant_id' => ['required', 'exists:etudiants,id'],
        'cours_id'    => ['required', 'exists:cours,id'],
        'note_td'     => ['nullable', 'numeric', 'min:0', 'max:20'],
        'note_exam'   => ['nullable', 'numeric', 'min:0', 'max:20'],
    ];
}
}
