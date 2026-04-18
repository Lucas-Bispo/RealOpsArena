<?php

declare(strict_types=1);

namespace App\Http\Requests\Ticket;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validation contract for ticket response submissions.
 */
class StoreTicketResponseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'selected_option' => ['nullable', 'string', 'in:A,B,C,D'],
            'command_text' => ['nullable', 'string', 'max:5000'],
            'free_text_answer' => ['nullable', 'string', 'max:5000'],
            'time_spent_seconds' => ['required', 'integer', 'min:0', 'max:86400'],
        ];
    }

    /**
     * Ensure at least one answer channel is provided.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator): void {
            if (
                blank($this->input('selected_option')) &&
                blank($this->input('command_text')) &&
                blank($this->input('free_text_answer'))
            ) {
                $validator->errors()->add('selected_option', 'Informe pelo menos uma resposta para o ticket.');
            }
        });
    }
}
