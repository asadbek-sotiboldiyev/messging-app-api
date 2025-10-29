<?php

namespace App\Http\Requests;

use App\Models\Message;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

class UpdateMessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var \Illuminate\Foundation\Http\FormRequest|\Illuminate\Http\Request $this */
        $message = $this->route('message');
        // dd($message_id);
        // $message = Message::findOr($message_id, $callback = function () {
        //     return false;
        // });
        // $message->dd();
        return $message and $message->user_id == Auth::user()->id;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'message' => 'bail|required|max:1000'
        ];
    }

    protected function failedAuthorization()
    {
        throw new HttpResponseException(response()->json([
            "ok" => false,
            "messages" => "you don't have permission to edit this message"
        ], 403));
    }
}
