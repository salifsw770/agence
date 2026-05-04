<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProprieteFormRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titre' => ['required','min:8'],
            'description' => ['required','min:10'],
            'superficie' => ['required','min:10'],
            'chambre' => ['required','integer','min:1'],
            'etage' => ['required','integer','min:0'],
            'piece' => ['required','integer','min:0'],
            'prix'  => [ 'required','integer','min:0'],
            'ville'  => [ 'required','min:4'],
            'adresse'  => [ 'required','integer','min:2'],
            'code_postal'  => [ 'required','integer','min:8'],
            'vendu'  => [ 'required','boolean'],

        ];
    }
}
