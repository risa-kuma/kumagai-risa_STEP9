<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // 1. trueに変更！
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 2. ProductControllerのupdateやフォームの項目名に合わせる
            'product_name' => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'price'        => ['required', 'integer', 'min:0', 'regex:/^[0-9]+$/'],
            'stock'        => ['required', 'integer', 'min:0', 'regex:/^[0-9]+$/'],
            'description'  => ['nullable', 'string'],
            'img_path'     => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ];
    }
}