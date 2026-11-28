<?php
namespace App\Domain\Core\Auth\Http\Requests\V1;


use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function rules(): array
    {
        $rules = [
            'name' => ['required','string','max:255'],
            'phone' => ['required','string','max:20',Rule::unique('users','phone')],
            'email' => ['nullable','email',Rule::unique('users','email')],
            'city_id' => ['required','exists:cities,id'],
            'lat' => ['nullable','string','max:50'],
            'long' => ['nullable','string','max:50'],
            'location' => ['nullable','string','max:500'],
            'fcm_token' => ['sometimes','nullable','string'],
        ];
        return $rules;
    }


    public function authorize(): bool
    {
        return true;
    }


    public function messages(): array
    {
        return [
            'name.required' => getVdLang('name_field_is_required'),
            'phone.required' => getVdLang('phone_field_is_required'),
            'phone.max' => getVdLang('phone_field_may_not_be_greater_than_20_characters'),
            'phone.unique' => getVdLang('phone_field_has_already_been_taken'),
            'email.email' => getVdLang('email_field_must_be_a_valid_email_address'),
            'email.unique' => getVdLang('email_field_has_already_been_taken'),
            'city_id.required' => getVdLang('city_id_field_is_required'),
            'city_id.exists' => getVdLang('city_id_field_must_exist_in_cities_table'),
            'lat.string' => getVdLang('lat_field_must_be_string'),
            'lat.max' => getVdLang('lat_field_may_not_be_greater_than_50_characters'),
            'long.string' => getVdLang('long_field_must_be_string'),
            'long.max' => getVdLang('long_field_may_not_be_greater_than_50_characters'),
            'location.string' => getVdLang('location_field_must_be_string'),
            'location.max' => getVdLang('location_field_may_not_be_greater_than_500_characters'),
            'fcm_token.string' => getVdLang('fcm_token_field_must_be_string'),
        ];
    }



}
