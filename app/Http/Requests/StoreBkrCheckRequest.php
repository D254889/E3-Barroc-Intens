<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBkrCheckRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'customer_id' => [
                'required',
                'integer',
                'exists:customers,customer_id',
            ],

            'employee_id' => [
                'required',
                'integer',
                'exists:employees,employee_id',
            ],

            'check_date' => [
                'sometimes',
                'required',
                'date',
            ],

            'result' => [
                'required',
                'string',
                'max:30',
                Rule::in([
                    'pending',
                    'positive',
                    'negative',
                    'inconclusive',
                ]),
            ],

            'remarks' => [
                'nullable',
                'string',
            ],

            'reference_number' => [
                'nullable',
                'string',
                'max:100',
            ],
        ];
    }
}
