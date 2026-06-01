<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UpdateEtudiantRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var User|null $user */
        $user = Auth::user();
        return $user instanceof User && $user->isAdmin();
    }

    public function rules(): array
    {
        $etudiant = $this->route('etudiant');
        $userId = $etudiant->user_id;

        return [
            'name'              => 'required|string|max:191',
            'email'             => ['required', 'email', Rule::unique('users')->ignore($userId)],
            'matricule'         => ['required', 'string', 'max:191', Rule::unique('etudiants')->ignore($etudiant->id)],
            'section'           => 'required|in:A,B,C,D',
            'niveau'            => 'required|in:L1,L2,L3,M1,M2',
            'date_naissance'    => 'nullable|date|before:today',
        ];
    }

    protected function passedValidation(): void
    {
        $etudiant = $this->route('etudiant');
        
        $etudiant->user->update([
            'name'  => $this->name,
            'email' => $this->email,
        ]);

        $this->merge([
            'user_id' => $etudiant->user_id,
        ]);
    }
}
