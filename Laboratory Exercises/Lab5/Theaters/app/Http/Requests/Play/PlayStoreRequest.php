<?php

namespace App\Http\Requests\Play;

use App\Enums\PlayGenreEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlayStoreRequest extends FormRequest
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
            'title' => 'required|unique:plays,title',
            'description' => 'min:50',
            'genre' => ['required', Rule::in(PlayGenreEnum::cases())],
            'duration' => 'required|integer|min:1',
            'theater_id' => 'required|exists:theaters,id',
        ];
    }
}
