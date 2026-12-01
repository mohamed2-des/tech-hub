<?php

namespace App\Domain\Web\Comments\Http\Requests\V1;

use App\Enums\Comment\CommentReportReasonEnum;
use App\Models\CommentReport\CommentReport;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reason' => ['required', 'integer', Rule::in(CommentReportReasonEnum::getValues())],
            'note' => ['sometimes', 'nullable', 'string', 'max:'.CommentReport::NOTE_MAX],
        ];
    }

    public function messages(): array
    {
        return [
            'reason.required' => getVdLang('report_reason_required'),
            'reason.in' => getVdLang('report_reason_required'),
        ];
    }
}
