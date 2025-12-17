<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VaccineRequest extends FormRequest {
    public function authorize(): bool { return true; }

    public function rules(): array {
        return [
            'Name' => ['required','string','max:100'],
            'Manufacturer' => ['nullable','string','max:100'],
            'Type' => ['nullable','string','max:50'],
            'DosesRequired' => ['required','integer','min:1'],
        ];
    }
}
