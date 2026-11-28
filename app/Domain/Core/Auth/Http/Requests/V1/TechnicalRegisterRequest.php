<?php

namespace App\Domain\Core\Auth\Http\Requests\V1;

use App\Core\Helpers\ImagesRule;
use Illuminate\Foundation\Http\FormRequest;

class TechnicalRegisterRequest extends FormRequest
{
    public function rules(): array
    {

        $imageRules = ImagesRule::getLineValidationRule('profile');
        $workPermitRules = ImagesRule::getLineValidationRule('work_permit_photo');
        $identityPhotoRules = ImagesRule::getLineValidationRule('identity_photo');
        $worksPhotosRules = ImagesRule::getLineValidationRule('works_photos');
        $rules = [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:users,phone',
            'email' => 'nullable|email|unique:users,email',
            'city_id' => 'required|exists:cities,id',
            'lat' => 'nullable|string|max:50',
            'long' => 'nullable|string|max:50',
            'location' => 'nullable|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'experience' => 'nullable|integer|min:0',
            'bio' => 'nullable|string|max:1000',
            'sub_categories' => 'nullable|array',
            'sub_categories.*' => 'exists:subcategories,id',
            'image' => $imageRules,
            'Work_permit_photo' => $workPermitRules,
            'identity_photo' => $identityPhotoRules,
            'works_photos' => 'nullable|array',
            'works_photos.*' => $worksPhotosRules,
        ];

        // =============================
        $days = ['saturday', 'sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
        foreach ($days as $day) {
            $rules["$day"] = 'nullable|array';
            $rules["$day.from"] = "required_with:$day|date_format:H:i";
            $rules["$day.to"] = "required_with:$day|date_format:H:i|after:$day.from";
            $rules["$day.is_active"] = "required_with:$day|in:0,1";
        }
        return $rules;
    }



    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        $messages = [
            'name.required' => getVdLang('name_field_is_required'),
            'phone.required' => getVdLang('phone_field_is_required'),
            'phone.unique' => getVdLang('phone_field_must_be_unique'),
            'email.email' => getVdLang('email_field_must_be_valid_email'),
            'email.unique' => getVdLang('email_field_must_be_unique'),
            'city_id.required' => getVdLang('city_field_is_required'),
            'city_id.exists' => getVdLang('city_field_must_be_valid'),
            'category_id.required' => getVdLang('category_field_is_required'),
            'category_id.exists' => getVdLang('category_field_must_be_valid'),
            'sub_categories.array' => getVdLang('sub_categories_field_must_be_array'),
            'sub_categories.*.exists' => getVdLang('each_sub_category_must_be_valid'),
            'experience.integer' => getVdLang('experience_field_must_be_integer'),
            'experience.min' => getVdLang('experience_field_must_be_positive_number'),
            'bio.string' => getVdLang('bio_field_must_be_string'),
            'bio.max' => getVdLang('bio_field_may_not_be_greater_than_1000_characters'),
            'image.required' => getVdLang('image_field_is_required'),
            'image.mimes' => getVdLang('image_field_must_be_valid_image_file'),
            'image.max' => getVdLang('image_field_may_not_be_greater_than_20480_kilobytes'),
            'Work_permit_photo.required' => getVdLang('work_permit_photo_field_is_required'),
            'Work_permit_photo.mimes' => getVdLang('work_permit_photo_field_must_be_valid_image_file'),
            'Work_permit_photo.max' => getVdLang('work_permit_photo_field_may_not_be_greater_than_20480_kilobytes'),
            'works_photos.array' => getVdLang('works_photos_field_must_be_array'),
            'works_photos.*.mimes' => getVdLang('each_works_photo_must_be_valid_image_file'),
            'works_photos.*.max' => getVdLang('each_works_photo_may_not_be_greater_than_20480_kilobytes'),
            'identity_photo.required' => getVdLang('identity_photo_field_is_required'),
            'identity_photo.mimes' => getVdLang('identity_photo_field_must_be_valid_image_file'),
            'identity_photo.max' => getVdLang('identity_photo_field_may_not_be_greater_than_20480_kilobytes'),
        ];

        $days = ['saturday', 'sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
        foreach ($days as $day) {
            $messages["$day.*.required_with"] = getVdLang("{$day}_field_is_required");
            $messages["$day.*.after"] = getVdLang("{$day}_end_time_must_be_after_start_time");
        }

        return $messages;
    }
}
