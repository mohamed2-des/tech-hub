<?php
namespace App\Domain\Core\Rating\Http\Requests\V1;


use Illuminate\Foundation\Http\FormRequest;

class StoreRatingRequest extends FormRequest
{
    public function rules(): array
    {
        $type = $this->input('type');
        if ($type == 1) {
            $ratableRule = 'required|integer|exists:orders,id';
        } else {
            $ratableRule = 'required|integer|exists:reservations,id';
        }
        return [
            'rated_user_id' => 'required|integer|exists:users,id',
            'type' => 'required|in:1,2', // 1 for order, 2 for service
            'rateable_id' => $ratableRule,
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    // returned message translated
    public function messages(): array
    {
        return [
            'rated_user_id.required' => getVdLang('rated_user_id_required'),
            'rated_user_id.integer' => getVdLang('rated_user_id_integer'),
            'rated_user_id.exists' => getVdLang('rated_user_id_exists'),
            'type.required' => getVdLang('type_required'),
            'type.in' => getVdLang('type_in'),
            'reservation_id.required' => getVdLang('reservation_id_required'),
            'rateable_id.integer' => getVdLang('ratable_id_integer'),
            'rateable_id.exists' => getVdLang('ratable_id_exists'),
            'rating.required' => getVdLang('rating_required'),
            'rating.integer' => getVdLang('rating_integer'),
            'rating.min' => getVdLang('rating_min'),
            'rating.max' => getVdLang('rating_max'),
            'comment.string' => getVdLang('comment_string'),
            'comment.max' => getVdLang('comment_max'),
        ];
    }







}
