<?php
namespace App\Domain\Core\Chat\Http\Requests\V1;


use App\Core\Helpers\ImagesRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreChatRequest extends FormRequest
{
    public function rules(): array
    {
        $imageRules = ImagesRule::getLineValidationRule('chat_file');
        return [
            'chat_id' => 'required|integer|exists:chats,id',
            'file' => $imageRules,
            'message' => $this->file('file') ? 'nullable|string|max:1000' : 'required|string|max:1000'
        ];

    }

    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            'chat_id.required' => getVdLang('chat_id_required'),
            'chat_id.integer' => getVdLang('chat_id_must_be_integer'),
            'chat_id.exists' => getVdLang('chat_not_found'),
            'file.max' => getVdLang('file_too_large'),
            'message.required' => getVdLang('message_required'),
            'message.string' => getVdLang('message_must_be_string'),
            'message.max' => getVdLang('message_too_long'),
        ];
    }

}
