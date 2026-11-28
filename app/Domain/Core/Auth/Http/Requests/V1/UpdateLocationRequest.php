<?php
namespace App\Domain\Core\Auth\Http\Requests\V1;


use Illuminate\Foundation\Http\FormRequest;

class UpdateLocationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'lat' => ['required','numeric'],
            'long' => ['required','numeric'],
            'location' => ['required','string'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            'lat.required' => getVdLang('lat_required'),
            'lat.numeric' => getVdLang('lat_numeric'),
            'long.required' => getVdLang('long_required'),
            'long.numeric' => getVdLang('long_numeric'),
            'location.required' => getVdLang('location_required'),
            'location.string' => getVdLang('location_string'),
        ];
    }
}
