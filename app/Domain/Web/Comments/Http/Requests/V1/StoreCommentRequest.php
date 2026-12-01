<?php

namespace App\Domain\Web\Comments\Http\Requests\V1;

use App\Models\Comment\Comment;
use Illuminate\Foundation\Http\FormRequest;

/** A new comment or reply; also used to edit (then parent_id is ignored). */
class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Keep line breaks, drop surrounding whitespace and runs of 3+ blank lines
        $body = preg_replace("/\n{3,}/", "\n\n", str_replace("\r\n", "\n", trim((string) $this->input('body'))));
        $this->merge(['body' => $body]);
    }

    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'min:'.Comment::BODY_MIN, 'max:'.Comment::BODY_MAX],
            'parent_id' => ['sometimes', 'nullable', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'body.required' => getVdLang('comment_body_required'),
            'body.min' => getVdLang('comment_body_length'),
            'body.max' => getVdLang('comment_body_length'),
        ];
    }
}
