<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDistrictRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $sometimes = $this->isMethod('patch') ? 'sometimes' : 'required';
        $districtId = $this->route('district')?->id ?? $this->route('district');

        return [
            'city_id' => [
                $sometimes,
                'integer',
                Rule::exists('cities', 'id')->whereNull('deleted_at'),
            ],
            'code' => [
                $sometimes,
                'string',
                'max:10',
                Rule::unique('districts', 'code')->ignore($districtId),
            ],
            'name' => [$sometimes, 'string', 'max:100'],
        ];
    }
}