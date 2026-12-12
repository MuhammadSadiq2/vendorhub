<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductFilterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'search' => 'nullable|string|max:255',
            'status' => 'nullable|in:all,0,1',
            'category_id' => 'nullable|exists:categories,id',
        ];
    }
    
    public function filters(): array
    {
        return [
            'search' => $this->search ?? null,
            'status' => $this->status ?? 'all',
            'category_id' => $this->category_id ?? null,
        ];
    }
}
