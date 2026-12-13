<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CarModelRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string|max:191',
            'slug' => 'required|string|max:191|unique:car_models,slug,' . ($this->car_model ? $this->car_model->id : ''),
            'status' => 'required|boolean',
        ];
    }
}
