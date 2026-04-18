<?php

declare(strict_types=1);

namespace App\Http\Requests\Ticket;

use App\Enums\TaskCategory;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validation contract for random ticket generation requests.
 */
class GenerateRandomTicketRequest extends FormRequest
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
            'category' => [
                'nullable',
                'string',
                Rule::in(array_map(
                    static fn (TaskCategory $category): string => $category->value,
                    TaskCategory::cases(),
                )),
            ],
        ];
    }
}
