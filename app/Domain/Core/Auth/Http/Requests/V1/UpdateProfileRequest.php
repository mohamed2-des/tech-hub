<?php

namespace App\Domain\Core\Auth\Http\Requests\V1;

use App\Core\Helpers\ImagesRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function rules(): array
    {
        $imageRules = ImagesRule::getLineValidationRule('profile');
        $worksPhotosRules = ImagesRule::getLineValidationRule('works_photos');

        $userId = $this->user()?->id;

        $rules = [
            'name' => ['sometimes','required','string','max:255'],
            'phone'      => [
                'sometimes',
                'required',
                'string',
                'max:20',
                Rule::unique('users','phone')->ignore($userId),
            ],
            'email'      => [
                'sometimes',
                'nullable',
                'email',
                Rule::unique('users','email')->ignore($userId),
            ],
            'city_id'    => ['sometimes','required','exists:cities,id'],
            'image'      => $imageRules,
        ];

        // works_photos only relevant/allowed for technical users (type 3)
        if ($this->user() && (int) $this->user()->type === 3) {
            $rules['works_photos'] = ['nullable','array'];
            $rules['works_photos.*'] = $worksPhotosRules;
        }

        return $rules;
    }

    public function authorize(): bool
    {
        return true;
    }
}


