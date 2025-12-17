<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HealthWorkerRequest extends FormRequest {
    public function authorize(): bool { return true; }

    public function rules(): array {
        return [
            'Name' => ['required','string','max:255'],
            'Position' => ['required','string','max:100'],
            'ContactDetails' => ['required','string','max:100'],
        ];
    }
}
