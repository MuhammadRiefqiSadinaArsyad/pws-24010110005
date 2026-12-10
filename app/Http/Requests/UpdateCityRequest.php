<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $sometimes = $this->isMethod('patch') ? 'sometimes' : 'required';
        $cityId = $this->route('city')?->id ?? $this->route('city');

        return [
            'province_id' => [
                $sometimes,
                'integer',
                Rule::exists('provinces', 'id')->whereNull('deleted_at'),
            ],
            'code' => [
                $sometimes,
                'string',
                'max:10',
                Rule::unique('cities', 'code')->ignore($cityId),
            ],
            'name' => [$sometimes, 'string', 'max:100'],
        ];
    }
}