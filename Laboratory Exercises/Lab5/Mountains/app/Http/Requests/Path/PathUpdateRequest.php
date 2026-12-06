<?php

namespace App\Http\Requests\Path;

use App\Enums\PathDifficultyEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PathUpdateRequest extends FormRequest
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
            'name' => 'required',
            'description' => 'min:50',
            'difficulty' => ['required', Rule::in(PathDifficultyEnum::cases())],
            'equipment' => 'required',
            'mountain_id' => 'required|exists:mountains,id',
        ];
    }
}
