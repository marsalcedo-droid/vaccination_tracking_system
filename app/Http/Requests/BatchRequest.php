<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BatchRequest extends FormRequest {
    public function authorize(): bool { return true; }

    public function rules(): array {
        return [
            'BatchCode' => ['required','string','max:50','unique:batches,BatchCode'],
            'VaccineType' => ['required','string','max:100'],
            'Quantity' => ['required','integer','min:1'],
            'ArrivalDate' => ['required','date'],
            'ExpiryDate' => ['nullable','date','after:ArrivalDate'],
        ];
    }
}
