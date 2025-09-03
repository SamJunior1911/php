<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class productEdit extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'name'=>'unique:products,name,'.$this->segment(4).',id'
        ];
    }
    public function messages()
    {
        return 
        [
            'name.unique'=>'Tên sản phẩm đã bị trùng'
        ];
    }
}
