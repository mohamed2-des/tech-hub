<?php

namespace App\Domain\Web\Articles\Http\Requests\V1;

use App\Enums\Shared\LangEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The "For you" feed takes the same paging and language filter as the main feed, nothing else. */
class ForYouArticlesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'lang' => ['sometimes', 'nullable', 'integer', Rule::in(array_map(fn (LangEnum $lang) => $lang->value, LangEnum::cases()))],
        ];
    }
}
