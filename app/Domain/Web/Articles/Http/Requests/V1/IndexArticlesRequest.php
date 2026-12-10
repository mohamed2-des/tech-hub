<?php

namespace App\Domain\Web\Articles\Http\Requests\V1;

use App\Domain\Web\Articles\DTOs\ArticleFilterDTO;
use App\Enums\Shared\LangEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexArticlesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('search')) {
            $this->merge(['search' => trim((string) $this->input('search'))]);
        }
    }

    public function rules(): array
    {
        return [
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'category' => ['sometimes', 'nullable', 'string', 'exists:article_categories,slug'],
            'search' => ['sometimes', 'nullable', 'string', 'max:100'],
            // popular = most liked, then most commented (the home page's "most engaged" board)
            'sort' => ['sometimes', 'nullable', 'string', Rule::in(ArticleFilterDTO::SORTS)],
            'lang' => ['sometimes', 'nullable', 'integer', Rule::in(array_map(fn (LangEnum $lang) => $lang->value, LangEnum::cases()))],
        ];
    }

    public function messages(): array
    {
        return [
            'category.exists' => getVdLang('article_category_not_found'),
        ];
    }
}
