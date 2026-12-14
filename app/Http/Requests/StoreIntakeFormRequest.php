<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreIntakeFormRequest extends FormRequest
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

            'contact_id' => [
                'nullable',
                'integer',
                Rule::exists('contacts', 'contact_id')
                    ->where(
                        'customer_id',
                        $this->input('customer_id')
                    ),
            ],

            'employee_id' => [
                'required',
                'integer',
                'exists:employees,employee_id',
            ],

            'requirements' => [
                'nullable',
                'string',
            ],

            'expected_machine_quantity' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'preferred_coffee_id' => [
                'nullable',
                'integer',
                'exists:coffee_types,coffee_type_id',
            ],

            'status' => [
                'nullable',
                'string',
                'max:30',
                Rule::in([
                    'draft',
                    'in_progress',
                    'completed',
                    'cancelled',
                ]),
            ],
        ];
    }
}
