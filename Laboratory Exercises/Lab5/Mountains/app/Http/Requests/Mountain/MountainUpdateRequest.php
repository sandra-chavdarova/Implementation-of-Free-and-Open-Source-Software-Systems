<?php

namespace App\Http\Requests\Mountain;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MountainUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'unique:mountains,name',
                Rule::unique('mountains')->ignore($this->mountain->id),
            ],
        ];
    }
}
