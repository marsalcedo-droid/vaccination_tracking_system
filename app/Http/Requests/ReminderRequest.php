<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReminderRequest extends FormRequest {
    public function authorize(): bool { return true; }

    public function rules(): array {
        return [
            'HealthWorkerID' => ['required','integer','exists:health_workers,HealthWorkerID'],
            'ReminderDate' => ['required','date'],
            'Message' => ['required','string','max:255'],
        ];
    }
}
