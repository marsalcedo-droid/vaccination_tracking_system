<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VaccinationRequest extends FormRequest {
    public function authorize(): bool { return true; }

    public function rules(): array {
        return [
            'PatientID' => ['required','exists:patients,PatientID'],
            'VaccineID' => ['required','exists:vaccines,VaccineID'],
            'BatchID' => ['nullable','exists:batches,BatchID'],
            'DoctorID' => ['nullable','exists:doctors,DoctorID'],
            'HealthWorkerID' => ['nullable','exists:health_workers,HealthWorkerID'],
            'VaccinationDate' => ['required','date'],
            'DoseNumber' => ['required','string','max:20'],
            'Notes' => ['nullable','string'],
        ];
    }
}
