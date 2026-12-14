<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQuoteRequest extends FormRequest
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

            'intake_id' => [
                'nullable',
                'integer',
                Rule::exists('intake_forms', 'intake_id')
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

            'quote_number' => [
                'required',
                'string',
                'max:50',
                'unique:quotes,quote_number',
            ],

            'quote_date' => [
                'required',
                'date',
            ],

            'valid_until' => [
                'nullable',
                'date',
                'after_or_equal:quote_date',
            ],
        ];
    }
}
