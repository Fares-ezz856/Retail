<?php

namespace App\Http\Requests;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ToolRequest extends FormRequest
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
           'title_en'=>'required|string|max:255',
           'title_ar'=>'required|string|max:255',
           'description'=>'required|string',
           'category_id'=>'required|exists:categories,id',
           'price'=>'required|numeric|min:0',
           'amount'=>'required|integer|min:0',
           'location_lat'=>'required|numeric|min:-90|max:90',
           'location_lng'=>'required|numeric|min:-180|max:180',

           'status'=>'required|in:active,notactive',
        ];
    }
}
