<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DoctorRequest extends FormRequest {
    public function authorize(): bool { return true; }

    public function rules(): array {
        return [
            'Name' => ['required','string','max:100'],
            'Specialization' => ['required','string','max:100'],
            'ContactNumber' => ['nullable','string','max:20'],
        ];
    }
}
